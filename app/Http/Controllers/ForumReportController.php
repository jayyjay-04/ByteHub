<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ForumReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ForumPost;

class ForumReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Submit Report
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, ForumPost $forumPost)
    {

        $validated = $request->validate([

            'reason' => [
                'required',
                'string',
            ],

            'details' => [
                'nullable',
                'string',
                'max:300',
            ],

        ]);

        ForumReport::create([

            'reporter_id' => auth()->id(),

            'forum_post_id' => $forumPost->id,

            'forum_comment_id' => null,

            'reason' => $validated['reason'],

            'description' => $validated['details'] ?? null,

            'status' => 'pending',

        ]);

        return back()->with(

            'success',

            'Report submitted successfully.'

        );

    }
}
