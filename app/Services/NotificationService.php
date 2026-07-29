<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class NotificationService
{
    /*
    |--------------------------------------------------------------------------
    | Send Notification
    |--------------------------------------------------------------------------
    */

    public static function send(
        array $users,
        string $title,
        string $message,
        string $type,
        ?string $link = null
    ): void {

        $notification = Notification::create([

            'title' => $title,

            'message' => $message,

            'type' => $type,

            'link' => $link,

            'created_by' => Auth::check() ? Auth::id() : null,

        ]);

        foreach ($users as $userId) {

            NotificationUser::create([

                'notification_id' => $notification->id,

                'user_id' => $userId,

                'is_read' => false,

            ]);

        }

    }

    /*
    |--------------------------------------------------------------------------
    | Notify One User
    |--------------------------------------------------------------------------
    */

    public static function notifyUser(
        int $userId,
        string $title,
        string $message,
        string $type,
        ?string $link = null
    ): void {

        self::send(

            [$userId],

            $title,

            $message,

            $type,

            $link

        );

    }

    /*
    |--------------------------------------------------------------------------
    | Notify All Members
    |--------------------------------------------------------------------------
    */

    public static function notifyMembers(
        string $title,
        string $message,
        string $type,
        ?string $link = null
    ): void {

        $members = User::where(

            'role',

            'member'

        )->pluck('id')->toArray();

        self::send(

            $members,

            $title,

            $message,

            $type,

            $link

        );

    }

    /*
    |--------------------------------------------------------------------------
    | Notify Admins & Officers
    |--------------------------------------------------------------------------
    */

    public static function notifyAdmins(
        string $title,
        string $message,
        string $type,
        ?string $link = null
    ): void {

        $admins = User::whereIn(

            'role',

            [

                'admin',

                'officer',

            ]

        )->pluck('id')->toArray();

        self::send(

            $admins,

            $title,

            $message,

            $type,

            $link

        );

    }
}
