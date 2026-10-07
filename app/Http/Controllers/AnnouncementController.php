<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Services\AuditTrailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Announcements Page
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = Announcement::query()
            ->with([
                'creator.memberProfile',
                'creator.adminProfile',
            ])
            ->orderByDesc('pinned')
            ->latest();

        /*
        |--------------------------------------------------------------------------
        | Category Filter
        |--------------------------------------------------------------------------
        */

        if (
            $request->filled('category')
            && in_array(
                $request->category,
                [
                    'important',
                    'event',
                    'meeting',
                    'fees',
                ],
                true
            )
        ) {
            $query->where(
                'category',
                $request->category
            );
        }

        $announcements = $query
            ->paginate(10)
            ->withQueryString();

        return view(
            'announcements.index',
            compact('announcements')
        );
    }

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

                $announcement->can_edit =
                    $this->canManageAnnouncements();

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

    public function details(
        Announcement $announcement
    ) {
        $announcement->load(
            'creator.memberProfile'
        );

        /*
        |--------------------------------------------------------------------------
        | Count Views
        |--------------------------------------------------------------------------
        |
        | Management users do not increase the public view count.
        |
        */

        if (
            ! $this->canManageAnnouncements()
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
                        $announcement
                            ->creator
                            ?->memberProfile
                    )->first_name,

                    'last_name' => optional(
                        $announcement
                            ->creator
                            ?->memberProfile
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

    public function store(
        Request $request
    ) {
        $this->authorizeAnnouncementManagement();

        $validated =
            $request->validate([

                'title' => 'required|string|max:255',

                'body' => 'required|string',

                'category' => 'required|in:important,event,meeting,fees',

                'cover_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

                'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:5120',

                'pinned' => 'nullable|boolean',
            ]);

        $validated['pinned'] =
            $request->boolean(
                'pinned'
            );

        /*
        |--------------------------------------------------------------------------
        | Store Cover Photo
        |--------------------------------------------------------------------------
        */

        if (
            $request->hasFile(
                'cover_photo'
            )
        ) {

            $validated['cover_photo'] =
                $request
                    ->file(
                        'cover_photo'
                    )
                    ->store(
                        'announcements/photos',
                        'public-bucket'
                    );
        }

        /*
        |--------------------------------------------------------------------------
        | Store Attachment
        |--------------------------------------------------------------------------
        */

        if (
            $request->hasFile(
                'attachment'
            )
        ) {

            $validated['attachment'] =
                $request
                    ->file(
                        'attachment'
                    )
                    ->store(
                        'announcements/files',
                        'public-bucket'
                    );
        }

        $validated['created_by'] =
            Auth::id();

        /*
        |--------------------------------------------------------------------------
        | Create Announcement
        |--------------------------------------------------------------------------
        */

        $announcement =
            Announcement::create(
                $validated
            );

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Published announcement: '.
            $announcement->title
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
        $this->authorizeAnnouncementManagement();

        $validated =
            $request->validate([

                'title' => 'required|string|max:255',

                'body' => 'required|string',

                'category' => 'required|in:important,event,meeting,fees',

                'cover_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

                'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:5120',

                'pinned' => 'nullable|boolean',
            ]);

        $validated['pinned'] =
            $request->boolean(
                'pinned'
            );

        /*
        |--------------------------------------------------------------------------
        | Replace Cover Photo
        |--------------------------------------------------------------------------
        */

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
                    $announcement
                        ->cover_photo
                );
            }

            $validated['cover_photo'] =
                $request
                    ->file(
                        'cover_photo'
                    )
                    ->store(
                        'announcements/photos',
                        'public-bucket'
                    );
        }

        /*
        |--------------------------------------------------------------------------
        | Replace Attachment
        |--------------------------------------------------------------------------
        */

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
                    $announcement
                        ->attachment
                );
            }

            $validated['attachment'] =
                $request
                    ->file(
                        'attachment'
                    )
                    ->store(
                        'announcements/files',
                        'public-bucket'
                    );
        }

        /*
        |--------------------------------------------------------------------------
        | Update Announcement
        |--------------------------------------------------------------------------
        */

        $announcement->update(
            $validated
        );

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Updated announcement: '.
            $announcement->title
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

    public function togglePin(
        Announcement $announcement
    ) {
        $this->authorizeAnnouncementManagement();

        /*
        |--------------------------------------------------------------------------
        | Toggle Pin Status
        |--------------------------------------------------------------------------
        */

        $announcement->update([

            'pinned' => ! $announcement->pinned,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        if (
            $announcement->pinned
        ) {

            AuditTrailService::log(
                'Pinned announcement: '.
                $announcement->title
            );

        } else {

            AuditTrailService::log(
                'Unpinned announcement: '.
                $announcement->title
            );
        }

        return back()->with(
            'success',
            $announcement->pinned
                ? 'Announcement pinned successfully.'
                : 'Announcement unpinned successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Announcement
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Announcement $announcement
    ) {
        $this->authorizeAnnouncementManagement();

        /*
        |--------------------------------------------------------------------------
        | Save Title Before Deletion
        |--------------------------------------------------------------------------
        */

        $announcementTitle =
            $announcement->title;

        /*
        |--------------------------------------------------------------------------
        | Delete Cover Photo
        |--------------------------------------------------------------------------
        */

        if (
            $announcement->cover_photo
        ) {

            Storage::disk(
                'public-bucket'
            )->delete(
                $announcement
                    ->cover_photo
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Attachment
        |--------------------------------------------------------------------------
        */

        if (
            $announcement->attachment
        ) {

            Storage::disk(
                'public-bucket'
            )->delete(
                $announcement
                    ->attachment
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Announcement
        |--------------------------------------------------------------------------
        */

        $announcement->delete();

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Deleted announcement: '.
            $announcementTitle
        );

        return back()->with(
            'success',
            'Announcement deleted successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Announcement Management
    |--------------------------------------------------------------------------
    |
    | Admin, President, VP Internal, Secretary and PRO
    | can create, edit and pin announcements.
    |
    */

    private function authorizeAnnouncementManagement(): void
    {
        if (
            ! $this->canManageAnnouncements()
        ) {

            abort(403);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Check Announcement Management Permission
    |--------------------------------------------------------------------------
    */

    private function canManageAnnouncements(): bool
    {
        $user =
            Auth::user();

        if (! $user) {

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | Admin
        |--------------------------------------------------------------------------
        */

        if (
            $user->role === 'admin'
        ) {

            return true;
        }

        /*
        |--------------------------------------------------------------------------
        | Officer Positions
        |--------------------------------------------------------------------------
        */

        return
            $user->role === 'officer'
            &&
            in_array(
                $user->officer_position,
                [
                    'president',
                    'vice_president_internal',
                    'secretary',
                    'pro',
                ],
                true
            );
    }
}
