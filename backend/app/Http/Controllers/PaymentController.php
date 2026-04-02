<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Candidate;
use Illuminate\Http\Request;
use App\Services\Payment\PaymentService;

class PaymentController extends Controller
{
    public function pay(Request $request)
    {
        $request->validate([
            'candidate_id'  => 'required|exists:candidates,id',
            'votes'         => 'required|integer|min:1|max:20',
            'payment_method'=> 'required|in:momo,flooz,wave,card,tmoney,taptapsend',
            'phone'         => 'nullable|string',
            'card_number'   => 'nullable|string',
            'card_expiry'   => 'nullable|string',
            'card_cvv'      => 'nullable|string',
        ]);

        $amount = $request->votes * 100; // 1 vote = 100 FCFA

        $payment = Payment::create([
            'candidate_id'   => $request->candidate_id,
            'votes'          => $request->votes,
            'amount'         => $amount,
            'phone'          => $request->phone,
            'card_number'    => $request->card_number,
            'card_expiry'    => $request->card_expiry,
            'card_cvv'       => $request->card_cvv,
            'payment_method' => $request->payment_method,
            'status'         => 'pending'
        ]);

        $service = new PaymentService();
        $response = $service->handle($payment);

        return response()->json($response);
    }

    // Simulation callback de confirmation de paiement
    public function confirm($id)
    {
        $payment = Payment::findOrFail($id);

        if ($payment->status === 'success') {
            return response()->json(['message' => 'Paiement déjà validé']);
        }

        $payment->status = 'success';
        $payment->transaction_id = uniqid('txn_');
        $payment->save();

        $candidate = Candidate::find($payment->candidate_id);
        $candidate->increment('total_votes', $payment->votes);

        return response()->json([
            'message'     => 'Paiement validé — votes ajoutés ✅',
            'total_votes' => $candidate->total_votes
        ]);
    }

    // Historique paiements d'un candidat
    public function history($candidate_id)
    {
        return Payment::where('candidate_id', $candidate_id)
            ->where('status', 'success')
            ->get();
    }
}
