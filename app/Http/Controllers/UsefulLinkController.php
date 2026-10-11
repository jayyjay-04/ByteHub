<?php

namespace App\Http\Controllers;

use App\Models\UsefulLink;
use App\Services\AuditTrailService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsefulLinkController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Store Useful Link
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request
    ): RedirectResponse {

        $this->authorizeManagement();

        $validated =
            $this->validateLink(
                $request
            );

        $link = UsefulLink::create([

            'title' => $validated['title'],

            'description' => $validated['description']
                ?? null,

            'url' => $validated['url'],

            'created_by' => Auth::id(),

        ]);

        AuditTrailService::log(
            'Created useful link: '.
            $link->title
        );

        return redirect()
            ->route('forums.index')
            ->with(
                'success',
                'Useful link added successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Useful Link
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        UsefulLink $usefulLink
    ): RedirectResponse {

        $this->authorizeManagement();

        $validated =
            $this->validateLink(
                $request
            );

        $oldTitle =
            $usefulLink->title;

        $usefulLink->update([

            'title' => $validated['title'],

            'description' => $validated['description']
                ?? null,

            'url' => $validated['url'],

        ]);

        AuditTrailService::log(
            'Updated useful link: '.
            $oldTitle.
            ' → '.
            $usefulLink->title
        );

        return redirect()
            ->route('forums.index')
            ->with(
                'success',
                'Useful link updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Useful Link
    |--------------------------------------------------------------------------
    */

    public function destroy(
        UsefulLink $usefulLink
    ): RedirectResponse {

        $this->authorizeManagement();

        $title =
            $usefulLink->title;

        $usefulLink->delete();

        AuditTrailService::log(
            'Deleted useful link: '.
            $title
        );

        return redirect()
            ->route('forums.index')
            ->with(
                'success',
                'Useful link deleted successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Validate Link
    |--------------------------------------------------------------------------
    */

    private function validateLink(
        Request $request
    ): array {

        $validated =
            $request->validate([

                'title' => [
                    'required',
                    'string',
                    'max:100',
                ],

                'description' => [
                    'nullable',
                    'string',
                    'max:500',
                ],

                'url' => [
                    'required',
                    'url',
                    'max:2048',
                ],

            ]);

        /*
        |--------------------------------------------------------------------------
        | Only Allow HTTP / HTTPS
        |--------------------------------------------------------------------------
        */

        $scheme =
            strtolower(
                (string) parse_url(
                    $validated['url'],
                    PHP_URL_SCHEME
                )
            );

        if (
            ! in_array(
                $scheme,
                [
                    'http',
                    'https',
                ],
                true
            )
        ) {

            abort(
                422,
                'Only HTTP and HTTPS links are allowed.'
            );
        }

        return $validated;
    }

    /*
    |--------------------------------------------------------------------------
    | Management Permission
    |--------------------------------------------------------------------------
    |
    | All officers and admins may manage Useful Links.
    | Regular members can only view them.
    |
    */

    private function authorizeManagement(): void
    {
        $user =
            Auth::user();

        abort_unless(
            $user &&
            in_array(
                $user->role,
                [
                    'admin',
                    'officer',
                ],
                true
            ),
            403
        );
    }
}
