<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [

        'event_id',

        'user_id',

        'attendance_status',

        'time_in'

    ];

    /*
    |--------------------------------------------------------------------------
    | Event Relationship
    |--------------------------------------------------------------------------
    */

    public function event()
    {
        return $this->belongsTo(
            Event::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | User Relationship
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }
}