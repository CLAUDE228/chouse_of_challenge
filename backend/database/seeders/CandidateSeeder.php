<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Candidate;

class CandidateSeeder extends Seeder
{
    public function run()
    {
        for ($i = 1; $i <= 11; $i++) {
            Candidate::create([
                'name' => 'Candidat ' . $i,
                'photo' => 'https://via.placeholder.com/150',
                'total_votes' => 0
            ]);
        }
    }
}
