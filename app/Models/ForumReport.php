<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForumReport extends Model
{
    use HasFactory;

    protected $fillable = [

        'reporter_id',

        'forum_post_id',

        'forum_comment_id',

        'reason',

        'description',

        'status',

        'action_taken',

        'reviewed_by',

        'reviewed_at',

    ];

    /*
    |--------------------------------------------------------------------------
    | Reported Post
    |--------------------------------------------------------------------------
    */

    public function post()
    {
        return $this->belongsTo(
            ForumPost::class,
            'forum_post_id'
        )
            ->withTrashed();
    }

    /*
    |--------------------------------------------------------------------------
    | User Who Submitted Report
    |--------------------------------------------------------------------------
    */

    public function reporter()
    {

        return $this->belongsTo(
            User::class,
            'reporter_id'
        );

    }

    /*
    |--------------------------------------------------------------------------
    | Reported Comment
    |--------------------------------------------------------------------------
    */

    public function comment()
    {
        return $this->belongsTo(
            ForumComment::class,
            'forum_comment_id'
        )->withTrashed();
    }

    /*
    |--------------------------------------------------------------------------
    | Moderator Who Reviewed Report
    |--------------------------------------------------------------------------
    */

    public function reviewer()
    {

        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );

    }
}
