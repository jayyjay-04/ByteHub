<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForumPollOption extends Model
{
    use HasFactory;

    protected $fillable = [

        'forum_post_id',
        'option_text',

    ];

    /*
    |--------------------------------------------------------------------------
    | Forum Relationships
    |--------------------------------------------------------------------------
    */

    public function post()
    {
        return $this->belongsTo(
            ForumPost::class,
            'forum_post_id'
        );
    }

    public function votes()
    {
        return $this->hasMany(
            ForumPollVote::class
        );
    }
}
