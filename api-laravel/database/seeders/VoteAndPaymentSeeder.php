<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Candidate;
use App\Models\Vote;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class VoteAndPaymentSeeder extends Seeder
{
    public function run()
    {
        $candidates = Candidate::all();
        $methods = ['momo', 'flooz', 'wave', 'taptapsend', 'tmoney', 'card'];

        foreach ($candidates as $candidate) {
            // Entre 1 et 5 paiements et votes générés aléatoirement pour chaque candidat
            $numVotes = rand(1, 5);
            
            for ($i = 0; $i < $numVotes; $i++) {
                $voteCountForThisPayment = rand(1, 20);
                $method = $methods[array_rand($methods)];
                
                // 1. Ajouter le paiement
                Payment::create([
                    'candidate_id' => $candidate->id,
                    'votes' => $voteCountForThisPayment,
                    'amount' => $voteCountForThisPayment * 100, // 1 vote = 100f
                    'payment_method' => $method,
                    'phone' => in_array($method, ['card']) ? null : '9' . rand(0, 9) . rand(100000, 999999), // ex: 90123456
                    'card_number' => $method === 'card' ? '4000 1200 8900 ' . rand(1000, 9999) : null,
                    'card_expiry' => $method === 'card' ? '12/26' : null,
                    'card_cvv' => $method === 'card' ? rand(100, 999) : null,
                    'transaction_id' => 'txn_seed_' . uniqid(),
                    'status' => 'success'
                ]);

                // 2. Ajouter la ligne du vote (historique)
                Vote::create([
                    'candidate_id' => $candidate->id,
                    'votes_count' => $voteCountForThisPayment
                ]);

                // 3. Incrémenter les votes du candidat
                $candidate->increment('total_votes', $voteCountForThisPayment);
            }
        }
    }
}
