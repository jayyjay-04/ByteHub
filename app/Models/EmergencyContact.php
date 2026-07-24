<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmergencyContact extends Model
{
    protected $fillable = [
        'user_id',
        'guardian_name',
        'relationship',
        'contact_number',
        'province',
        'city',
        'barangay',
        'street_address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
