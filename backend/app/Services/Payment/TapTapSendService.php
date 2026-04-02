<?php

namespace App\Services\Payment;

class TapTapSendService
{
    public function pay($payment)
    {
        // Logique réelle : appel API TapTapSend ici

        return [
            'message'    => 'Paiement TapTapSend initié — vérifiez votre téléphone (' . $payment->phone . ')',
            'payment_id' => $payment->id,
            'amount'     => $payment->amount,
            'status'     => 'pending'
        ];
    }
}
