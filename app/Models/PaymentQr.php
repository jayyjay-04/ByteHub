<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentQr extends Model
{
    protected $fillable = [
        'qr_code',
        'gcash_number',
        'contact_number',
        'email',
        'facebook_link',
    ];
}
