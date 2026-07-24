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
        $request->validate([
            'qr_code' => 'nullable|image',
            'contact_number' => 'nullable|string|max:20',
        ]);

        $paymentQr = PaymentQr::first();

        if (! $paymentQr) {
            $paymentQr = new PaymentQr;
        }

        if ($request->hasFile('qr_code')) {

            $disk = config('filesystems.default');

            if ($paymentQr->qr_code) {

                Storage::disk($disk)->delete($paymentQr->qr_code);

            }

            $path = $request->file('qr_code')->store(
                'payment-qr',
                $disk
            );

            $paymentQr->qr_code = $path;
        }

        $paymentQr->contact_number =
            $request->contact_number;

        $paymentQr->save();

        return redirect()
            ->route('admin.fees.index', ['tab' => 'qr'])
            ->with('success', 'Payment QR updated successfully.');
    }
}
