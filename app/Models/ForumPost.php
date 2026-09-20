<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ForumPost extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [

        'user_id',

        'forum_category_id',

        'post_type',

        'title',

        'body',

        'image_path',

        'is_pinned',

        'is_locked',

        'moderation_status',

        'is_edited',

        'edited_at',

        'last_activity_at',

    ];

    /*
    |--------------------------------------------------------------------------
    | Forum Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(
            User::class
        )->withTrashed();
    }

    public function category()
    {
        return $this->belongsTo(
            ForumCategory::class,
            'forum_category_id'
        );
    }

    public function comments()
    {
        return $this->hasMany(
            ForumComment::class
        );
    }

    public function pollOptions()
    {
        return $this->hasMany(
            ForumPollOption::class,
            'forum_post_id'
        );
    }

    public function pollVotes()
    {
        return $this->hasMany(
            ForumPollVote::class,
            'forum_post_id'
        );
    }

    public function reports()
    {
        return $this->hasMany(
            ForumReport::class
        );
    }
}
