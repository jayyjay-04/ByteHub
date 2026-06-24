<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipPayment extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'proof_of_payment',
        'payment_status',
        'approved_by',
        'approved_at',
        'remarks',
    ];

   public function user()
{
    return $this->belongsTo(User::class);
}

public function approver()
{
    return $this->belongsTo(User::class, 'approved_by');
}

    
}