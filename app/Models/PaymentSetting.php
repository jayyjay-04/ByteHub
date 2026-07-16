<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSetting extends Model
{
    protected $fillable = [
        'gcash_qr',
        'gcash_number',
        'membership_fee',
        'registration_open',
    ];
}
