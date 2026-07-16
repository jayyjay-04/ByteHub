<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentQr extends Model
{
    protected $fillable = [
        'qr_code',
        'contact_number',
    ];
}
