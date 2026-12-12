<?php

namespace Tests\Feature\Candidates;

use App\Models\Candidate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PassportEncryptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_passport_numbers_are_encrypted_at_rest_and_readable_in_the_app(): void
    {
        $candidate = Candidate::factory()->create(['passport_number' => 'BX1234567']);

        $raw = DB::table('candidates')->where('id', $candidate->id)->value('passport_number');
        $this->assertStringNotContainsString('BX1234567', $raw);
        $this->assertSame('BX1234567', $candidate->fresh()->passport_number);
        $this->assertSame(Candidate::passportHash('bx1234567 '), DB::table('candidates')->where('id', $candidate->id)->value('passport_hash'));
    }

    public function test_search_and_duplicate_checks_still_find_a_full_passport_number(): void
    {
        $this->seedRoles();
        $admin = User::factory()->admin()->create();
        Candidate::factory()->create(['first_name' => 'Passportholder', 'passport_number' => 'BX1234567']);

        $this->actingAs($admin)->get('/candidates?search=BX1234567')->assertOk()->assertSee('Passportholder');

        // A passport already on file is a hard block, not a soft duplicate warning.
        $this->actingAs($admin)->post('/candidates', [
            'first_name' => 'Other', 'last_name' => 'Person', 'email' => 'other@example.com', 'passport_number' => 'bx1234567',
        ])->assertSessionHasErrors('passport_number');
        $this->assertDatabaseMissing('candidates', ['email' => 'other@example.com']);
    }

    public function test_the_student_page_shows_only_the_last_four_characters(): void
    {
        $this->seedRoles();
        $admin = User::factory()->admin()->create();
        $candidate = Candidate::factory()->create(['passport_number' => 'BX1234567']);

        $this->actingAs($admin)->get("/candidates/{$candidate->id}")->assertOk()->assertSee('4567')->assertDontSee('BX1234567');
    }
}
