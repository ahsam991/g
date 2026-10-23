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
        $branch = Branch::where('code', 'LON')->first();

        $admin = User::firstOrCreate(
            ['email' => 'admin@gconsultancy.co.uk'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role_id' => Role::where('slug', Role::ADMIN)->value('id'),
                'branch_id' => $branch?->id,
                'status' => 'active',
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
            ]
        );
        $consultant->forceFill(['email_verified_at' => now()])->save();

        $this->command?->info('Default users created (password: "password"):');
        $this->command?->line('  Admin:      admin@gconsultancy.co.uk');
        $this->command?->line('  Consultant: consultant@gconsultancy.co.uk');
    }
}
