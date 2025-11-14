<?php

namespace Database\Seeders;

use App\Models\FacultyMember;
use Illuminate\Database\Seeder;

class FacultyMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ranks = ['Instructor', 'Assistant Professor', 'Associate Professor', 'Professor', 'Lecturer'];
        $statuses = ['Full-time', 'Part-time', 'Contractual'];
        $educQualifications = ['Bachelor\'s Degree', 'Master\'s Degree', 'Doctorate (PhD)', 'Master\'s with units'];
        $eligibilities = ['None', 'LET Passer', 'Civil Service Eligible', 'Board Passer'];
        $colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E2', '#F8B739', '#52B788'];

        $faker = \Faker\Factory::create();

        // Create 20 faculty members with realistic data
        for ($i = 0; $i < 20; $i++) {
            FacultyMember::create([
                'first_name' => $faker->firstName(),
                'last_name' => $faker->lastName(),
                'middle_initial' => strtoupper($faker->randomLetter()),
                'rank' => $faker->randomElement($ranks),
                'status' => $faker->randomElement($statuses),
                'color' => $faker->randomElement($colors),
                'availability' => true, // 80% chance of being available
                'educ_qualification' => $faker->randomElement($educQualifications),
                'years_in_service' => $faker->numberBetween(1, 30),
                'eligibility' => $faker->randomElement($eligibilities),
            ]);
        }
    }
}
