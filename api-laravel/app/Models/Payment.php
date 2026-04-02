<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'candidate_id',
        'votes',
        'amount',
        'phone',
        'card_number',
        'card_expiry',
        'card_cvv',
        'payment_method',
        'transaction_id',
        'status'
    ];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
}
