<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CompetitionController extends Controller
{
    // Evolution quotidienne des votes sur les 7 derniers jours
    public function evolution()
    {
        $days = collect(range(0, 6))->map(function($i) {
            return Carbon::now()->subDays($i)->format('Y-m-d');
        })->reverse()->values();

        $candidates = Candidate::all();
        
        $evolutionData = $candidates->map(function($c) use ($days) {
            $history = [];
            foreach($days as $day) {
                // Nombre de votes pour ce candidat ce jour là
                $history[] = DB::table('payments')
                    ->where('candidate_id', $c->id)
                    ->where('status', 'success')
                    ->whereDate('created_at', $day)
                    ->sum('votes');
            }
            
            return [
                'id' => $c->id,
                'name' => $c->name,
                'history' => $history,
                'labels' => $days
            ];
        });

        return response()->json($evolutionData);
    }

    // Liste des éliminations
    public function eliminations()
    {
        return Candidate::where('is_eliminated', true)
            ->orderByDesc('eliminated_at')
            ->get();
    }
}
