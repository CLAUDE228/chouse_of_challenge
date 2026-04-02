<?php

namespace App\Services\Payment;

class MomoService
{
    public function pay($payment)
    {
        // Logique réelle : appel API MTN MoMo ici
        // Ex: Http::post('https://api.mtn.com/momo/...', [...])

        return [
            'message'    => 'Paiement MTN MoMo initié — vérifiez votre téléphone (' . $payment->phone . ')',
            'payment_id' => $payment->id,
            'amount'     => $payment->amount,
            'status'     => 'pending'
        ];
    }
}
