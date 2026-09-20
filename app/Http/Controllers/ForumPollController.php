<?php

namespace App\Http\Controllers;

use App\Http\Requests\VotePollRequest;
use App\Models\ForumPollOption;
use App\Models\ForumPollVote;
use App\Models\ForumPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ForumPollController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Store Poll Options
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, ForumPost $forumPost)
    {
        $user = Auth::user();

        $canCreatePoll =
            $user->role === 'admin'
            || (
                $user->role === 'officer'
                && in_array(
                    $user->officer_position,
                    [
                        'president',
                        'vice_president_internal',
                    ],
                    true
                )
            );

        abort_if(! $canCreatePoll, 403);

        abort_if(
            $forumPost->post_type !== 'poll',
            404
        );

        $validated = $request->validate([

            'options' => [
                'required',
                'array',
                'min:2',
                'max:4',
            ],

            'options.*' => [
                'required',
                'string',
                'max:255',
                'distinct',
            ],

        ]);

        foreach ($validated['options'] as $option) {

            $forumPost->pollOptions()->create([

                'option_text' => trim($option),

            ]);

        }

        $forumPost->update([
            'last_activity_at' => now(),
        ]);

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

        abort_if(
            $forumPost->is_locked,
            403,
            'This poll has been locked.'
        );

        $validated = $request->validated();

        $option = ForumPollOption::where(
            'forum_post_id',
            $forumPost->id
        )
            ->where(
                'id',
                $validated['option_id']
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

        try {

            DB::transaction(function () use ($forumPost, $option) {

                ForumPollVote::create([

                    'forum_post_id' => $forumPost->id,

                    'forum_poll_option_id' => $option->id,

                    'user_id' => Auth::id(),

                ]);

                $forumPost->update([
                    'last_activity_at' => now(),
                ]);

            });

        } catch (\Throwable $e) {

            return back()->withErrors([

                'vote' => 'You have already voted in this poll.',

            ]);

        }

        return back()->with(

            'success',

            'Vote submitted successfully.'

        );
    }
}
