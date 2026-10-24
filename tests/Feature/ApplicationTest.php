<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Candidate;
use App\Models\Destination;
use App\Models\University;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    private User $consultant;

    private Candidate $candidate;

    private University $university;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->consultant = User::factory()->consultant()->create();
        $this->candidate = Candidate::factory()->create(['assigned_to' => $this->consultant->id]);
        $destination = Destination::create(['name' => 'United Kingdom']);
        $this->university = University::create(['name' => 'Coventry University', 'destination_id' => $destination->id]);
    }

    private function makeApplication(): Application
    {
        $this->actingAs($this->consultant)->post(route('applications.store'), [
            'candidate_id' => $this->candidate->id,
            'university_id' => $this->university->id,
            'intake_month' => 'September',
            'intake_year' => 2027,
        ])->assertRedirect();

        return Application::sole();
    }

    public function test_a_consultant_creates_an_application_with_a_reference_and_history(): void
    {
        $application = $this->makeApplication();

        $this->assertStringStartsWith('APP-', $application->uid);
        $this->assertSame('draft', $application->status);
        $this->assertDatabaseHas('application_status_history', ['application_id' => $application->id, 'to_status' => 'draft']);
    }

    public function test_the_application_page_opens(): void
    {
        $application = $this->makeApplication();

        $this->actingAs($this->consultant)->get(route('applications.show', $application))
            ->assertOk()
            ->assertSee($application->uid);
    }

    public function test_an_allowed_status_change_is_recorded(): void
    {
        $application = $this->makeApplication();

        $this->actingAs($this->consultant)->post(route('applications.transition', $application), ['to_status' => 'profile_check'])
            ->assertRedirect();

        $this->assertSame('profile_check', $application->fresh()->status);
        $this->assertDatabaseHas('application_status_history', ['application_id' => $application->id, 'from_status' => 'draft', 'to_status' => 'profile_check']);
    }

    public function test_a_status_change_that_skips_steps_is_refused_without_an_error_page(): void
    {
        $application = $this->makeApplication();

        $this->actingAs($this->consultant)->post(route('applications.transition', $application), ['to_status' => 'enrolled'])
            ->assertRedirect()
            ->assertSessionHasErrors();

        $this->assertSame('draft', $application->fresh()->status);
    }

    public function test_the_refusal_message_is_shown_on_the_page(): void
    {
        $application = $this->makeApplication();

        $this->actingAs($this->consultant)
            ->from(route('applications.show', $application))
            ->followingRedirects()
            ->post(route('applications.transition', $application), ['to_status' => 'enrolled'])
            ->assertOk()
            ->assertSee('Cannot transition from [draft] to [enrolled].', false);
    }

    public function test_notes_and_tasks_can_be_added(): void
    {
        $application = $this->makeApplication();

        $this->actingAs($this->consultant)->post(route('applications.notes.store', $application), ['body' => 'Called the student about the SOP.'])->assertRedirect();
        $this->actingAs($this->consultant)->post(route('applications.tasks.store', $application), ['title' => 'Chase reference letter', 'priority' => 'high'])->assertRedirect();

        $this->actingAs($this->consultant)->get(route('applications.show', $application))
            ->assertOk()
            ->assertSee('Called the student about the SOP.')
            ->assertSee('Chase reference letter');
    }

    public function test_the_board_groups_applications_by_stage_with_allowed_moves(): void
    {
        $application = $this->makeApplication();

        $this->actingAs($this->consultant)->get(route('applications.index', ['view' => 'board']))
            ->assertOk()
            ->assertSeeInOrder(['Preparing', $this->candidate->first_name, 'Submitted', 'Offer', 'Visa', 'Done', 'Stopped'])
            ->assertSee('value="profile_check"', false)
            ->assertDontSee('value="enrolled"', false);

        $this->actingAs($this->consultant)->from(route('applications.index', ['view' => 'board']))
            ->post(route('applications.transition', $application), ['to_status' => 'profile_check'])
            ->assertRedirect(route('applications.index', ['view' => 'board']));
        $this->assertSame('profile_check', $application->fresh()->status);
    }

    public function test_the_board_shows_a_consultant_only_their_own_applications(): void
    {
        $this->makeApplication();
        $other = User::factory()->consultant()->create();

        $this->actingAs($other)->get(route('applications.index', ['view' => 'board']))
            ->assertOk()
            ->assertDontSee($this->candidate->first_name.' '.$this->candidate->last_name);
    }

    public function test_another_consultant_cannot_open_or_change_the_application(): void
    {
        $application = $this->makeApplication();
        $other = User::factory()->consultant()->create();

        $this->assertForbiddenFor($other, route('applications.show', $application));
        $this->actingAs($other)->post(route('applications.transition', $application), ['to_status' => 'profile_check']);
        $this->assertSame('draft', $application->fresh()->status);
    }
}
