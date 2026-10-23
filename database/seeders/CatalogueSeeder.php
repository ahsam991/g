<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Intake;
use App\Models\StudyLevel;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class CatalogueSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedDestinations();
        $this->seedStudyLevels();
        $this->seedIntakes();
        $this->seedSubjects();
    }

    private function seedDestinations(): void
    {
        $destinations = [
            ['name' => 'Finland', 'flag' => "\u{1F1EB}\u{1F1EE}", 'short_description' => 'English-taught degrees with a strong research base'],
            ['name' => 'Middle East', 'flag' => "\u{1F1E6}\u{1F1EA}", 'short_description' => 'International campuses across the UAE, Qatar and Oman'],
        ];

        $next = (int) Destination::max('sort_order') + 1;
        foreach ($destinations as $d) {
            Destination::firstOrCreate(['name' => $d['name']], $d + ['sort_order' => $next++]);
        }
    }

    private function seedStudyLevels(): void
    {
        foreach (['Foundation', 'Undergraduate', 'Pre-Masters', 'Masters'] as $i => $name) {
            StudyLevel::firstOrCreate(['name' => $name], ['sort_order' => $i]);
        }
    }

    private function seedIntakes(): void
    {
        foreach (['January' => 1, 'May' => 5, 'September' => 9] as $name => $month) {
            Intake::firstOrCreate(['name' => $name], ['month' => $month, 'sort_order' => $month]);
        }
    }

    private function seedSubjects(): void
    {
        foreach (['Business', 'Computing', 'Engineering', 'Health and Medicine', 'Law', 'Social Sciences'] as $name) {
            Subject::firstOrCreate(['name' => $name]);
        }
    }
}
