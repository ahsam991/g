<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Production never gets the well-known default accounts. It gets the
        // random-password admin from ProductionSeeder instead.
        if (app()->isProduction()) {
            $this->call(ProductionSeeder::class);

            return;
        }

        $this->call([
            RolePermissionSeeder::class,
            BranchSeeder::class,
            SettingSeeder::class,
            LeadSourceSeeder::class,
            SliderSeeder::class,
            CmsSeeder::class,
            CatalogueSeeder::class,
            DocumentTypeSeeder::class,
        ]);

        $this->createDefaultUsers();
    }

    private function createDefaultUsers(): void
    {
        if (app()->isProduction()) {
            throw new \RuntimeException('Default accounts must never be created in production.');
        }

        $branch = Branch::where('code', 'LON')->first();

        $admin = User::firstOrCreate(
            ['email' => 'admin@gconsultancy.co.uk'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role_id' => Role::where('slug', Role::ADMIN)->value('id'),
                'branch_id' => $branch?->id,
                'status' => 'active',
                'must_change_password' => true,
            ]
        );
        $admin->forceFill(['email_verified_at' => now()])->save();

        $consultant = User::firstOrCreate(
            ['email' => 'consultant@gconsultancy.co.uk'],
            [
                'name' => 'Demo Consultant',
                'password' => Hash::make('password'),
                'role_id' => Role::where('slug', Role::CONSULTANT)->value('id'),
                'branch_id' => $branch?->id,
                'status' => 'active',
                'must_change_password' => true,
            ]
        );
        $consultant->forceFill(['email_verified_at' => now()])->save();

        $this->command?->warn('Local-only default accounts created. Their password is "password" and must be changed at first sign-in.');
        $this->command?->line('  Admin:      admin@gconsultancy.co.uk');
        $this->command?->line('  Consultant: consultant@gconsultancy.co.uk');
    }
}
