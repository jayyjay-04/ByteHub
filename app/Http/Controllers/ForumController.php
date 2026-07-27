<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreForumPostRequest;
use App\Http\Requests\UpdateForumPostRequest;
use App\Models\ForumCategory;
use App\Models\ForumPost;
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

    public function index(Request $request)
    {
        $query = ForumPost::query()
            ->with([
                'user.memberProfile',
                'category',
                'pollOptions.votes',
                'pollVotes',
            ])
            ->withCount('comments');

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('title', 'like', "%{$search}%")

                    ->orWhere('body', 'like', "%{$search}%")

                    ->orWhereHas('category', function ($category) use ($search) {

                        $category->where(
                            'name',
                            'like',
                            "%{$search}%"
                        );

                    })

                    ->orWhereHas('user.memberProfile', function ($member) use ($search) {

                        $member->whereRaw(
                            "CONCAT(first_name,' ',last_name) LIKE ?",
                            ["%{$search}%"]
                        );

                    });

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Category Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('category')) {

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

        $posts = $query

            ->orderByDesc('is_pinned')

            ->latest()

            ->paginate(10)

            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Poll Statistics
        |--------------------------------------------------------------------------
        */

        foreach ($posts as $post) {

            if ($post->post_type !== 'poll') {
                continue;
            }

            $totalVotes = $post->pollVotes->count();

            $post->total_votes = $totalVotes;

            $post->has_voted = $post->pollVotes
                ->where('user_id', Auth::id())
                ->isNotEmpty();

            foreach ($post->pollOptions as $option) {

                $voteCount = $option->votes->count();

                $option->vote_count = $voteCount;

                $option->percentage = $totalVotes > 0
                    ? round(($voteCount / $totalVotes) * 100)
                    : 0;
            }
        }

        $categories = ForumCategory::orderBy('name')->get();

        return view(

            'member.forums.index',

            compact(

                'posts',

                'categories'

            )

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store Post
    |--------------------------------------------------------------------------
    */

    public function store(StoreForumPostRequest $request)
    {
        $validated = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | Poll Permission
        |--------------------------------------------------------------------------
        */

        if (

            $validated['post_type'] === 'poll' &&

            ! in_array(

                Auth::user()->role,

                ['admin', 'officer']

            )

        ) {

            abort(403);

        }

        DB::transaction(function () use ($request, $validated) {

            /*
            |--------------------------------------------------------------------------
            | Upload Image
            |--------------------------------------------------------------------------
            */

            $imagePath = null;

            if ($request->hasFile('image')) {

                $imagePath = $request
                    ->file('image')
                    ->store(
                        'forum-images',
                        'public'
                    );

            }

            /*
            |--------------------------------------------------------------------------
            | Create Post
            |--------------------------------------------------------------------------
            */

            $post = ForumPost::create([

                'user_id' => Auth::id(),

                'forum_category_id' => $validated['forum_category_id'],

                'post_type' => $validated['post_type'],

                'title' => $validated['title'],

                'body' => $validated['body'],

                'image_path' => $imagePath,

            ]);

            /*
            |--------------------------------------------------------------------------
            | Create Poll Options
            |--------------------------------------------------------------------------
            */

            if (
                $validated['post_type'] === 'poll' &&
                ! empty($validated['options'])
            ) {

                foreach ($validated['options'] as $option) {

                    $post->pollOptions()->create([

                        'option_text' => $option,

                    ]);

                }

            }

        });

        return redirect()

            ->route('forums.index')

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

    public function show(ForumPost $forumPost)
    {
        $forumPost->load([

            'user.memberProfile',

            'category',

            'comments.user.memberProfile',

            'comments.replies.user.memberProfile',

            'pollOptions.votes',

            'pollVotes',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Poll Statistics
        |--------------------------------------------------------------------------
        */

        if ($forumPost->post_type === 'poll') {

            $totalVotes = $forumPost->pollVotes->count();

            $forumPost->total_votes = $totalVotes;

            $forumPost->has_voted = $forumPost->pollVotes

                ->where('user_id', Auth::id())

                ->isNotEmpty();

            foreach ($forumPost->pollOptions as $option) {

                $voteCount = $option->votes->count();

                $option->vote_count = $voteCount;

                $option->percentage = $totalVotes > 0

                    ? round(($voteCount / $totalVotes) * 100)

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

    public function update(UpdateForumPostRequest $request, ForumPost $forumPost)
    {

        abort_if(

            Auth::id() !== $forumPost->user_id,

            403

        );

        $validated = $request->validated();

        if ($request->hasFile('image')) {

            if ($forumPost->image_path) {

                Storage::disk('public')

                    ->delete(

                        $forumPost->image_path

                    );

            }

            $forumPost->image_path =

                $request

                    ->file('image')

                    ->store(

                        'forum-images',

                        'public'

                    );

        }

        $forumPost->update([

            'forum_category_id' => $validated['forum_category_id'],

            'title' => $validated['title'],

            'body' => $validated['body'],

            'image_path' => $forumPost->image_path,

            'is_edited' => true,

            'edited_at' => now(),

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

    public function destroy(ForumPost $forumPost)
    {
        abort_if(

            Auth::id() !== $forumPost->user_id &&

            ! in_array(

                Auth::user()->role,

                ['admin', 'officer']

            ),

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
