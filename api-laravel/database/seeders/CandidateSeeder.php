<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Candidate;

class CandidateSeeder extends Seeder
{
    public function run()
    {
        $candidates = [
            ['name' => 'Alice Dupond', 'photo' => 'https://i.pravatar.cc/150?img=1'],
            ['name' => 'Jean Martin', 'photo' => 'https://i.pravatar.cc/150?img=11'],
            ['name' => 'Sarah Connor', 'photo' => 'https://i.pravatar.cc/150?img=5'],
            ['name' => 'David Lee', 'photo' => 'https://i.pravatar.cc/150?img=8'],
            ['name' => 'Emma Watson', 'photo' => 'https://i.pravatar.cc/150?img=9'],
            ['name' => 'Lucas B.', 'photo' => 'https://i.pravatar.cc/150?img=15'],
            ['name' => 'Chloé N.', 'photo' => 'https://i.pravatar.cc/150?img=16'],
            ['name' => 'Marc T.', 'photo' => 'https://i.pravatar.cc/150?img=33'],
            ['name' => 'Sophie V.', 'photo' => 'https://i.pravatar.cc/150?img=34'],
            ['name' => 'Thomas R.', 'photo' => 'https://i.pravatar.cc/150?img=50'],
            ['name' => 'Marie G.', 'photo' => 'https://i.pravatar.cc/150?img=43'],
        ];

        foreach ($candidates as $cand) {
            Candidate::create([
                'name' => $cand['name'],
                'photo' => $cand['photo'],
                'total_votes' => rand(5, 150)
            ]);
        }
    }
}
