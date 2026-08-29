<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Latest Announcements Dropdown
    |--------------------------------------------------------------------------
    */

    public function dropdown()
    {
        $announcements = Announcement::query()

            ->orderByDesc('pinned')

            ->latest()

            ->take(5)

            ->get()

            ->map(function ($announcement) {

                $announcement->can_edit = in_array(

                    Auth::user()->role,

                    ['admin', 'officer']

                );

                return $announcement;

            });

        return response()->json(

            $announcements

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Show Announcement Details
    |--------------------------------------------------------------------------
    */

    public function details(Announcement $announcement)
    {
        $announcement->load(

            'creator.memberProfile'

        );

        if (

            ! in_array(

                Auth::user()->role,

                ['admin', 'officer']

            )

        ) {

            $announcement->increment(

                'views'

            );

            $announcement->refresh();

        }

        return response()->json([

            'id' => $announcement->id,

            'title' => $announcement->title,

            'body' => $announcement->body,

            'category' => $announcement->category,

            'cover_photo' => $announcement->cover_photo,

            'attachment' => $announcement->attachment,

            'views' => $announcement->views,

            'pinned' => $announcement->pinned,

            'created_at' => $announcement->created_at,

            'creator' => [

                'member_profile' => [

                    'first_name' => optional(

                        $announcement->creator?->memberProfile

                    )->first_name,

                    'last_name' => optional(

                        $announcement->creator?->memberProfile

                    )->last_name,

                ],

            ],

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Store Announcement
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        abort_unless(

            in_array(

                Auth::user()->role,

                ['admin', 'officer']

            ),

            403

        );

        $validated = $request->validate([

            'title' => 'required|string|max:255',

            'body' => 'required|string',

            'category' => 'required|in:important,event,meeting,fees',

            'cover_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:5120',

            'pinned' => 'nullable|boolean',

        ]);

        $validated['pinned'] = $request->boolean(

            'pinned'

        );

        if (

            $request->hasFile(

                'cover_photo'

            )

        ) {

            $validated['cover_photo'] = $request

                ->file('cover_photo')

                ->store(

                    'announcements/photos',

                    'public-bucket'

                );

        }

        if (

            $request->hasFile(

                'attachment'

            )

        ) {

            $validated['attachment'] = $request

                ->file('attachment')

                ->store(

                    'announcements/files',

                    'public-bucket'

                );

        }

        $validated['created_by'] = Auth::id();

        Announcement::create(

            $validated

        );

        return back()->with(

            'success',

            'Announcement published successfully.'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Announcement
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Announcement $announcement
    ) {

        abort_unless(

            in_array(

                Auth::user()->role,

                ['admin', 'officer']

            ),

            403

        );

        $validated = $request->validate([

            'title' => 'required|string|max:255',

            'body' => 'required|string',

            'category' => 'required|in:important,event,meeting,fees',

            'cover_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:5120',

            'pinned' => 'nullable|boolean',

        ]);

        $validated['pinned'] = $request->boolean(

            'pinned'

        );

        if (

            $request->hasFile(

                'cover_photo'

            )

        ) {

            if (

                $announcement->cover_photo

            ) {

                Storage::disk(

                    'public-bucket'

                )->delete(

                    $announcement->cover_photo

                );

            }

            $validated['cover_photo'] = $request

                ->file('cover_photo')

                ->store(

                    'announcements/photos',

                    'public-bucket'

                );

        }

        if (

            $request->hasFile(

                'attachment'

            )

        ) {

            if (

                $announcement->attachment

            ) {

                Storage::disk(

                    'public-bucket'

                )->delete(

                    $announcement->attachment

                );

            }

            $validated['attachment'] = $request

                ->file('attachment')

                ->store(

                    'announcements/files',

                    'public-bucket'

                );

        }

        $announcement->update(

            $validated

        );

        return back()->with(

            'success',

            'Announcement updated successfully.'

        );
    }

    /*
|--------------------------------------------------------------------------
| Toggle Pin
|--------------------------------------------------------------------------
*/

    public function togglePin(Announcement $announcement)
    {
        abort_unless(
            in_array(
                Auth::user()->role,
                ['admin', 'officer']
            ),
            403
        );

        $announcement->update([
            'pinned' => ! $announcement->pinned,
        ]);

        return back()->with(
            'success',
            $announcement->pinned
                ? 'Announcement pinned successfully.'
                : 'Announcement unpinned successfully.'
        );
    }
}
