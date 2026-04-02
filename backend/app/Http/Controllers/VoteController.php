<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Candidate;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
            'votes' => 'required|integer|min:1|max:20'
        ]);

        // Enregistrer vote
        Vote::create([
            'candidate_id' => $request->candidate_id,
            'votes_count' => $request->votes
        ]);

        // Mettre à jour total votes
        $candidate = Candidate::find($request->candidate_id);
        $candidate->increment('total_votes', $request->votes);

        return response()->json([
            'message' => 'Vote enregistré',
            'total_votes' => $candidate->total_votes
        ]);
    }
}
