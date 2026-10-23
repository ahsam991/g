<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Destination;
use App\Models\Intake;
use App\Models\StudyLevel;
use App\Models\University;
use App\Models\User;
use Database\Seeders\CatalogueSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    use RefreshDatabase;

    private Destination $uk;

    private Destination $canada;

    private University $greenwich;

    private University $toronto;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(CatalogueSeeder::class);

        $this->uk = Destination::create(['name' => 'United Kingdom']);
        $this->canada = Destination::create(['name' => 'Canada']);
        $this->greenwich = University::create(['name' => 'University of Greenwich', 'destination_id' => $this->uk->id]);
        $this->toronto = University::create(['name' => 'University of Toronto', 'destination_id' => $this->canada->id]);
    }

    private function course(University $uni, string $name, StudyLevel $level, array $intakes = []): Course
    {
        $course = Course::create([
            'name' => $name,
            'university_id' => $uni->id,
            'study_level_id' => $level->id,
            'active' => true,
        ]);

        $course->intakes()->sync(collect($intakes)->mapWithKeys(fn ($i) => [$i->id => ['application_deadline' => null]])->all());

        return $course;
    }

    public function test_filters_by_country_level_and_intake_return_matching_courses_only(): void
    {
        $masters = StudyLevel::where('name', 'Masters')->firstOrFail();
        $undergrad = StudyLevel::where('name', 'Undergraduate')->firstOrFail();
        $may = Intake::where('name', 'May')->firstOrFail();
        $sept = Intake::where('name', 'September')->firstOrFail();

        $ukMastersMay = $this->course($this->greenwich, 'MSc Data Science', $masters, [$may]);
        $ukMastersSept = $this->course($this->greenwich, 'MSc Finance', $masters, [$sept]);
        $ukUgMay = $this->course($this->greenwich, 'BSc Nursing', $undergrad, [$may]);
        $canadaMastersMay = $this->course($this->toronto, 'MEng Software', $masters, [$may]);

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.catalogue.index', ['country' => $this->uk->id, 'level' => $masters->id, 'intake' => $may->id]))
            ->assertOk()
            ->assertSee('MSc Data Science')
            ->assertDontSee('MSc Finance')
            ->assertDontSee('BSc Nursing')
            ->assertDontSee('MEng Software');

        $this->actingAs($admin)
            ->get(route('admin.catalogue.index', ['intake' => $may->id]))
            ->assertSee('MSc Data Science')
            ->assertSee('BSc Nursing')
            ->assertSee('MEng Software')
            ->assertDontSee('MSc Finance');

        $this->actingAs($admin)
            ->get(route('admin.catalogue.index', ['country' => $this->canada->id]))
            ->assertSee('MEng Software')
            ->assertDontSee('MSc Data Science');

        $this->assertTrue(Course::whereKey($ukMastersMay->id)->exists());
        $this->assertNotEquals($ukMastersSept->id, $ukUgMay->id);
        $this->assertNotEquals($canadaMastersMay->id, $ukMastersMay->id);
    }

    public function test_consultant_can_browse_but_not_manage_the_catalogue(): void
    {
        $consultant = User::factory()->consultant()->create();
        $masters = StudyLevel::where('name', 'Masters')->firstOrFail();
        $course = $this->course($this->greenwich, 'MSc Data Science', $masters);

        $this->actingAs($consultant)->get(route('admin.catalogue.index'))->assertOk()->assertSee('MSc Data Science');
        $this->actingAs($consultant)->get(route('admin.catalogue.deadlines'))->assertOk();

        $this->assertForbiddenFor($consultant, route('admin.courses.create'));
        $this->assertForbiddenFor($consultant, route('admin.courses.edit', $course));
        $this->actingAs($consultant)
            ->put(route('admin.courses.update', $course), ['name' => 'Hacked', 'university_id' => $this->greenwich->id])
            ->assertForbidden();
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'MSc Data Science']);
    }

    public function test_student_cannot_see_the_catalogue(): void
    {
        $student = User::factory()->student()->create();

        $this->assertForbiddenFor($student, route('admin.catalogue.index'));
        $this->assertForbiddenFor($student, route('admin.catalogue.deadlines'));
    }

    public function test_deadlines_page_lists_only_the_next_60_days(): void
    {
        $masters = StudyLevel::where('name', 'Masters')->firstOrFail();
        $may = Intake::where('name', 'May')->firstOrFail();
        $sept = Intake::where('name', 'September')->firstOrFail();

        $soon = $this->course($this->greenwich, 'MSc Soon Deadline', $masters);
        $soon->intakes()->sync([$may->id => ['application_deadline' => now()->addDays(20)->toDateString()]]);

        $later = $this->course($this->greenwich, 'MSc Far Deadline', $masters);
        $later->intakes()->sync([$sept->id => ['application_deadline' => now()->addDays(120)->toDateString()]]);

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.catalogue.deadlines'))
            ->assertOk()
            ->assertSee('MSc Soon Deadline')
            ->assertDontSee('MSc Far Deadline');
    }

    public function test_admin_creates_course_with_intakes_and_deadlines(): void
    {
        $admin = User::factory()->admin()->create();
        $masters = StudyLevel::where('name', 'Masters')->firstOrFail();
        $may = Intake::where('name', 'May')->firstOrFail();
        $sept = Intake::where('name', 'September')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.courses.store'), [
            'name' => 'MSc Cyber Security',
            'university_id' => $this->greenwich->id,
            'study_level_id' => $masters->id,
            'tuition_fee_gbp' => '15000',
            'ielts_min' => '6.5',
            'intakes' => [$may->id, $sept->id],
            'deadlines' => [$may->id => '2027-03-01'],
            'active' => '1',
        ])->assertRedirect(route('admin.catalogue.index'));

        $course = Course::where('name', 'MSc Cyber Security')->firstOrFail();
        $this->assertCount(2, $course->intakes);
        $this->assertSame('2027-03-01', (string) $course->intakes->firstWhere('id', $may->id)->pivot->application_deadline);
        $this->assertNull($course->intakes->firstWhere('id', $sept->id)->pivot->application_deadline);
        $this->assertTrue($course->active);
    }

    public function test_unticking_active_deactivates_the_course(): void
    {
        $admin = User::factory()->admin()->create();
        $masters = StudyLevel::where('name', 'Masters')->firstOrFail();
        $course = $this->course($this->greenwich, 'MSc Data Science', $masters);

        $this->actingAs($admin)->put(route('admin.courses.update', $course), [
            'name' => 'MSc Data Science',
            'university_id' => $this->greenwich->id,
        ])->assertRedirect();

        $this->assertFalse($course->fresh()->active);
    }
}
