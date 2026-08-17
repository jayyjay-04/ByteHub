<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [

        'event_id',

        'user_id',

        'recorded_by',

        'attendance_status',

        'time_in',

    ];

    protected $casts = [

        'time_in' => 'datetime',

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
    | Member Relationship
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(

            User::class

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Officer/Admin Who Recorded Attendance
    |--------------------------------------------------------------------------
    */

    public function recorder()
    {
        return $this->belongsTo(

            User::class,

            'recorded_by'

        );
    }
}
