<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'fee_id',
        'event_id',
        'fee_type',
        'payment_title',
        'payment_method',
        'reference_number',
        'amount',
        'membership_duration',
        'membership_started_at',
        'membership_expires_at',
        'proof_of_payment',
        'cor_document',
        'payment_status',
        'approved_by',
        'approved_at',
        'remarks',
        'rejection_reason',
    ];

    protected $casts = [
        'membership_started_at' => 'datetime',
        'membership_expires_at' => 'datetime',
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fee()
    {
        return $this->belongsTo(Fee::class);
    }

    public function approver()
    {
        return $this->belongsTo(
            User::class,
            'approved_by'
        );
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
