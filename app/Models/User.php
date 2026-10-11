<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'officer_position',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Core Relationships
    |--------------------------------------------------------------------------
    */

    public function memberProfile()
    {
        return $this->hasOne(MemberProfile::class);
    }

    public function adminProfile()
    {
        return $this->hasOne(AdminProfile::class);
    }

    public function emergencyContact()
    {
        return $this->hasOne(EmergencyContact::class);
    }

    public function payments()
    {
        return $this->hasMany(MembershipPayment::class);
    }

    public function membershipHistories()
    {
        return $this->hasMany(
            MembershipHistory::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Event Relationships
    |--------------------------------------------------------------------------
    */

    // Events created by admin or officer
    public function createdEvents()
    {
        return $this->hasMany(
            Event::class,
            'created_by'
        );
    }

    // Events registered by member
    public function eventRegistrations()
    {
        return $this->hasMany(
            EventRegistration::class
        );
    }

    // Attendance records
    public function attendances()
    {
        return $this->hasMany(
            Attendance::class
        );
    }

    /*
|--------------------------------------------------------------------------
| Forum Relationships
|--------------------------------------------------------------------------
*/

    public function forumPosts()
    {
        return $this->hasMany(
            ForumPost::class
        );
    }

    public function forumComments()
    {
        return $this->hasMany(
            ForumComment::class
        );
    }

    public function forumPollVotes()
    {
        return $this->hasMany(
            ForumPollVote::class
        );
    }

    public function forumReports()
    {
        return $this->hasMany(
            ForumReport::class,
            'reporter_id'
        );
    }

    /*
|--------------------------------------------------------------------------
| Notification Relationships
|--------------------------------------------------------------------------
*/

    public function notifications()
    {
        return $this->hasMany(
            NotificationUser::class
        );
    }

    public function unreadNotifications()
    {
        return $this->hasMany(
            NotificationUser::class
        )
            ->where('is_read', false);
    }
}
