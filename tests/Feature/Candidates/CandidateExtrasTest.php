<?php

namespace Tests\Feature\Candidates;

use App\Models\Candidate;
use App\Models\CandidateAttachment;
use App\Models\CandidateCustomField;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CandidateExtrasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedRoles();
        Storage::fake('private');
    }

    public function test_the_assigned_consultant_adds_an_extra_field(): void
    {
        $consultant = User::factory()->consultant()->create();
        $candidate = Candidate::factory()->create(['assigned_to' => $consultant->id]);

        $this->actingAs($consultant)->post("/candidates/{$candidate->id}/fields", [
            'label' => 'Preferred call time',
            'value' => 'Evenings after 6pm',
        ])->assertRedirect();

        $this->assertDatabaseHas('candidate_custom_fields', [
            'candidate_id' => $candidate->id,
            'label' => 'Preferred call time',
            'created_by' => $consultant->id,
        ]);

        $this->actingAs($consultant)->get("/candidates/{$candidate->id}")
            ->assertOk()
            ->assertSee('Preferred call time')
            ->assertSee('Evenings after 6pm');
    }

    public function test_a_consultant_cannot_add_fields_to_another_consultants_student(): void
    {
        $owner = User::factory()->consultant()->create();
        $other = User::factory()->consultant()->create();
        $candidate = Candidate::factory()->create(['assigned_to' => $owner->id]);

        $this->actingAs($other)->post("/candidates/{$candidate->id}/fields", ['label' => 'Nope'])
            ->assertForbidden();

        $this->assertDatabaseCount('candidate_custom_fields', 0);
    }

    public function test_a_student_cannot_add_or_see_staff_fields_on_their_own_record(): void
    {
        $consultant = User::factory()->consultant()->create();
        $candidate = Candidate::factory()->create(['assigned_to' => $consultant->id]);
        $student = User::factory()->student()->create(['candidate_id' => $candidate->id]);
        CandidateCustomField::create(['candidate_id' => $candidate->id, 'label' => 'Staff only note', 'value' => 'secret']);

        $this->actingAs($student)->post("/candidates/{$candidate->id}/fields", ['label' => 'Mine'])
            ->assertForbidden();

        // The staff record screen is closed to students altogether, so the staff note never reaches them.
        $this->actingAs($student)->get("/candidates/{$candidate->id}")
            ->assertForbidden();
    }

    public function test_any_normal_file_can_be_uploaded_and_is_stored_privately(): void
    {
        $consultant = User::factory()->consultant()->create();
        $candidate = Candidate::factory()->create(['assigned_to' => $consultant->id]);

        $this->actingAs($consultant)->post("/candidates/{$candidate->id}/attachments", [
            'file' => UploadedFile::fake()->create('offer letter (final).docx', 120, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
            'label' => 'Offer letter',
        ])->assertRedirect();

        $attachment = CandidateAttachment::sole();
        $this->assertSame('offer letter (final).docx', $attachment->original_name);
        $this->assertSame('Offer letter', $attachment->label);
        $this->assertStringStartsWith("candidates/{$candidate->uid}/attachments/", $attachment->stored_path);
        $this->assertStringEndsWith('.docx', $attachment->stored_path);
        Storage::disk('private')->assertExists($attachment->stored_path);
    }

    public function test_executable_and_script_files_are_refused(): void
    {
        $consultant = User::factory()->consultant()->create();
        $candidate = Candidate::factory()->create(['assigned_to' => $consultant->id]);

        foreach (['shell.php', 'run.exe', 'page.html', 'icon.svg', 'payload.phtml'] as $name) {
            $this->actingAs($consultant)->post("/candidates/{$candidate->id}/attachments", [
                'file' => UploadedFile::fake()->create($name, 10),
            ])->assertSessionHasErrors('file');
        }

        $this->assertDatabaseCount('candidate_attachments', 0);
    }

    public function test_files_over_20_mb_are_refused(): void
    {
        $consultant = User::factory()->consultant()->create();
        $candidate = Candidate::factory()->create(['assigned_to' => $consultant->id]);

        $this->actingAs($consultant)->post("/candidates/{$candidate->id}/attachments", [
            'file' => UploadedFile::fake()->create('huge.pdf', 21000, 'application/pdf'),
        ])->assertSessionHasErrors('file');

        $this->assertDatabaseCount('candidate_attachments', 0);
    }

    public function test_download_is_forced_as_attachment_and_refuses_sniffing(): void
    {
        $consultant = User::factory()->consultant()->create();
        $candidate = Candidate::factory()->create(['assigned_to' => $consultant->id]);
        Storage::disk('private')->put("candidates/{$candidate->uid}/attachments/abc.pdf", 'PDFDATA');
        $attachment = CandidateAttachment::create([
            'candidate_id' => $candidate->id,
            'original_name' => 'passport copy.pdf',
            'stored_path' => "candidates/{$candidate->uid}/attachments/abc.pdf",
            'mime' => 'application/pdf',
            'size_bytes' => 7,
            'uploaded_by' => $consultant->id,
        ]);

        $response = $this->actingAs($consultant)->get("/candidates/{$candidate->id}/attachments/{$attachment->id}");

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('attachment', $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('passport copy.pdf', $response->headers->get('Content-Disposition'));
    }

    public function test_an_unassigned_consultant_and_a_student_cannot_download_an_attachment(): void
    {
        $owner = User::factory()->consultant()->create();
        $other = User::factory()->consultant()->create();
        $candidate = Candidate::factory()->create(['assigned_to' => $owner->id]);
        $student = User::factory()->student()->create(['candidate_id' => $candidate->id]);
        Storage::disk('private')->put("candidates/{$candidate->uid}/attachments/x.pdf", 'PDF');
        $attachment = CandidateAttachment::create([
            'candidate_id' => $candidate->id,
            'original_name' => 'x.pdf',
            'stored_path' => "candidates/{$candidate->uid}/attachments/x.pdf",
            'mime' => 'application/pdf',
            'size_bytes' => 3,
            'uploaded_by' => $owner->id,
        ]);

        $this->actingAs($other)->get("/candidates/{$candidate->id}/attachments/{$attachment->id}")->assertForbidden();
        $this->actingAs($student)->get("/candidates/{$candidate->id}/attachments/{$attachment->id}")->assertForbidden();
    }

    public function test_deleting_an_attachment_removes_the_file_and_the_record(): void
    {
        $consultant = User::factory()->consultant()->create();
        $candidate = Candidate::factory()->create(['assigned_to' => $consultant->id]);
        Storage::disk('private')->put("candidates/{$candidate->uid}/attachments/del.pdf", 'PDF');
        $attachment = CandidateAttachment::create([
            'candidate_id' => $candidate->id,
            'original_name' => 'del.pdf',
            'stored_path' => "candidates/{$candidate->uid}/attachments/del.pdf",
            'mime' => 'application/pdf',
            'size_bytes' => 3,
            'uploaded_by' => $consultant->id,
        ]);

        $this->actingAs($consultant)->delete("/candidates/{$candidate->id}/attachments/{$attachment->id}")->assertRedirect();

        $this->assertDatabaseMissing('candidate_attachments', ['id' => $attachment->id]);
        Storage::disk('private')->assertMissing("candidates/{$candidate->uid}/attachments/del.pdf");
    }
}
