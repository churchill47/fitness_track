<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TeamMember;

class TeamMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TeamMember::create([
            'name' => 'John Doe',
            'position' => 'Head Coach',
            'bio' => 'John is a certified personal trainer with over 10 years of experience in the fitness industry.',
        ]);

        TeamMember::create([
            'name' => 'Jane Smith',
            'position' => 'Yoga Instructor',
            'bio' => 'Jane is a certified yoga instructor who specializes in Vinyasa and Hatha yoga.',
        ]);

        TeamMember::create([
            'name' => 'Mike Johnson',
            'position' => 'Nutritionist',
            'bio' => 'Mike is a registered dietitian who can help you create a personalized nutrition plan.',
        ]);
    }
}
