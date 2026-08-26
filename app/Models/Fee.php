<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'fee_type',
        'amount',
        'due_date',
        'status',
        'duration_months',
        'created_by',
    ];

    protected $casts = [
        'due_date' => 'date',
        'deleted_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function payments()
    {
        return $this->hasMany(
            MembershipPayment::class,
            'fee_id'
        );
    }

    public function payment()
    {
        return $this->hasOne(
            MembershipPayment::class,
            'fee_id'
        )->where(
            'user_id',
            auth()->id()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Fee Status
    |--------------------------------------------------------------------------
    */

    public function isClosed()
    {
        if ($this->status !== 'open') {
            return true;
        }

        if (! $this->due_date) {
            return false;
        }

        return now()->greaterThan(
            $this->due_date->copy()->endOfDay()
        );
    }

    public function isOpen()
    {
        return ! $this->isClosed();
    }
}
