<?php

namespace Tests\Feature\Candidates;

use App\Models\Candidate;
use App\Models\StudentGuardian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactAndGuardianTest extends TestCase
{
    use RefreshDatabase;

    private User $consultant;

    private Candidate $candidate;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRoles();
        $this->consultant = User::factory()->consultant()->create();
        $this->candidate = Candidate::factory()->create(['assigned_to' => $this->consultant->id]);
    }

    public function test_the_consultant_logs_a_contact_and_sees_it_on_the_record(): void
    {
        $this->actingAs($this->consultant)->post(route('candidates.contact-log.store', $this->candidate), [
            'channel' => 'whatsapp', 'direction' => 'in', 'summary' => 'Asked about the September intake.',
            'occurred_at' => now(config('app.display_timezone'))->subHour()->format('Y-m-d\TH:i'),
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_logs', ['candidate_id' => $this->candidate->id, 'channel' => 'whatsapp', 'logged_by' => $this->consultant->id]);
        $this->actingAs($this->consultant)->get(route('candidates.show', $this->candidate))->assertOk()->assertSee('Asked about the September intake.');
    }

    public function test_a_contact_cannot_be_logged_in_the_future(): void
    {
        $this->actingAs($this->consultant)->post(route('candidates.contact-log.store', $this->candidate), [
            'channel' => 'call', 'direction' => 'out', 'summary' => 'x', 'occurred_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
        ])->assertSessionHasErrors('occurred_at');
    }

    public function test_guardians_are_added_with_consent_time_and_removed(): void
    {
        $this->actingAs($this->consultant)->post(route('candidates.guardians.store', $this->candidate), [
            'full_name' => 'Rahima Begum', 'relationship' => 'mother', 'phone' => '+8801700000000', 'is_payer' => '1', 'may_contact' => '1',
        ])->assertRedirect();

        $guardian = StudentGuardian::sole();
        $this->assertTrue($guardian->is_payer);
        $this->assertNotNull($guardian->consent_at);

        $this->actingAs($this->consultant)->delete(route('candidates.guardians.destroy', [$this->candidate, $guardian]))->assertRedirect();
        $this->assertDatabaseCount('student_guardians', 0);
    }

    public function test_another_consultant_and_the_student_cannot_add_entries(): void
    {
        $other = User::factory()->consultant()->create();
        $student = User::factory()->student()->create(['candidate_id' => $this->candidate->id]);

        foreach ([$other, $student] as $user) {
            $this->actingAs($user)->post(route('candidates.guardians.store', $this->candidate), ['full_name' => 'X', 'relationship' => 'father'])->assertForbidden();
            $this->actingAs($user)->post(route('candidates.contact-log.store', $this->candidate), ['channel' => 'call', 'direction' => 'out', 'summary' => 'x', 'occurred_at' => now()->format('Y-m-d\TH:i')])->assertForbidden();
        }
        $this->assertDatabaseCount('student_guardians', 0);
        $this->assertDatabaseCount('contact_logs', 0);
    }
}
