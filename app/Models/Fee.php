<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    use HasFactory;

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
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function payments()
    {
        return $this->hasMany(MembershipPayment::class, 'fee_id');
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

        return now()->greaterThan($this->due_date->copy()->endOfDay());
    }

    public function isOpen()
    {
        return ! $this->isClosed();
    }
}
