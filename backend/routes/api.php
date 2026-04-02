<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\PaymentController;

// ─── Candidats ────────────────────────────────────────────
Route::get('/candidates',       [CandidateController::class, 'index']);
Route::get('/candidates/{id}',  [CandidateController::class, 'show']);

// ─── Classement ───────────────────────────────────────────
Route::get('/ranking',          [CandidateController::class, 'ranking']);

// ─── Vote direct (sans paiement) ──────────────────────────
Route::post('/vote',            [VoteController::class, 'store']);

// ─── Paiement multi-méthodes ──────────────────────────────
Route::post('/pay',                      [PaymentController::class, 'pay']);
Route::post('/payment/confirm/{id}',     [PaymentController::class, 'confirm']);
Route::get('/payment/history/{candidate_id}', [PaymentController::class, 'history']);
