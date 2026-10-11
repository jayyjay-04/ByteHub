<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'academic_period_id',

        'student_number',
        'membership_id',

        'first_name',
        'middle_name',
        'last_name',

        'course',
        'year_level',
        'section',

        'role',
        'officer_position',

        'membership_started_at',
        'membership_expires_at',

        'status',
    ];

    protected $casts = [
        'membership_started_at' => 'datetime',
        'membership_expires_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | User Relationship
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class
        )->withTrashed();
    }

    /*
    |--------------------------------------------------------------------------
    | Academic Period Relationship
    |--------------------------------------------------------------------------
    */

    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(
            AcademicPeriod::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Full Name
    |--------------------------------------------------------------------------
    */

    public function fullName(): string
    {
        return trim(
            $this->first_name.' '.
            ($this->middle_name
                ? $this->middle_name.' '
                : '').
            $this->last_name
        );
    }
}
