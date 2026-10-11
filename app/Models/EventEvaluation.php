<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventEvaluation extends Model
{
    use HasFactory;

    protected $fillable = [

        'event_id',

        'user_id',

        'overall_rating',

        'relevance_rating',

        'organization_rating',

        'speaker_rating',

        'comments',

        'submitted_at',

    ];

    protected $casts = [

        'submitted_at' => 'datetime',

        'overall_rating' => 'integer',

        'relevance_rating' => 'integer',

        'organization_rating' => 'integer',

        'speaker_rating' => 'integer',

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
}
