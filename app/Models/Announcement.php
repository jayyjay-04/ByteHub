<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [

        'title',

        'body',

        'category',

        'meeting_id',

        'cover_photo',

        'attachment',

        'views',

        'created_by',

        'pinned',

    ];

    protected $casts = [

        'pinned' => 'boolean',

    ];

    /*
    |--------------------------------------------------------------------------

    | Relationships

    |--------------------------------------------------------------------------

    */

    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function meeting()
    {
        return $this->belongsTo(
            Meeting::class
        );
    }
}
