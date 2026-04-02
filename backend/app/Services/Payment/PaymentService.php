<?php

namespace App\Services\Payment;

class PaymentService
{
    public function handle($payment)
    {
        switch ($payment->payment_method) {
            case 'momo':
                return (new MomoService())->pay($payment);
            case 'tmoney':
                return (new TmoneyService())->pay($payment);
            case 'taptapsend':
                return (new TapTapSendService())->pay($payment);
            case 'wave':
                return (new WaveService())->pay($payment);
            case 'flooz':
                return (new FloozService())->pay($payment);
            case 'card':
                return (new CardService())->pay($payment);
            default:
                return ['error' => 'Moyen de paiement invalide'];
        }
    }
}
