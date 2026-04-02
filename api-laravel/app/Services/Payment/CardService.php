<?php

namespace App\Services\Payment;

class CardService { public function pay($payment) { return ['message' => 'Paiement Carte', 'payment_id' => $payment->id, 'status' => 'pending']; } }
