<?php

namespace App\Http\Controllers;

use App\Models\Candidate;

class CandidateController extends Controller
{
    // Liste candidats
    public function index()
    {
        return Candidate::all();
    }

    // Classement
    public function ranking()
    {
        return Candidate::orderByDesc('total_votes')->get();
    }

    // Détail candidat
    public function show($id)
    {
        return Candidate::findOrFail($id);
    }
}
