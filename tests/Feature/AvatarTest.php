<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AvatarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRoles();
        Storage::fake('private');
    }

    private function realPng(): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'av').'.png';
        $image = imagecreatetruecolor(800, 600);
        imagefill($image, 0, 0, imagecolorallocate($image, 23, 96, 94));
        imagepng($image, $path);

        return new UploadedFile($path, 'me.png', 'image/png', null, true);
    }

    public function test_a_picture_is_re_encoded_to_a_400px_webp_square(): void
    {
        $user = User::factory()->consultant()->create();

        $this->actingAs($user)->post(route('avatar.update'), ['avatar' => $this->realPng()])->assertRedirect();

        $path = $user->fresh()->avatar_path;
        Storage::disk('private')->assertExists($path);
        [$width, $height, $type] = getimagesizefromstring(Storage::disk('private')->get($path));
        $this->assertSame([400, 400, IMAGETYPE_WEBP], [$width, $height, $type]);
    }

    public function test_a_script_named_like_a_picture_is_refused(): void
    {
        $user = User::factory()->consultant()->create();
        $path = tempnam(sys_get_temp_dir(), 'av');
        file_put_contents($path, '<?php echo "x"; ?>');

        $this->actingAs($user)->post(route('avatar.update'), ['avatar' => new UploadedFile($path, 'me.jpg', 'image/jpeg', null, true)])
            ->assertSessionHasErrors('avatar');
        $this->assertNull($user->fresh()->avatar_path);
    }

    public function test_a_students_picture_is_seen_by_their_consultant_but_not_by_other_students(): void
    {
        $consultant = User::factory()->consultant()->create();
        $candidate = Candidate::factory()->create(['assigned_to' => $consultant->id]);
        $student = User::factory()->student()->create(['candidate_id' => $candidate->id]);
        $otherStudent = User::factory()->student()->create(['candidate_id' => Candidate::factory()->create()->id]);
        $otherConsultant = User::factory()->consultant()->create();
        $this->actingAs($student)->post(route('avatar.update'), ['avatar' => $this->realPng()]);

        $this->actingAs($student)->get(route('avatars.show', $student))->assertOk();
        $this->actingAs($consultant)->get(route('avatars.show', $student))->assertOk();
        $this->actingAs($otherStudent)->get(route('avatars.show', $student))->assertForbidden();
        $this->actingAs($otherConsultant)->get(route('avatars.show', $student))->assertForbidden();
    }

    public function test_students_see_their_account_inside_the_portal_without_self_delete(): void
    {
        $student = User::factory()->student()->create(['candidate_id' => Candidate::factory()->create()->id]);

        $this->actingAs($student)->get(route('profile.edit'))->assertOk()
            ->assertSee('Appointments')
            ->assertSee('Privacy page')
            ->assertDontSee('Delete Account');
    }
}
