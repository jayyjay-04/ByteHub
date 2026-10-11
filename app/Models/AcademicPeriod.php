<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicPeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year',
        'semester',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Membership History Relationship
    |--------------------------------------------------------------------------
    */

    public function membershipHistories(): HasMany
    {
        return $this->hasMany(
            MembershipHistory::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Active Academic Period
    |--------------------------------------------------------------------------
    */

    public static function active(): ?self
    {
        return self::where(
            'is_active',
            true
        )->first();
    }

    /*
    |--------------------------------------------------------------------------
    | Display Name
    |--------------------------------------------------------------------------
    */

    public function getDisplayNameAttribute(): string
    {
        return $this->academic_year.
            ' - '.
            $this->semester;
    }
}
