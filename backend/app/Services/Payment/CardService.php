<?php

namespace App\Services\Payment;

class CardService
{
    public function pay($payment)
    {
        // Logique réelle : appel Stripe / CinetPay / etc. ici
        // Ex: Http::post('https://api.stripe.com/v1/charges', [...])

        return [
            'message'    => 'Paiement par carte bancaire initié',
            'payment_id' => $payment->id,
            'amount'     => $payment->amount,
            'status'     => 'pending'
        ];
    }
}
