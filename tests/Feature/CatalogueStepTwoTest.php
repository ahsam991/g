<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\Course;
use App\Models\Destination;
use App\Models\DocumentType;
use App\Models\EnglishTest;
use App\Models\Qualification;
use App\Models\Scholarship;
use App\Models\University;
use App\Models\User;
use App\Services\EligibilityChecker;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogueStepTwoTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private University $university;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->admin = User::factory()->admin()->create();
        $destination = Destination::create(['name' => 'United Kingdom']);
        $this->university = University::create(['name' => 'University of Greenwich', 'destination_id' => $destination->id]);
    }

    private function docType(string $name, int $order = 1): DocumentType
    {
        return DocumentType::create(['name' => $name, 'slug' => str($name)->slug(), 'max_size_kb' => 10240, 'sort_order' => $order, 'active' => true, 'applies_to' => 'both']);
    }

    private function course(array $overrides = []): Course
    {
        return Course::create(array_merge(['name' => 'MSc Data Science', 'university_id' => $this->university->id, 'active' => true], $overrides));
    }

    public function test_a_course_saves_its_required_documents(): void
    {
        $passport = $this->docType('Passport');
        $cv = $this->docType('CV', 2);

        $this->actingAs($this->admin)->post(route('admin.courses.store'), [
            'name' => 'MSc Finance',
            'university_id' => $this->university->id,
            'required_documents' => [$passport->id, $cv->id],
            'active' => '1',
        ])->assertRedirect();

        $this->assertEqualsCanonicalizing([$passport->id, $cv->id], Course::where('name', 'MSc Finance')->sole()->requiredDocuments->pluck('id')->all());
    }

    public function test_an_application_shows_the_course_document_checklist(): void
    {
        $passport = $this->docType('Passport');
        $cv = $this->docType('CV', 2);
        $course = $this->course();
        $course->requiredDocuments()->sync([$passport->id, $cv->id]);
        $candidate = Candidate::factory()->create();
        CandidateDocument::create(['uuid' => (string) str()->uuid(), 'candidate_id' => $candidate->id, 'document_type_id' => $passport->id, 'file_name' => 'p.pdf', 'file_path' => 'x/p.pdf', 'file_size' => 1, 'mime_type' => 'application/pdf', 'status' => 'verified', 'version' => 1, 'created_by' => $this->admin->id]);
        $application = Application::create(['uid' => 'APP-2026-0001', 'candidate_id' => $candidate->id, 'university_id' => $this->university->id, 'course_id' => $course->id, 'status' => 'draft']);

        $this->actingAs($this->admin)->get(route('applications.show', $application))
            ->assertOk()
            ->assertSee('Required documents')
            ->assertSee('1 of 2 verified')
            ->assertSeeInOrder(['Passport', 'Verified', 'CV', 'Missing']);
    }

    public function test_eligibility_compares_ielts_and_gpa_with_the_course(): void
    {
        $candidate = Candidate::factory()->create();
        EnglishTest::create(['candidate_id' => $candidate->id, 'type' => 'IELTS Academic', 'overall' => 6.5]);
        Qualification::create(['candidate_id' => $candidate->id, 'level' => 'Bachelor', 'institution' => 'University of Dhaka', 'gpa' => 4.0, 'gpa_scale' => 5]);
        $checker = new EligibilityChecker;
        $candidate->load(['englishTests', 'qualifications']);

        $this->assertTrue($checker->check($candidate, $this->course(['ielts_min' => 6.0, 'gpa_min' => 3.0]))['eligible']);
        $this->assertFalse($checker->check($candidate, $this->course(['name' => 'B', 'ielts_min' => 7.0]))['eligible']);
        $this->assertFalse($checker->check($candidate, $this->course(['name' => 'C', 'gpa_min' => 3.5]))['eligible']);
        $this->assertTrue($checker->check($candidate, $this->course(['name' => 'D']))['eligible']);

        $empty = Candidate::factory()->create()->load(['englishTests', 'qualifications']);
        $this->assertNull($checker->check($empty, $this->course(['name' => 'E', 'ielts_min' => 6.0]))['eligible']);
    }

    public function test_the_catalogue_shows_eligibility_for_a_chosen_student(): void
    {
        $candidate = Candidate::factory()->create();
        EnglishTest::create(['candidate_id' => $candidate->id, 'type' => 'IELTS', 'overall' => 7.0]);
        $this->course(['ielts_min' => 6.5]);

        $this->actingAs($this->admin)->get(route('admin.catalogue.index', ['candidate' => $candidate->id]))
            ->assertOk()
            ->assertSee('Eligibility')
            ->assertSee('Eligible');
    }

    public function test_a_consultant_cannot_check_another_consultants_student(): void
    {
        $owner = User::factory()->consultant()->create();
        $other = User::factory()->consultant()->create();
        $candidate = Candidate::factory()->create(['assigned_to' => $owner->id]);

        $this->actingAs($other)->get(route('admin.catalogue.index', ['candidate' => $candidate->id]))->assertNotFound();
    }

    public function test_admin_manages_scholarships_and_consultants_cannot(): void
    {
        $this->actingAs($this->admin)->post(route('admin.scholarships.store'), [
            'university_id' => $this->university->id, 'name' => 'Global Excellence Award', 'amount' => '£3,000', 'active' => '1',
        ])->assertRedirect(route('admin.scholarships.index'));
        $scholarship = Scholarship::sole();
        $this->actingAs($this->admin)->get(route('admin.scholarships.index'))->assertOk()->assertSee('Global Excellence Award');

        $consultant = User::factory()->consultant()->create();
        $this->actingAs($consultant)->get(route('admin.scholarships.index'))->assertForbidden();
        $this->actingAs($consultant)->delete(route('admin.scholarships.destroy', $scholarship))->assertForbidden();

        $this->actingAs($this->admin)->delete(route('admin.scholarships.destroy', $scholarship))->assertRedirect();
        $this->assertDatabaseCount('scholarships', 0);
    }

    public function test_admin_adds_and_removes_university_contacts_and_campuses(): void
    {
        $this->actingAs($this->admin)->post(route('admin.universities.contacts.store', $this->university), ['name' => 'Jane Doe', 'role' => 'Admissions', 'email' => 'jane@uni.example'])->assertRedirect();
        $this->actingAs($this->admin)->post(route('admin.universities.campuses.store', $this->university), ['name' => 'Greenwich Campus', 'city' => 'London'])->assertRedirect();

        $this->actingAs($this->admin)->get(route('admin.universities.edit', $this->university))
            ->assertOk()->assertSee('Jane Doe · Admissions')->assertSee('Greenwich Campus');

        $contact = $this->university->contacts()->sole();
        $this->actingAs($this->admin)->delete(route('admin.universities.contacts.destroy', [$this->university, $contact]))->assertRedirect();
        $this->assertDatabaseCount('university_contacts', 0);
    }

    public function test_a_contact_cannot_be_deleted_through_another_university(): void
    {
        $other = University::create(['name' => 'Other', 'destination_id' => $this->university->destination_id]);
        $contact = $this->university->contacts()->create(['name' => 'Jane']);

        $this->actingAs($this->admin)->delete(route('admin.universities.contacts.destroy', [$other, $contact]))->assertNotFound();
        $this->assertDatabaseCount('university_contacts', 1);
    }
}
