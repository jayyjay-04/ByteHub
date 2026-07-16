<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ForumComment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [

        'forum_post_id',

        'user_id',

        'parent_comment_id',

        'content',

        'moderation_status',

        'is_edited',

        'edited_at',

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

    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }

    public function parent()
    {
        return $this->belongsTo(
            ForumComment::class,
            'parent_comment_id'
        );
    }

    public function replies()
    {
        return $this->hasMany(
            ForumComment::class,
            'parent_comment_id'
        );
    }

    public function reports()
    {
        return $this->hasMany(
            ForumReport::class
        );
    }
}
