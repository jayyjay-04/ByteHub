<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    use HasFactory;

    protected $fillable = [

        'title',

        'description',

        'meeting_link',

        'meeting_date',

        'meeting_time',

        'end_time',

        'meeting_status',

        'post_for',

        'created_by',

    ];

    /*
    |--------------------------------------------------------------------------
    | Creator
    |--------------------------------------------------------------------------
    */

    public function creator()
    {
        return $this->belongsTo(

            User::class,

            'created_by'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Announcement
    |--------------------------------------------------------------------------
    */

    public function announcement()
    {
        return $this->hasOne(

            Announcement::class

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Meeting Status
    |--------------------------------------------------------------------------
    */

    public function updateMeetingStatus()
    {
        $today = now()->toDateString();

        $status = 'finished';

        if ($today < $this->meeting_date) {

            $status = 'upcoming';

        } elseif ($today == $this->meeting_date) {

            $status = 'ongoing';

        }

        if ($this->meeting_status !== $status) {

            $this->update([

                'meeting_status' => $status,

            ]);

        }
    }
}
