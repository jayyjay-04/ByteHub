<?php

namespace App\Http\Controllers;

use App\Models\ForumPollOption;
use App\Models\ForumPollVote;
use App\Models\ForumPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests\VotePollRequest;

class ForumPollController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Store Poll Options
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, ForumPost $forumPost)
    {
        abort_if(

            !in_array(

                Auth::user()->role,

                ['admin', 'officer']

            ),

            403

        );

        abort_if(

            $forumPost->post_type !== 'poll',

            404

        );

        $validated = $request->validated([

            'options' => 'required|array|min:2|max:10',

            'options.*' => 'required|string|max:255',

        ]);

        foreach ($validated['options'] as $option) {

            ForumPollOption::create([

                'forum_post_id' => $forumPost->id,

                'option_text' => $option,

            ]);

        }

        return back()->with(

            'success',

            'Poll created successfully.'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Vote
    |--------------------------------------------------------------------------
    */

    public function vote(VotePollRequest $request, ForumPost $forumPost)
    {
        abort_if(

            $forumPost->post_type !== 'poll',

            404

        );

        $validated = $request->validated([

            'option_id' =>

            'required|exists:forum_poll_options,id',

        ]);

        $alreadyVoted = ForumPollVote::where(

            'forum_post_id',

            $forumPost->id

        )

        ->where(

            'user_id',

            Auth::id()

        )

        ->exists();

        if ($alreadyVoted) {

            return back()->withErrors([

                'vote' =>

                'You have already voted in this poll.'

            ]);

        }

        $option = ForumPollOption::findOrFail(

            $validated['option_id']

        );

        if (

            $option->forum_post_id !==

            $forumPost->id

        ) {

            abort(403);

        }

        ForumPollVote::create([

            'forum_post_id' =>

            $forumPost->id,

            'forum_poll_option_id' =>

            $option->id,

            'user_id' =>

            Auth::id(),

        ]);

        return back()->with(

            'success',

            'Vote submitted successfully.'

        );
    }
}