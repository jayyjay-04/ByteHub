<?php

namespace App\Http\Controllers\Auth;
use App\Models\User;
use App\Models\MemberProfile;
use App\Models\EmergencyContact;
use App\Models\MembershipPayment;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentQr;

class RegistrationController extends Controller
{
    // STEP 1

    public function showStep1()
    {
        return view('auth.register.step1');
    }

public function storeStep1(Request $request)
{
    $validated = $request->validate([
        'student_number' => 'required|string|max:255|unique:member_profiles,student_number',

        'first_name' => 'required|string|max:255',

        'middle_name' => 'nullable|string|max:255',

        'last_name' => 'required|string|max:255',

        'facebook_link' => 'required|url',

        'mobile_number' => [
            'required',
            'regex:/^09\d{9}$/'
        ],

        'course' => 'required|string|max:255',

        'year_level' => 'required|string|max:255',

        'section' => 'required|string|max:255',
    ]);

    session([
        'registration.personal' => $validated
    ]);

    return redirect()->route('register.step2');
}

    // STEP 2

    public function showStep2()
{
    if (!session()->has('registration.personal')) {
        return redirect()->route('register.step1');
    }

    return view('auth.register.step2');
}

public function storeStep2(Request $request)
{
    $validated = $request->validate([
        'guardian_name' => 'required|string|max:255',
        'relationship' => 'required|string|max:255',
        'contact_number' => [
            'required',
            'regex:/^09\d{9}$/'
        ],
        'address' => 'required|string|max:500',
    ]);

    session([
        'registration.emergency' => $validated
    ]);

    return redirect()->route('register.step3');
}

    // STEP 3

    public function showStep3()
{
    if (!session()->has('registration.personal')) {
        return redirect()->route('register.step1');
    }

    if (!session()->has('registration.emergency')) {
        return redirect()->route('register.step2');
    }

    return view('auth.register.step3');
}

public function storeStep3(Request $request)
{
    $validated = $request->validate([
        'username' => 'required|string|max:255|unique:users,username',
        'email' => 'required|email|max:255|unique:users,email',
        'password' => 'required|min:8|confirmed',
    ]);

    session([
        'registration.account' => [
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]
    ]);

    return redirect()->route('register.step4');
}

public function showStep4()
{
    if (!session()->has('registration.personal')) {
        return redirect()->route('register.step1');
    }

    if (!session()->has('registration.emergency')) {
        return redirect()->route('register.step2');
    }

    if (!session()->has('registration.account')) {
        return redirect()->route('register.step3');
    }

    $paymentQr = PaymentQr::first();

    return view(
        'auth.register.step4',
        compact('paymentQr')
    );
}

public function completeRegistration(Request $request)
{
    $request->validate([
        'proof_of_payment' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'agreement' => 'accepted',
    ]);

    $proofPath = $request->file('proof_of_payment')
        ->store('payment_proofs', 'public');

    DB::transaction(function () use ($proofPath) {

        $personal = session('registration.personal');
        $emergency = session('registration.emergency');
        $account = session('registration.account');

        $user = User::create([
            'username' => $account['username'],
            'email' => $account['email'],
            'password' => Hash::make($account['password']),
            'role' => 'applicant',
            'status' => 'pending',
        ]);

        MemberProfile::create([
            'user_id' => $user->id,
            'student_number' => $personal['student_number'],
            'first_name' => $personal['first_name'],
            'middle_name' => $personal['middle_name'],
            'last_name' => $personal['last_name'],
            'facebook_link' => $personal['facebook_link'],
            'mobile_number' => $personal['mobile_number'],
            'course' => $personal['course'],
            'year_level' => $personal['year_level'],
            'section' => $personal['section'],
        ]);

        EmergencyContact::create([
            'user_id' => $user->id,
            'guardian_name' => $emergency['guardian_name'],
            'relationship' => $emergency['relationship'],
            'contact_number' => $emergency['contact_number'],
            'address' => $emergency['address'],
        ]);

        MembershipPayment::create([
    'user_id' => $user->id,
    'amount' => 150,
    'proof_of_payment' => $proofPath,
    'payment_status' => 'pending',
]);
    });

    session()->forget('registration');

    return redirect()
        ->route('login')
        ->with('success', 'Registration submitted successfully.');
}
}