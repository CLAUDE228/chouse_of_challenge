<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class CompetitionSeeder extends Seeder
{
    public function run()
    {
        // 1. Créer ou récupérer des candidats
        $c1 = Candidate::firstOrCreate(['name' => 'Jean-Luc'], [
            'photo' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Jean',
            'total_votes' => 1250
        ]);
        $c2 = Candidate::firstOrCreate(['name' => 'Marie-Claire'], [
            'photo' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Marie',
            'total_votes' => 980
        ]);
        
        // 2. Simuler des éliminés
        Candidate::create([
            'name' => 'Paul l\'Éliminé',
            'photo' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Paul',
            'total_votes' => 450,
            'is_eliminated' => true,
            'eliminated_at' => Carbon::now()->subDays(2)
        ]);

        Candidate::create([
            'name' => 'Sophie Déjà Partie',
            'photo' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Sophie',
            'total_votes' => 320,
            'is_eliminated' => true,
            'eliminated_at' => Carbon::now()->subDays(5)
        ]);

        // 3. Simuler historique de votes (Payments) pour le graphique
        for ($i = 0; $i < 7; $i++) {
            $date = Carbon::now()->subDays($i);
            
            // On ajoute quelques votes "réussis" chaque jour
            Payment::create([
                'candidate_id' => $c1->id,
                'votes' => rand(50, 150),
                'amount' => rand(500, 1500),
                'payment_method' => 'wave',
                'status' => 'success',
                'created_at' => $date
            ]);

            Payment::create([
                'candidate_id' => $c2->id,
                'votes' => rand(30, 100),
                'amount' => rand(300, 1000),
                'payment_method' => 'momo',
                'status' => 'success',
                'created_at' => $date
            ]);
        }
    }
}
