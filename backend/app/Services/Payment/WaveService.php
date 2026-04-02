<?php

namespace App\Services\Payment;

class WaveService
{
    public function pay($payment)
    {
        // Logique réelle : appel API Wave ici
        // Ex: Http::post('https://api.wave.com/v1/checkout/sessions', [...])

        return [
            'message'    => 'Paiement Wave initié — vérifiez votre téléphone (' . $payment->phone . ')',
            'payment_id' => $payment->id,
            'amount'     => $payment->amount,
            'status'     => 'pending'
        ];
    }
}
