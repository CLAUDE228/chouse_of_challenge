<?php

namespace App\Services\Payment;

class WaveService { public function pay($payment) { return ['message' => 'Paiement Wave', 'payment_id' => $payment->id, 'status' => 'pending']; } }
