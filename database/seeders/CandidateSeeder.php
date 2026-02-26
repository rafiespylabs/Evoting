<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Candidate;
class CandidateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Candidate::updateOrCreate(
            ['name' => 'Candidate A'],
            ['party' => 'Party A'],
            ['description' => 'Experienced leader with a vision for progress.'],
            ['is_active' => true]
        );
        Candidate::updateOrCreate(
            ['name' => 'Candidate B'],
            ['party' => 'Party B'],
            ['description' => 'Innovative thinker with a passion for community development.'],
            ['is_active' => true]   
        );
        Candidate::updateOrCreate(
            ['name' => 'Candidate C'],
            ['party' => 'Party C'],
            ['description' => 'Dedicated public servant focused on social justice.'],
            ['is_active' => true]
        );
    }
}
