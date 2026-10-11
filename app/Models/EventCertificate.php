<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventCertificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'user_id',
        'certificate_number',
        'issued_at',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(
            Event::class
        );
    }

    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }
}
