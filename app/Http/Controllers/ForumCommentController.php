<?php

namespace App\Http\Controllers;

use App\Models\ForumComment;
use App\Models\ForumPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests\StoreCommentRequest;

class ForumCommentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Store Comment
    |--------------------------------------------------------------------------
    */

public function store(StoreCommentRequest $request, ForumPost $forumPost)  
  {
        if ($forumPost->is_locked) {

            abort(403);

        }

        $validated = $request->validated([

            'content' => 'required|string|max:5000',

        ]);

        ForumComment::create([

            'forum_post_id' => $forumPost->id,

            'user_id' => Auth::id(),

            'content' => $validated['content'],

        ]);

        return back()->with(

            'success',

            'Comment posted successfully.'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Reply
    |--------------------------------------------------------------------------
    */

public function reply(StoreCommentRequest $request, ForumComment $forumComment)
    {
        if ($forumComment->parent_comment_id !== null) {

            return back()->withErrors([

                'reply' => 'Replies cannot have replies.'

            ]);

        }

        if ($forumComment->post->is_locked) {

            abort(403);

        }

       $validated = $request->validated([

            'content' => 'required|string|max:5000',

        ]);

        ForumComment::create([

            'forum_post_id' => $forumComment->forum_post_id,

            'user_id' => Auth::id(),

            'parent_comment_id' => $forumComment->id,

            'content' => $validated['content'],

        ]);

        return back()->with(

            'success',

            'Reply added successfully.'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Comment
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, ForumComment $forumComment)
    {
        abort_if(

            Auth::id() !== $forumComment->user_id,

            403

        );

        $validated = $request->validated([

            'content' => 'required|string|max:5000',

        ]);

        $forumComment->update([

            'content' => $validated['content'],

            'is_edited' => true,

            'edited_at' => now(),

        ]);

        return back()->with(

            'success',

            'Comment updated successfully.'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Comment
    |--------------------------------------------------------------------------
    */

    public function destroy(ForumComment $forumComment)
    {
        abort_if(

            Auth::id() !== $forumComment->user_id &&

            !in_array(

                Auth::user()->role,

                ['admin', 'officer']

            ),

            403

        );

        $forumComment->delete();

        return back()->with(

            'success',

            'Comment deleted successfully.'

        );
    }
}