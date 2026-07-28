<?php

namespace App\Http\Controllers;

use App\Models\NotificationUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Notification Dropdown
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $notifications = NotificationUser::with('notification')
            ->where('user_id', Auth::id())
            ->latest()
            ->take(5)
            ->get();

        return response()->json($notifications);
    }

    /*
    |--------------------------------------------------------------------------
    | View All Notifications
    |--------------------------------------------------------------------------
    */

    public function all(Request $request)
    {
        $notifications = NotificationUser::with('notification')
            ->where('user_id', Auth::id())

            ->when(
                $request->type &&
                $request->type !== 'all',
                function ($query) use ($request) {

                    $query->whereHas('notification', function ($notification) use ($request) {

                        $notification->where(
                            'type',
                            $request->type
                        );

                    });

                }
            )

            ->latest()

            ->paginate(10)

            ->withQueryString();

        return view(
            'notifications.index',
            compact('notifications')
        );
    }

    /*
|--------------------------------------------------------------------------
| Mark As Read
|--------------------------------------------------------------------------
*/

    public function read(NotificationUser $notificationUser)
    {
        abort_if(

            $notificationUser->user_id !== Auth::id(),

            403

        );

        $notificationUser->load('notification');

        if (! $notificationUser->is_read) {

            $notificationUser->update([

                'is_read' => true,

                'read_at' => now(),

            ]);

        }

        if (! $notificationUser->notification) {

            return redirect()->route('notifications.index');

        }

        return redirect()->to(

            $notificationUser->notification->link

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Mark All As Read
    |--------------------------------------------------------------------------
    */

    public function readAll()
    {
        NotificationUser::where(

            'user_id',

            Auth::id()

        )
            ->where(

                'is_read',

                false

            )
            ->update([

                'is_read' => true,

                'read_at' => now(),

            ]);

        return redirect()->back();
    }
}
