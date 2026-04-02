<?php

namespace App\Services\Payment;

class FloozService { public function pay($payment) { return ['message' => 'Paiement Flooz', 'payment_id' => $payment->id, 'status' => 'pending']; } }
