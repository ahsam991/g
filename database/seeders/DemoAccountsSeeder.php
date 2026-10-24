<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Candidate;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Local-only sign-in accounts, one per role, for checking each view.
 * The passwords are public in this file, so it never runs in production.
 *
 *   php artisan db:seed --class=DemoAccountsSeeder
 */
class DemoAccountsSeeder extends Seeder
{
    public const ACCOUNTS = [
        Role::ADMIN => ['admin@gconsultancy.co.uk', 'Administrator', 'Admin@12345'],
        Role::CONSULTANT => ['consultant@gconsultancy.co.uk', 'Demo Consultant', 'Consultant@12345'],
        Role::STUDENT => ['student@gconsultancy.co.uk', 'Demo Student', 'Student@12345'],
    ];

    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('Refusing to create demo accounts in production.');

            return;
        }

        $branchId = Branch::where('code', 'LON')->value('id');
        $users = [];

        foreach (self::ACCOUNTS as $role => [$email, $name, $password]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->forceFill([
                'name' => $user->name ?: $name,
                'password' => Hash::make($password),
                'role_id' => Role::where('slug', $role)->value('id'),
                'branch_id' => $user->branch_id ?? $branchId,
                'status' => 'active',
                'must_change_password' => false,
                'failed_logins' => 0,
                'locked_until' => null,
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
            $users[$role] = $user;
        }

        // The student account needs a student record, assigned to the demo consultant.
        $student = $users[Role::STUDENT];
        $candidate = Candidate::find($student->candidate_id) ?? Candidate::factory()->create([
            'first_name' => 'Demo',
            'last_name' => 'Student',
            'email' => $student->email,
            'assigned_to' => $users[Role::CONSULTANT]->id,
            'branch_id' => $branchId,
        ]);
        $candidate->update(['portal_user_id' => $student->id]);
        $student->forceFill(['candidate_id' => $candidate->id])->save();

        $this->command?->table(['Role', 'Email', 'Password'], collect(self::ACCOUNTS)
            ->map(fn ($a, $role) => [$role, $a[0], $a[2]])->values()->all());
    }
}
