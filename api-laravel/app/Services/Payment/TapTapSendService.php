<?php

namespace App\Services\Payment;

class TapTapSendService { public function pay($payment) { return ['message' => 'Paiement TapTap', 'payment_id' => $payment->id, 'status' => 'pending']; } }
