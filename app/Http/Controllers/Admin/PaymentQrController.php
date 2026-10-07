<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentQr;
use App\Services\AuditTrailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentQrController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Update Payment QR / Contact Information
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        $this->authorizePaymentQrManagement();

        $request->validate([
            'qr_code' => [
                'nullable',
                'image',
                'max:5120',
            ],

            'gcash_number' => [
                'nullable',
                'string',
                'regex:/^09\d{9}$/',
            ],

            'contact_number' => [
                'nullable',
                'string',
                'regex:/^09\d{9}$/',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'facebook_link' => [
                'nullable',
                'url',
                'regex:/^https:\/\/(www\.)?facebook\.com\/.+$/i',
                'max:255',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Get Existing Payment QR Record
        |--------------------------------------------------------------------------
        */

        $paymentQr = PaymentQr::first();

        /*
        |--------------------------------------------------------------------------
        | Create Record If None Exists
        |--------------------------------------------------------------------------
        */

        if (! $paymentQr) {

            $paymentQr =
                new PaymentQr;
        }

        /*
        |--------------------------------------------------------------------------
        | Upload / Replace QR Code
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('qr_code')) {

            $disk =
                config('filesystems.default');

            /*
            |--------------------------------------------------------------------------
            | Delete Old QR Code
            |--------------------------------------------------------------------------
            */

            if ($paymentQr->qr_code) {

                Storage::disk(
                    $disk
                )->delete(
                    $paymentQr->qr_code
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Store New QR Code
            |--------------------------------------------------------------------------
            */

            $path = $request
                ->file('qr_code')
                ->store(
                    'payment-qr',
                    $disk
                );

            $paymentQr->qr_code =
                $path;
        }

        /*
        |--------------------------------------------------------------------------
        | Update Payment Information
        |--------------------------------------------------------------------------
        */

        $paymentQr->gcash_number =
            $request->gcash_number;

        $paymentQr->contact_number =
            $request->contact_number;

        $paymentQr->email =
            $request->email;

        $paymentQr->facebook_link =
            $request->facebook_link;

        /*
        |--------------------------------------------------------------------------
        | Save
        |--------------------------------------------------------------------------
        */

        $paymentQr->save();

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Updated payment QR information'
        );

        return redirect()
            ->route(
                'admin.fees.index',
                [
                    'tab' => 'qr',
                ]
            )
            ->with(
                'success',
                'Payment QR updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Payment QR Management
    |--------------------------------------------------------------------------
    |
    | Admin and Treasurer can manage payment QR information.
    |
    */

    private function authorizePaymentQrManagement(): void
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Admin
        |--------------------------------------------------------------------------
        */

        if (
            $user->role === 'admin'
        ) {

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Treasurer
        |--------------------------------------------------------------------------
        */

        if (
            $user->role === 'officer' &&
            $user->officer_position === 'treasurer'
        ) {

            return;
        }

        abort(403);
    }
}
