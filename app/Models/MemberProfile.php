<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MemberProfile extends Model
{
    use SoftDeletes;

    protected $fillable = [

        'user_id',

        'student_number',

        'membership_id',

        'qr_token',

        'qr_code_path',

        'first_name',

        'middle_name',

        'last_name',

        'facebook_link',

        'mobile_number',

        'course',

        'year_level',

        'section',

    ];

    /*
    |--------------------------------------------------------------------------
    | User Relationship
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /*
    |--------------------------------------------------------------------------
    | Emergency Contact Relationship
    |--------------------------------------------------------------------------
    */

    public function emergencyContact()
    {
        return $this->hasOne(

            EmergencyContact::class,

            'user_id',

            'user_id'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Full Name Helper
    |--------------------------------------------------------------------------
    */

    public function fullName()
    {
        return trim(

            $this->first_name.' '.

            $this->middle_name.' '.

            $this->last_name

        );
    }
}
