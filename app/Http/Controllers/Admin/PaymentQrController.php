<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentQr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentQrController extends Controller
{
    public function update(Request $request)
    {
        $this->authorizePaymentQrManagement();

        $request->validate([
            'qr_code' => 'nullable|image|max:5120',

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

        $paymentQr = PaymentQr::first();

        if (! $paymentQr) {
            $paymentQr = new PaymentQr;
        }

        if ($request->hasFile('qr_code')) {
            $disk = config('filesystems.default');

            if ($paymentQr->qr_code) {
                Storage::disk($disk)->delete(
                    $paymentQr->qr_code
                );
            }

            $path = $request->file('qr_code')->store(
                'payment-qr',
                $disk
            );

            $paymentQr->qr_code = $path;
        }

        $paymentQr->gcash_number = $request->gcash_number;
        $paymentQr->contact_number = $request->contact_number;
        $paymentQr->email = $request->email;
        $paymentQr->facebook_link = $request->facebook_link;

        $paymentQr->save();

        return redirect()
            ->route(
                'admin.fees.index',
                ['tab' => 'qr']
            )
            ->with(
                'success',
                'Payment QR updated successfully.'
            );
    }

    private function authorizePaymentQrManagement(): void
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return;
        }

        if (
            $user->role === 'officer' &&
            $user->officer_position === 'treasurer'
        ) {
            return;
        }

        abort(403);
    }
}
