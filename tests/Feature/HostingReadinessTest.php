<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\BranchSeeder;
use Database\Seeders\DemoAccountsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HostingReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_images_are_served_without_the_storage_symlink(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('sliders/hero.png', UploadedFile::fake()->image('hero.png')->getContent());

        $this->get('/storage/sliders/hero.png')->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get('/storage/sliders/missing.png')->assertNotFound();
        $this->get('/storage/..%2F..%2F.env')->assertNotFound();
    }

    public function test_private_files_are_never_reachable_through_the_public_storage_route(): void
    {
        Storage::fake('public');
        Storage::fake('private');
        Storage::disk('private')->put('candidates/x/passport.pdf', 'secret');

        $this->get('/storage/candidates/x/passport.pdf')->assertNotFound();
    }

    public function test_private_disk_is_configured_outside_the_web_root(): void
    {
        $this->assertSame(storage_path('app/private'), config('filesystems.disks.private.root'));
        $this->assertFalse(config('filesystems.disks.local.serve'));
    }

    public function test_favicon_tags_are_on_the_public_site_and_sign_in_page(): void
    {
        $this->get('/')->assertSee('favicon.png', false)->assertSee('apple-touch-icon.png', false);
        $this->get('/login')->assertSee('favicon.png', false);
    }

    public function test_demo_accounts_seeder_creates_one_working_account_per_role(): void
    {
        $this->seedRoles();
        $this->seed(BranchSeeder::class);
        $this->seed(DemoAccountsSeeder::class);

        foreach (DemoAccountsSeeder::ACCOUNTS as $role => [$email, , $password]) {
            $user = User::where('email', $email)->first();
            $this->assertSame($role, $user->role->slug);
            $this->assertTrue(Hash::check($password, $user->password));
        }

        $student = User::where('email', 'student@gconsultancy.co.uk')->first();
        $this->assertNotNull($student->candidate_id);
        $this->post('/login', ['email' => $student->email, 'password' => 'Student@12345'])->assertRedirect();
        $this->assertAuthenticatedAs($student);
    }

    public function test_demo_accounts_seeder_refuses_to_run_in_production(): void
    {
        $this->seedRoles();
        $this->app['env'] = 'production';
        (new DemoAccountsSeeder)->run();

        $this->assertFalse(User::where('email', 'student@gconsultancy.co.uk')->exists());
    }
}
