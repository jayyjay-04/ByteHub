<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MembershipPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'fee_type',
        'payment_title',
        'payment_method',
        'reference_number',
        'amount',
        'proof_of_payment',
        'payment_status',
        'approved_by',
        'approved_at',
        'remarks',
    ];

    protected $casts = [

        'approved_at' => 'datetime',

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(
            User::class,
            'approved_by'
        );
    }
}