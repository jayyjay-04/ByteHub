<?php

namespace App\Http\Controllers;

use App\Http\Requests\VotePollRequest;
use App\Models\ForumPollOption;
use App\Models\ForumPollVote;
use App\Models\ForumPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

            ! in_array(

                Auth::user()->role,

                ['admin', 'officer']

            ),

            403

        );

        abort_if(

            $forumPost->post_type !== 'poll',

            404

        );

        $validated = $request->validate([

            'options' => 'required|array|min:2|max:10',

            'options.*' => 'required|string|max:255',

        ]);

        foreach ($validated['options'] as $option) {

            ForumPollOption::create([

                'forum_post_id' => $forumPost->id,

                'option_text' => trim($option),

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

        $validated = $request->validated();

        $option = ForumPollOption::where(

            'id',

            $validated['option_id']

        )
            ->where(

                'forum_post_id',

                $forumPost->id

            )
            ->firstOrFail();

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

                'vote' => 'You have already voted in this poll.',

            ]);

        }

        ForumPollVote::create([

            'forum_post_id' => $forumPost->id,

            'forum_poll_option_id' => $option->id,

            'user_id' => Auth::id(),

        ]);

        return back()->with(

            'success',

            'Vote submitted successfully.'

        );
    }
}
