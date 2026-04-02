<?php

namespace App\Services\Payment;

class MomoService { public function pay($payment) { return ['message' => 'Paiement MoMo', 'payment_id' => $payment->id, 'status' => 'pending']; } }
