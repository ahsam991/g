<?php

namespace Tests\Feature\Candidates;

use App\Models\Candidate;
use App\Models\User;
use Database\Seeders\DocumentTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidateShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_student_page_opens_when_document_fields_exist(): void
    {
        $this->seedRoles();
        $this->seed(DocumentTypeSeeder::class);
        $admin = User::factory()->admin()->create();
        $candidate = Candidate::factory()->create(['student_type' => 'international']);

        $this->actingAs($admin)->get("/candidates/{$candidate->id}")
            ->assertOk()
            ->assertSee($candidate->first_name);
    }
}
