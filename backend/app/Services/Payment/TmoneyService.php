<?php

namespace App\Services\Payment;

class TmoneyService
{
    public function pay($payment)
    {
        // Logique réelle : appel API Togocel TMoney ici

        return [
            'message'    => 'Paiement TMoney initié — vérifiez votre téléphone (' . $payment->phone . ')',
            'payment_id' => $payment->id,
            'amount'     => $payment->amount,
            'status'     => 'pending'
        ];
    }
}
