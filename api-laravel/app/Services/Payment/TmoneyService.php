<?php

namespace App\Services\Payment;

class TmoneyService { public function pay($payment) { return ['message' => 'Paiement TMoney', 'payment_id' => $payment->id, 'status' => 'pending']; } }
