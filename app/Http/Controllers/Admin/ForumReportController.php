<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForumReportController extends Controller
{
    public function store(Request $request)
    {

        $request->validate([

            'forum_post_id' => [
                'required',
                'exists:forum_posts,id',
            ],

            'reason' => [
                'required',
            ],

            'description' => [
                'nullable',
                'string',
            ],

        ]);

        ForumReport::create([

            'user_id' => Auth::id(),

            'forum_post_id' => $request->forum_post_id,

            'reason' => $request->reason,

            'description' => $request->description,

            'status' => 'pending',

        ]);

        return back()->with(
            'success',
            'Post reported successfully.'
        );

    }
}
