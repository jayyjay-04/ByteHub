<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreForumPostRequest;
use App\Http\Requests\UpdateForumPostRequest;
use App\Models\ForumCategory;
use App\Models\ForumPost;
use App\Models\UsefulLink;
use App\Services\ForumContentFilterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ForumController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Forum Feed
    |--------------------------------------------------------------------------
    */

    public function index(
        Request $request
    ) {
        $query =
            ForumPost::query()
                ->where(
                    'moderation_status',
                    'visible'
                )
                ->with([
                    'user.memberProfile',
                    'category',
                    'pollOptions.votes',
                    'pollVotes',
                ])
                ->withCount(
                    'comments'
                );

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if (
            $request->filled(
                'search'
            )
        ) {

            $search =
                $request->search;

            $query->where(
                function ($q) use ($search) {

                    $q->where(
                        'title',
                        'like',
                        "%{$search}%"
                    )
                        ->orWhere(
                            'body',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhereHas(
                            'category',
                            function ($category) use ($search) {

                                $category->where(
                                    'name',
                                    'like',
                                    "%{$search}%"
                                );
                            }
                        );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Category Filter
        |--------------------------------------------------------------------------
        */

        if (
            $request->filled(
                'category'
            )
        ) {

            $query->where(
                'forum_category_id',
                $request->category
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */

        $posts =
            $query
                ->orderByDesc(
                    'last_activity_at'
                )
                ->orderByDesc(
                    'created_at'
                )
                ->paginate(10)
                ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Poll Statistics
        |--------------------------------------------------------------------------
        */

        foreach (
            $posts as $post
        ) {

            if (
                $post->post_type !==
                'poll'
            ) {
                continue;
            }

            $totalVotes =
                $post
                    ->pollVotes
                    ->count();

            $post->total_votes =
                $totalVotes;

            $post->has_voted =
                $post
                    ->pollVotes
                    ->where(
                        'user_id',
                        Auth::id()
                    )
                    ->isNotEmpty();

            foreach (
                $post->pollOptions as $option
            ) {

                $voteCount =
                    $option
                        ->votes
                        ->count();

                $option->vote_count =
                    $voteCount;

                $option->percentage =
                    $totalVotes > 0
                        ? round(
                            (
                                $voteCount /
                                $totalVotes
                            ) * 100
                        )
                        : 0;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Categories
        |--------------------------------------------------------------------------
        */

        $categories =
            ForumCategory::orderBy(
                'name'
            )->get();

        /*
        |--------------------------------------------------------------------------
        | Useful Links
        |--------------------------------------------------------------------------
        |
        | Useful Links are stored separately from forum discussions.
        | They are always displayed above the discussion feed.
        |
        */

        $usefulLinks =
            UsefulLink::query()
                ->orderBy(
                    'title'
                )
                ->get();

        return view(
            'member.forums.index',
            compact(
                'posts',
                'categories',
                'usefulLinks'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store Post
    |--------------------------------------------------------------------------
    */

    public function store(
        StoreForumPostRequest $request,
        ForumContentFilterService $contentFilter
    ) {
        $validated =
            $request->validated();

        $validated['title'] =
            $contentFilter->censor(
                $validated['title']
            );

        $validated['body'] =
            $contentFilter->censor(
                $validated['body']
            );

        if (
            ! empty(
                $validated['options']
            )
        ) {

            $validated['options'] =
                $contentFilter->censorMany(
                    $validated['options']
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Poll Permission
        |--------------------------------------------------------------------------
        */

        if (
            $validated['post_type'] ===
            'poll'
        ) {

            $user =
                Auth::user();

            $canCreatePoll =
                $user->role === 'admin'
                ||
                (
                    $user->role ===
                        'officer'
                    &&
                    in_array(
                        $user->officer_position,
                        [
                            'president',
                            'vice_president_internal',
                            'pro',
                        ],
                        true
                    )
                );

            abort_if(
                ! $canCreatePoll,
                403
            );
        }

        DB::transaction(
            function () use (
                $request,
                $validated
            ) {

                /*
                |--------------------------------------------------------------------------
                | Upload Image
                |--------------------------------------------------------------------------
                */

                $imagePath =
                    null;

                if (
                    $request->hasFile(
                        'image'
                    )
                ) {

                    $imagePath =
                        $request
                            ->file(
                                'image'
                            )
                            ->store(
                                'forum-images',
                                'public-bucket'
                            );
                }

                /*
                |--------------------------------------------------------------------------
                | Create Post
                |--------------------------------------------------------------------------
                */

                $post =
                    ForumPost::create([

                        'user_id' => Auth::id(),

                        'forum_category_id' => $validated[
                                'forum_category_id'
                            ],

                        'post_type' => $validated[
                                'post_type'
                            ],

                        'title' => $validated[
                                'title'
                            ],

                        'body' => $validated[
                                'body'
                            ],

                        'image_path' => $imagePath,

                        'moderation_status' => 'visible',

                        'last_activity_at' => now(),

                    ]);

                /*
                |--------------------------------------------------------------------------
                | Create Poll Options
                |--------------------------------------------------------------------------
                */

                if (
                    $validated[
                        'post_type'
                    ] === 'poll'
                    &&
                    ! empty(
                        $validated[
                            'options'
                        ]
                    )
                ) {

                    foreach (
                        $validated[
                            'options'
                        ] as $option
                    ) {

                        $post
                            ->pollOptions()
                            ->create([

                                'option_text' => $option,

                            ]);
                    }
                }
            }
        );

        return redirect()
            ->route(
                'forums.index'
            )
            ->with(
                'success',
                'Discussion posted successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | View Discussion
    |--------------------------------------------------------------------------
    */

    public function show(
        ForumPost $forumPost
    ) {
        abort_if(
            $forumPost
                ->moderation_status
                !== 'visible',
            404
        );

        $forumPost->load([

            'user.memberProfile',

            'category',

            'comments' => function ($query) {

                $query
                    ->where(
                        'moderation_status',
                        'visible'
                    )
                    ->with([

                        'user.memberProfile',

                        'replies' => function (
                            $replyQuery
                        ) {

                            $replyQuery
                                ->where(
                                    'moderation_status',
                                    'visible'
                                )
                                ->with(
                                    'user.memberProfile'
                                );
                        },

                    ]);
            },

            'pollOptions.votes',

            'pollVotes',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Poll Statistics
        |--------------------------------------------------------------------------
        */

        if (
            $forumPost->post_type ===
            'poll'
        ) {

            $totalVotes =
                $forumPost
                    ->pollVotes
                    ->count();

            $forumPost->total_votes =
                $totalVotes;

            $forumPost->has_voted =
                $forumPost
                    ->pollVotes
                    ->where(
                        'user_id',
                        Auth::id()
                    )
                    ->isNotEmpty();

            foreach (
                $forumPost->pollOptions as $option
            ) {

                $voteCount =
                    $option
                        ->votes
                        ->count();

                $option->vote_count =
                    $voteCount;

                $option->percentage =
                    $totalVotes > 0
                        ? round(
                            (
                                $voteCount /
                                $totalVotes
                            ) * 100
                        )
                        : 0;
            }
        }

        return view(
            'member.forums.show',
            compact(
                'forumPost'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Post
    |--------------------------------------------------------------------------
    */

    public function update(
        UpdateForumPostRequest $request,
        ForumPost $forumPost,
        ForumContentFilterService $contentFilter
    ) {
        abort_if(
            Auth::id() !==
                $forumPost->user_id,
            403
        );

        $validated =
            $request->validated();

        $validated['title'] =
            $contentFilter->censor(
                $validated['title']
            );

        $validated['body'] =
            $contentFilter->censor(
                $validated['body']
            );

        if (
            $request->hasFile(
                'image'
            )
        ) {

            if (
                $forumPost->image_path
            ) {

                Storage::disk(
                    'public-bucket'
                )->delete(
                    $forumPost
                        ->image_path
                );
            }

            $forumPost->image_path =
                $request
                    ->file('image')
                    ->store(
                        'forum-images',
                        'public-bucket'
                    );
        }

        $forumPost->update([

            'forum_category_id' => $validated[
                    'forum_category_id'
                ],

            'title' => $validated[
                    'title'
                ],

            'body' => $validated[
                    'body'
                ],

            'image_path' => $forumPost
                ->image_path,

            'is_edited' => true,

            'edited_at' => now(),

            'last_activity_at' => now(),

        ]);

        return redirect()
            ->route(
                'forums.show',
                $forumPost
            )
            ->with(
                'success',
                'Discussion updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Post
    |--------------------------------------------------------------------------
    */

    public function destroy(
        ForumPost $forumPost
    ) {
        $user =
            Auth::user();

        abort_if(
            Auth::id() !==
                $forumPost->user_id
            &&
            $user->role !==
                'admin',
            403
        );

        $forumPost->delete();

        return redirect()
            ->route(
                'forums.index'
            )
            ->with(
                'success',
                'Discussion deleted successfully.'
            );
    }
}
