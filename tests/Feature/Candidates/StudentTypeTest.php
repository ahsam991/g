<?php

namespace Tests\Feature\Candidates;

use App\Models\Candidate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTypeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedRoles();
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'Rahim',
            'last_name' => 'Uddin',
            'email' => 'rahim@example.com',
            'phone' => '+8801711111111',
        ], $overrides);
    }

    public function test_a_home_student_keeps_the_uk_residence_details(): void
    {
        $consultant = User::factory()->consultant()->create();

        $this->actingAs($consultant)->post('/candidates', $this->payload([
            'student_type' => 'home',
            'uk_postcode' => 'E1 6AN',
            'settlement_status' => 'Settled',
            'share_code' => 'ABC-123-XYZ',
        ]))->assertRedirect();

        $this->assertDatabaseHas('candidates', [
            'email' => 'rahim@example.com',
            'student_type' => 'home',
            'uk_postcode' => 'E1 6AN',
            'settlement_status' => 'Settled',
            'share_code' => 'ABC-123-XYZ',
        ]);
    }

    public function test_an_international_student_keeps_the_passport_details(): void
    {
        $consultant = User::factory()->consultant()->create();

        $this->actingAs($consultant)->post('/candidates', $this->payload([
            'student_type' => 'international',
            'country_of_residence' => 'Bangladesh',
            'passport_number' => 'BX1234567',
        ]))->assertRedirect();

        $this->assertDatabaseHas('candidates', [
            'email' => 'rahim@example.com',
            'student_type' => 'international',
            'country_of_residence' => 'Bangladesh',
        ]);
    }

    public function test_an_unknown_student_type_is_refused(): void
    {
        $consultant = User::factory()->consultant()->create();

        $this->actingAs($consultant)->post('/candidates', $this->payload(['student_type' => 'exchange']))
            ->assertSessionHasErrors('student_type');

        $this->assertDatabaseMissing('candidates', ['email' => 'rahim@example.com']);
    }

    public function test_the_list_filters_by_student_type(): void
    {
        $admin = User::factory()->admin()->create();
        Candidate::factory()->create(['first_name' => 'HomeOnly', 'student_type' => 'home']);
        Candidate::factory()->create(['first_name' => 'IntlOnly', 'student_type' => 'international']);

        $this->actingAs($admin)->get('/candidates?student_type=home')
            ->assertOk()
            ->assertSee('HomeOnly')
            ->assertDontSee('IntlOnly');

        $this->actingAs($admin)->get('/candidates?student_type=international')
            ->assertOk()
            ->assertSee('IntlOnly')
            ->assertDontSee('HomeOnly');
    }

    public function test_the_record_shows_the_type_and_home_details(): void
    {
        $admin = User::factory()->admin()->create();
        $candidate = Candidate::factory()->create([
            'student_type' => 'home',
            'uk_postcode' => 'SW1A 1AA',
        ]);

        $this->actingAs($admin)->get("/candidates/{$candidate->id}")
            ->assertOk()
            ->assertSee('Home student')
            ->assertSee('SW1A 1AA');
    }
}
