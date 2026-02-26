<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vote;

class VoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Vote::updateOrCreate(
            ['user_id' => 4], // Another test voter
            ['candidate_id' => 1] // Assuming candidate_id 1 is Candidate A
        );
        Vote::updateOrCreate(
            ['user_id' => 1], // Another test voter
            ['candidate_id' => 3] // Assuming candidate_id 3 is Candidate C
        );
        Vote::updateOrCreate(
            ['user_id' => 2], // Another test voter
            ['candidate_id' => 1] // Assuming candidate_id 1 is Candidate A
        );
        Vote::updateOrCreate(
            ['user_id' => 3], // Another test voter
            ['candidate_id' => 2] // Assuming candidate_id 2 is Candidate B
        );
    }
}
