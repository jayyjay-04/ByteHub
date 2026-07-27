<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Step 1 - Send OTP
    |--------------------------------------------------------------------------
    */

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $otp = random_int(100000, 999999);

        session([
            'forgot_password.email' => $request->email,
            'forgot_password.otp' => $otp,
            'forgot_password.expires_at' => now()->addMinutes(5),
        ]);

        Mail::to($request->email)->send(
            new OtpMail($otp)
        );

        return response()->json([
            'success' => true,
            'message' => 'OTP has been sent to your email.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Step 2 - Verify OTP
    |--------------------------------------------------------------------------
    */

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        if (
            ! session()->has('forgot_password.otp') ||
            now()->greaterThan(session('forgot_password.expires_at'))
        ) {

            return response()->json([
                'success' => false,
                'message' => 'OTP has expired.',
            ]);

        }

        if ($request->otp != session('forgot_password.otp')) {

            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP.',
            ]);

        }

        session([
            'forgot_password.verified' => true,
        ]);

        return response()->json([
            'success' => true,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Step 3 - Reset Password
    |--------------------------------------------------------------------------
    */

    public function resetPassword(Request $request)
    {
        $request->validate([

            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&^#()_\-+=])[A-Za-z\d@$!%*?&^#()_\-+=]{8,}$/',
            ],

        ]);

        if (! session('forgot_password.verified')) {

            return response()->json([
                'success' => false,
                'message' => 'OTP verification required.',
            ]);

        }

        $user = User::where(
            'email',
            session('forgot_password.email')
        )->first();

        $user->password = Hash::make(
            $request->password
        );

        $user->save();

        session()->forget('forgot_password');

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully.',
        ]);
    }
}
