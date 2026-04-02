<?php

namespace App\Services\Payment;

class FloozService
{
    public function pay($payment)
    {
        // Logique réelle : appel API Flooz ici

        return [
            'message'    => 'Paiement Flooz initié — vérifiez votre téléphone (' . $payment->phone . ')',
            'payment_id' => $payment->id,
            'amount'     => $payment->amount,
            'status'     => 'pending'
        ];
    }
}
