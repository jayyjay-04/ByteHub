<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\Models\EmailOtp;
use App\Models\EmergencyContact;
use App\Models\Fee;
use App\Models\MemberProfile;
use App\Models\MembershipPayment;
use App\Models\PaymentQr;
use App\Models\StudentRecord;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class RegistrationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Step 1 - Personal Information
    |--------------------------------------------------------------------------
    */

    public function showStep1()
    {
        return view('auth.register.step1');
    }

    /*
    |--------------------------------------------------------------------------
    | Lookup Student From Official BSIT List
    |--------------------------------------------------------------------------
    |
    | Used by registration Step 1.
    |
    | These values only autofill the fields.
    | The applicant may still edit them afterward.
    |
    */

    public function lookupStudent(Request $request)
    {
        $validated = $request->validate([
            'student_number' => [
                'required',
                'digits:10',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Check Existing Member
        |--------------------------------------------------------------------------
        */

        $alreadyRegistered = MemberProfile::where(
            'student_number',
            $validated['student_number']
        )->exists();

        if ($alreadyRegistered) {

            return response()->json([
                'found' => false,
                'already_registered' => true,
                'message' => 'This student number is already registered in ByteHub.',
            ], 409);

        }

        /*
        |--------------------------------------------------------------------------
        | Find Student From Official CSV List
        |--------------------------------------------------------------------------
        */

        $student = StudentRecord::where(
            'student_number',
            $validated['student_number']
        )->first();

        if (! $student) {

            return response()->json([
                'found' => false,
                'message' => 'Student number was not found in the official BSIT student list.',
            ], 404);

        }

        /*
        |--------------------------------------------------------------------------
        | Return Step 1 Student Information
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'found' => true,

            'student' => [

                'student_number' => $student->student_number,

                'first_name' => $student->first_name,

                'middle_name' => $student->middle_name,

                'last_name' => $student->last_name,

                /*
                 * Student phone number from CSV.
                 */
                'mobile_number' => $student->mobile_number,

                'year_level' => $student->year_level,

                'section' => $student->section,

            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Store Step 1
    |--------------------------------------------------------------------------
    */

    public function storeStep1(Request $request)
    {
        $validated = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | Student Number
            |--------------------------------------------------------------------------
            */

            'student_number' => [
                'required',
                'digits:10',

                /*
                 * Must exist in the official BSIT CSV list.
                 */
                'exists:student_records,student_number',

                /*
                 * Cannot already have a ByteHub account.
                 */
                'unique:member_profiles,student_number',
            ],

            /*
            |--------------------------------------------------------------------------
            | First Name
            |--------------------------------------------------------------------------
            */

            'first_name' => [
                'required',
                'max:255',
                "regex:/^[A-Za-z\s'-]+$/",
            ],

            /*
            |--------------------------------------------------------------------------
            | Middle Name
            |--------------------------------------------------------------------------
            */

            'middle_name' => [
                'nullable',
                'max:255',
                "regex:/^[A-Za-z\s'-]+$/",
            ],

            /*
            |--------------------------------------------------------------------------
            | Last Name
            |--------------------------------------------------------------------------
            */

            'last_name' => [
                'required',
                'max:255',
                "regex:/^[A-Za-z\s'-]+$/",
            ],

            /*
            |--------------------------------------------------------------------------
            | Facebook Link - Optional
            |--------------------------------------------------------------------------
            */

            'facebook_link' => [
                'nullable',
                'url',
                'starts_with:https://',
            ],

            /*
            |--------------------------------------------------------------------------
            | Student Mobile Number
            |--------------------------------------------------------------------------
            */

            'mobile_number' => [
                'required',
                'regex:/^09\d{9}$/',
            ],

            /*
            |--------------------------------------------------------------------------
            | Course
            |--------------------------------------------------------------------------
            */

            'course' => [
                'required',
                'in:BSIT',
            ],

            /*
            |--------------------------------------------------------------------------
            | Year Level
            |--------------------------------------------------------------------------
            */

            'year_level' => [
                'required',
                'in:1st Year,2nd Year,3rd Year,4th Year',
            ],

            /*
            |--------------------------------------------------------------------------
            | Section
            |--------------------------------------------------------------------------
            */

            'section' => [
                'required',
                'string',
                'size:1',
                'regex:/^[A-Za-z]$/',
            ],

        ], [

            /*
            |--------------------------------------------------------------------------
            | Custom Messages
            |--------------------------------------------------------------------------
            */

            'student_number.exists' => 'Your student number was not found in the official BSIT student list.',

            'student_number.unique' => 'This student number is already registered in ByteHub.',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Normalize Section
        |--------------------------------------------------------------------------
        */

        $validated['section'] =
            strtoupper(
                $validated['section']
            );

        /*
        |--------------------------------------------------------------------------
        | Save Step 1 Session
        |--------------------------------------------------------------------------
        */

        session([
            'registration.personal' => $validated,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Continue To Step 2
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('register.step2');
    }

    /*
    |--------------------------------------------------------------------------
    | Step 2 - Emergency Contact
    |--------------------------------------------------------------------------
    */

    public function showStep2()
    {
        /*
        |--------------------------------------------------------------------------
        | Make Sure Step 1 Is Complete
        |--------------------------------------------------------------------------
        */

        if (! $this->hasPersonalStep()) {

            return redirect()
                ->route('register.step1');

        }

        /*
        |--------------------------------------------------------------------------
        | Get Student Number Saved From Step 1
        |--------------------------------------------------------------------------
        */

        $studentNumber =
            session(
                'registration.personal.student_number'
            );

        /*
        |--------------------------------------------------------------------------
        | Load Same Student From Official CSV Records
        |--------------------------------------------------------------------------
        |
        | The Step 2 Blade uses this to autofill:
        |
        | - Guardian name
        | - Relationship
        | - Guardian contact number
        | - Province
        | - City / Municipality
        | - Barangay
        | - Street address
        |
        */

        $studentRecord =
            StudentRecord::where(
                'student_number',
                $studentNumber
            )->first();

        /*
        |--------------------------------------------------------------------------
        | Show Step 2
        |--------------------------------------------------------------------------
        */

        return view(
            'auth.register.step2',
            compact('studentRecord')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store Step 2
    |--------------------------------------------------------------------------
    */

    public function storeStep2(Request $request)
    {
        $validated = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | Parent / Guardian Name
            |--------------------------------------------------------------------------
            */

            'guardian_name' => [
                'required',
                'max:255',
                "regex:/^[A-Za-z\s'-]+$/",
            ],

            /*
            |--------------------------------------------------------------------------
            | Relationship
            |--------------------------------------------------------------------------
            */

            'relationship' => [
                'required',
                'max:255',
                'regex:/^[A-Za-z\s]+$/',
            ],

            /*
            |--------------------------------------------------------------------------
            | Parent / Guardian Contact Number
            |--------------------------------------------------------------------------
            */

            'contact_number' => [
                'required',
                'regex:/^09\d{9}$/',
            ],

            /*
            |--------------------------------------------------------------------------
            | Province
            |--------------------------------------------------------------------------
            */

            'province' => [
                'required',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | City / Municipality
            |--------------------------------------------------------------------------
            */

            'city' => [
                'required',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Barangay
            |--------------------------------------------------------------------------
            */

            'barangay' => [
                'required',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Street Address
            |--------------------------------------------------------------------------
            */

            'street_address' => [
                'required',
                'max:255',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | Save Step 2 Session
        |--------------------------------------------------------------------------
        */

        session([
            'registration.emergency' => $validated,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Continue To Step 3
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('register.step3');
    }

    /*
    |--------------------------------------------------------------------------
    | Step 3 - Account Information
    |--------------------------------------------------------------------------
    */

    public function showStep3()
    {
        /*
        |--------------------------------------------------------------------------
        | Require Step 1
        |--------------------------------------------------------------------------
        */

        if (! $this->hasPersonalStep()) {

            return redirect()
                ->route('register.step1');

        }

        /*
        |--------------------------------------------------------------------------
        | Require Step 2
        |--------------------------------------------------------------------------
        */

        if (
            ! session()->has(
                'registration.emergency'
            )
        ) {

            return redirect()
                ->route('register.step2');

        }

        return view(
            'auth.register.step3'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store Step 3
    |--------------------------------------------------------------------------
    */

    public function storeStep3(Request $request)
    {
        $validated = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | Username
            |--------------------------------------------------------------------------
            */

            'username' => [
                'required',
                'min:4',
                'max:30',
                'regex:/^[A-Za-z0-9._]+$/',
                'unique:users,username',
            ],

            /*
            |--------------------------------------------------------------------------
            | Email
            |--------------------------------------------------------------------------
            */

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            /*
            |--------------------------------------------------------------------------
            | Password
            |--------------------------------------------------------------------------
            */

            'password' => [
                'required',
                'confirmed',
                'min:8',

                /*
                 * At least:
                 * 1 lowercase
                 * 1 uppercase
                 * 1 number
                 * 1 special character
                 */
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&^#()_\-+=])[A-Za-z\d@$!%*?&^#()_\-+=]{8,}$/',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | Require Verified Email
        |--------------------------------------------------------------------------
        */

        if (
            ! session(
                'registration.email_verified'
            ) ||
            session(
                'registration.verified_email'
            ) !== $validated['email']
        ) {

            return back()
                ->withErrors([
                    'otp' => 'Please verify your email before continuing.',
                ])
                ->withInput();

        }

        /*
        |--------------------------------------------------------------------------
        | Save Step 3 Session
        |--------------------------------------------------------------------------
        */

        session([
            'registration.account' => [

                'username' => $validated['username'],

                'email' => $validated['email'],

                'password' => $validated['password'],

            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Continue To Step 4
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('register.step4');
    }

    /*
    |--------------------------------------------------------------------------
    | Step 4 - Payment Submission
    |--------------------------------------------------------------------------
    */

    public function showStep4()
    {
        /*
        |--------------------------------------------------------------------------
        | Check For Rejected Applicant
        |--------------------------------------------------------------------------
        */

        $rejectedPayment = null;

        if (auth()->check()) {

            $rejectedPayment =
                MembershipPayment::where(
                    'user_id',
                    auth()->id()
                )
                    ->where(
                        'fee_type',
                        'membership'
                    )
                    ->where(
                        'payment_status',
                        'rejected'
                    )
                    ->latest()
                    ->first();

        }

        /*
        |--------------------------------------------------------------------------
        | Normal Registration
        |--------------------------------------------------------------------------
        */

        if (! $rejectedPayment) {

            /*
             * Require Step 1.
             */

            if (! $this->hasPersonalStep()) {

                return redirect()
                    ->route('register.step1');

            }

            /*
             * Require Step 2.
             */

            if (
                ! session()->has(
                    'registration.emergency'
                )
            ) {

                return redirect()
                    ->route('register.step2');

            }

            /*
             * Require Step 3.
             */

            if (
                ! session()->has(
                    'registration.account'
                )
            ) {

                return redirect()
                    ->route('register.step3');

            }

        }

        /*
        |--------------------------------------------------------------------------
        | Payment Information
        |--------------------------------------------------------------------------
        */

        $paymentQr =
            PaymentQr::first();

        $membershipFees =
            Fee::where(
                'fee_type',
                'membership'
            )
                ->where(
                    'status',
                    'open'
                )
                ->orderBy(
                    'amount'
                )
                ->get();

        return view(
            'auth.register.step4',
            compact(
                'paymentQr',
                'membershipFees',
                'rejectedPayment'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Complete Registration
    |--------------------------------------------------------------------------
    */

    public function completeRegistration(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Rejected Applicant Resubmission
        |--------------------------------------------------------------------------
        */

        if (auth()->check()) {

            $rejectedPayment =
                MembershipPayment::where(
                    'user_id',
                    auth()->id()
                )
                    ->where(
                        'fee_type',
                        'membership'
                    )
                    ->where(
                        'payment_status',
                        'rejected'
                    )
                    ->latest()
                    ->first();

            if ($rejectedPayment) {

                /*
                |--------------------------------------------------------------------------
                | Validate Resubmission
                |--------------------------------------------------------------------------
                */

                $validated =
                    $request->validate([

                        'fee_id' => [
                            'required',
                            'exists:fees,id',
                        ],

                        'payment_method' => [
                            'required',
                            'in:online,cash',
                        ],

                        'reference_number' => [
                            'nullable',
                            'string',
                            'max:255',
                            'required_if:payment_method,online',
                            'unique:membership_payments,reference_number,'
                                .$rejectedPayment->id,
                        ],

                        'proof_of_payment' => [
                            'required',
                            'file',
                            'mimes:jpg,jpeg,png,pdf',
                            'max:5120',
                        ],

                        'cor_document' => [
                            'required',
                            'file',
                            'mimes:jpg,jpeg,png,pdf',
                            'max:5120',
                        ],

                        'agreement' => [
                            'accepted',
                        ],

                    ]);

                /*
                |--------------------------------------------------------------------------
                | Get Selected Fee
                |--------------------------------------------------------------------------
                */

                $fee =
                    Fee::findOrFail(
                        $validated['fee_id']
                    );

                /*
                |--------------------------------------------------------------------------
                | Upload New Proof Of Payment
                |--------------------------------------------------------------------------
                */

                $proofPath = null;

                if (
                    $request->hasFile(
                        'proof_of_payment'
                    )
                ) {

                    $proofPath =
                        $request
                            ->file(
                                'proof_of_payment'
                            )
                            ->store(
                                'payment_proofs',
                                'public-bucket'
                            );

                }

                /*
                |--------------------------------------------------------------------------
                | Upload New COR
                |--------------------------------------------------------------------------
                */

                $corPath = null;

                if (
                    $request->hasFile(
                        'cor_document'
                    )
                ) {

                    $corPath =
                        $request
                            ->file(
                                'cor_document'
                            )
                            ->store(
                                'cor_documents',
                                'public-bucket'
                            );

                }

                /*
                |--------------------------------------------------------------------------
                | Update Existing Payment
                |--------------------------------------------------------------------------
                */

                $rejectedPayment->update([

                    'fee_id' => $fee->id,

                    'amount' => $fee->amount,

                    'fee_type' => $fee->fee_type,

                    'payment_title' => $fee->title,

                    'payment_method' => $validated[
                            'payment_method'
                        ],

                    'reference_number' => $validated[
                            'payment_method'
                        ] === 'online'
                            ? $validated[
                                'reference_number'
                            ]
                            : null,

                    'proof_of_payment' => $proofPath,

                    'cor_document' => $corPath,

                    'payment_status' => 'pending',

                    'rejection_reason' => null,

                    'approved_by' => null,

                    'approved_at' => null,

                    'membership_started_at' => null,

                    'membership_expires_at' => null,

                ]);

                /*
                |--------------------------------------------------------------------------
                | Keep Account Pending
                |--------------------------------------------------------------------------
                */

                auth()->user()->update([

                    'role' => 'applicant',

                    'status' => 'pending',

                ]);

                /*
                |--------------------------------------------------------------------------
                | Notify Administrators
                |--------------------------------------------------------------------------
                */

                try {

                    NotificationService::notifyAdmins(

                        'Membership Payment Resubmitted',

                        auth()
                            ->user()
                            ->memberProfile
                            ->fullName()
                            .' resubmitted a membership payment for review.',

                        'membership',

                        route(
                            'admin.members.index'
                        )

                    );

                } catch (\Throwable $e) {

                    report($e);

                }

                /*
                |--------------------------------------------------------------------------
                | Log Applicant Out
                |--------------------------------------------------------------------------
                */

                auth()->logout();

                return redirect()
                    ->route('login')
                    ->with(
                        'success',
                        'Your new payment has been submitted and is now pending approval.'
                    );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Validate New Registration Payment
        |--------------------------------------------------------------------------
        */

        $validated =
            $request->validate([

                'fee_id' => [
                    'required',
                    'exists:fees,id',
                ],

                'payment_method' => [
                    'required',
                    'in:online,cash',
                ],

                'reference_number' => [
                    'nullable',
                    'string',
                    'max:255',
                    'required_if:payment_method,online',
                    'unique:membership_payments,reference_number',
                ],

                'proof_of_payment' => [
                    'required',
                    'file',
                    'mimes:jpg,jpeg,png,pdf',
                    'max:5120',
                ],

                'cor_document' => [
                    'required',
                    'file',
                    'mimes:jpg,jpeg,png,pdf',
                    'max:5120',
                ],

                'agreement' => [
                    'accepted',
                ],

            ]);

        /*
        |--------------------------------------------------------------------------
        | Get Registration Session Data
        |--------------------------------------------------------------------------
        */

        $personal =
            session(
                'registration.personal'
            );

        $emergency =
            session(
                'registration.emergency'
            );

        $account =
            session(
                'registration.account'
            );

        /*
        |--------------------------------------------------------------------------
        | Check Expired Registration Session
        |--------------------------------------------------------------------------
        */

        if (
            ! $personal ||
            ! $emergency ||
            ! $account
        ) {

            return redirect()
                ->route('register.step1')
                ->withErrors([
                    'registration' => 'Your registration session has expired. Please register again.',
                ]);

        }

        /*
        |--------------------------------------------------------------------------
        | Recheck Official Student List
        |--------------------------------------------------------------------------
        |
        | This prevents completion if the official student was removed after
        | the applicant finished Step 1.
        |
        */

        $officialStudentExists =
            StudentRecord::where(
                'student_number',
                $personal['student_number']
            )->exists();

        if (! $officialStudentExists) {

            session()->forget(
                'registration'
            );

            return redirect()
                ->route('register.step1')
                ->withErrors([
                    'student_number' => 'Your student number is no longer present in the official BSIT student list.',
                ]);

        }

        /*
        |--------------------------------------------------------------------------
        | Check Existing Student Number
        |--------------------------------------------------------------------------
        */

        if (
            MemberProfile::where(
                'student_number',
                $personal['student_number']
            )->exists()
        ) {

            session()->forget(
                'registration'
            );

            return redirect()
                ->route('register.step1')
                ->withErrors([
                    'student_number' => 'This student number is already registered.',
                ]);

        }

        /*
        |--------------------------------------------------------------------------
        | Create Registration Lock
        |--------------------------------------------------------------------------
        */

        $lockName =
            'bytehub_registration_'.
            sha1(
                strtolower(
                    trim(
                        $account['username']
                    )
                )
            );

        $lock =
            DB::selectOne(
                'SELECT GET_LOCK(?, 10) AS acquired',
                [
                    $lockName,
                ]
            );

        if (
            ! $lock ||
            ! $lock->acquired
        ) {

            return back()
                ->withErrors([
                    'registration' => 'Your registration is already being processed. Please wait and try again.',
                ])
                ->withInput();

        }

        try {

            /*
            |--------------------------------------------------------------------------
            | Registration Transaction
            |--------------------------------------------------------------------------
            */

            $registration =
                DB::transaction(
                    function () use (
                        $request,
                        $validated,
                        $personal,
                        $emergency,
                        $account
                    ) {

                        /*
                        |--------------------------------------------------------------------------
                        | Recheck Official Student
                        |--------------------------------------------------------------------------
                        */

                        if (
                            ! StudentRecord::where(
                                'student_number',
                                $personal[
                                    'student_number'
                                ]
                            )->exists()
                        ) {

                            throw new \RuntimeException(
                                'Your student number is no longer present in the official BSIT student list.'
                            );

                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Recheck Student Number
                        |--------------------------------------------------------------------------
                        */

                        if (
                            MemberProfile::where(
                                'student_number',
                                $personal[
                                    'student_number'
                                ]
                            )->exists()
                        ) {

                            throw new \RuntimeException(
                                'This student number is already registered.'
                            );

                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Recheck Username
                        |--------------------------------------------------------------------------
                        */

                        if (
                            User::where(
                                'username',
                                $account[
                                    'username'
                                ]
                            )->exists()
                        ) {

                            throw new \RuntimeException(
                                'This username is already registered.'
                            );

                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Recheck Email
                        |--------------------------------------------------------------------------
                        */

                        if (
                            User::where(
                                'email',
                                $account[
                                    'email'
                                ]
                            )->exists()
                        ) {

                            throw new \RuntimeException(
                                'This email address is already registered.'
                            );

                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Get Selected Fee
                        |--------------------------------------------------------------------------
                        */

                        $fee =
                            Fee::findOrFail(
                                $validated[
                                    'fee_id'
                                ]
                            );

                        /*
                        |--------------------------------------------------------------------------
                        | Upload Proof Of Payment
                        |--------------------------------------------------------------------------
                        */

                        $proofPath = null;

                        if (
                            $request->hasFile(
                                'proof_of_payment'
                            )
                        ) {

                            $proofPath =
                                $request
                                    ->file(
                                        'proof_of_payment'
                                    )
                                    ->store(
                                        'payment_proofs',
                                        'public-bucket'
                                    );

                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Upload COR Document
                        |--------------------------------------------------------------------------
                        */

                        $corPath = null;

                        if (
                            $request->hasFile(
                                'cor_document'
                            )
                        ) {

                            $corPath =
                                $request
                                    ->file(
                                        'cor_document'
                                    )
                                    ->store(
                                        'cor_documents',
                                        'public-bucket'
                                    );

                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Create User
                        |--------------------------------------------------------------------------
                        */

                        $user =
                            User::create([

                                'username' => $account[
                                        'username'
                                    ],

                                'email' => $account[
                                        'email'
                                    ],

                                'password' => Hash::make(
                                    $account[
                                        'password'
                                    ]
                                ),

                                'role' => 'applicant',

                                'status' => 'pending',

                            ]);

                        /*
                        |--------------------------------------------------------------------------
                        | Create Member Profile
                        |--------------------------------------------------------------------------
                        */

                        $memberProfile =
                            MemberProfile::create([

                                'user_id' => $user->id,

                                'student_number' => $personal[
                                        'student_number'
                                    ],

                                'first_name' => $personal[
                                        'first_name'
                                    ],

                                'middle_name' => $personal[
                                        'middle_name'
                                    ] ?? null,

                                'last_name' => $personal[
                                        'last_name'
                                    ],

                                /*
                                 * Facebook is optional.
                                 */
                                'facebook_link' => $personal[
                                        'facebook_link'
                                    ] ?? null,

                                'mobile_number' => $personal[
                                        'mobile_number'
                                    ],

                                'course' => $personal[
                                        'course'
                                    ],

                                'year_level' => $personal[
                                        'year_level'
                                    ],

                                'section' => $personal[
                                        'section'
                                    ],

                            ]);

                        /*
                        |--------------------------------------------------------------------------
                        | Create Emergency Contact
                        |--------------------------------------------------------------------------
                        */

                        EmergencyContact::create([

                            'user_id' => $user->id,

                            'guardian_name' => $emergency[
                                    'guardian_name'
                                ],

                            'relationship' => $emergency[
                                    'relationship'
                                ],

                            'contact_number' => $emergency[
                                    'contact_number'
                                ],

                            'province' => $emergency[
                                    'province'
                                ],

                            'city' => $emergency[
                                    'city'
                                ],

                            'barangay' => $emergency[
                                    'barangay'
                                ],

                            'street_address' => $emergency[
                                    'street_address'
                                ],

                        ]);

                        /*
                        |--------------------------------------------------------------------------
                        | Create Membership Payment
                        |--------------------------------------------------------------------------
                        */

                        MembershipPayment::create([

                            'user_id' => $user->id,

                            'fee_id' => $fee->id,

                            'amount' => $fee->amount,

                            'fee_type' => $fee->fee_type,

                            'payment_title' => $fee->title,

                            'payment_method' => $validated[
                                    'payment_method'
                                ],

                            'reference_number' => $validated[
                                    'payment_method'
                                ] === 'online'
                                    ? $validated[
                                        'reference_number'
                                    ]
                                    : null,

                            'proof_of_payment' => $proofPath,

                            'cor_document' => $corPath,

                            'payment_status' => 'pending',

                        ]);

                        /*
                        |--------------------------------------------------------------------------
                        | Return Created Records
                        |--------------------------------------------------------------------------
                        */

                        return [

                            'user' => $user,

                            'memberProfile' => $memberProfile,

                        ];
                    }
                );

        } catch (\RuntimeException $e) {

            return back()
                ->withErrors([
                    'registration' => $e->getMessage(),
                ])
                ->withInput();

        } finally {

            /*
            |--------------------------------------------------------------------------
            | Release Database Lock
            |--------------------------------------------------------------------------
            */

            DB::selectOne(
                'SELECT RELEASE_LOCK(?) AS released',
                [
                    $lockName,
                ]
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Notify Administrators
        |--------------------------------------------------------------------------
        |
        | Keep this outside the transaction.
        |
        | Notification errors should not invalidate a successful registration.
        |
        */

        try {

            NotificationService::notifyAdmins(

                'New Membership Application',

                $registration[
                    'memberProfile'
                ]->fullName()
                    .' submitted a membership application.',

                'membership',

                route(
                    'admin.members.index'
                )

            );

        } catch (\Throwable $e) {

            report($e);

        }

        /*
        |--------------------------------------------------------------------------
        | Clear Registration Session
        |--------------------------------------------------------------------------
        */

        session()->forget(
            'registration'
        );

        /*
        |--------------------------------------------------------------------------
        | Redirect To Login
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Registration successful. Your membership application is now pending approval.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Send OTP
    |--------------------------------------------------------------------------
    */

    public function sendOtp(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Validate Email
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'email' => 'required|email',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Reset Previous Verification Session
        |--------------------------------------------------------------------------
        */

        session()->forget([

            'registration.email_verified',

            'registration.verified_email',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Remove Previous OTP
        |--------------------------------------------------------------------------
        */

        EmailOtp::where(
            'email',
            $request->email
        )->delete();

        /*
        |--------------------------------------------------------------------------
        | Generate OTP
        |--------------------------------------------------------------------------
        */

        $otp =
            random_int(
                100000,
                999999
            );

        /*
        |--------------------------------------------------------------------------
        | Store OTP
        |--------------------------------------------------------------------------
        */

        EmailOtp::create([

            'email' => $request->email,

            'otp' => $otp,

            'expires_at' => Carbon::now()
                ->addMinutes(5),

        ]);

        /*
        |--------------------------------------------------------------------------
        | Send OTP Email
        |--------------------------------------------------------------------------
        */

        Mail::to(
            $request->email
        )->send(
            new OtpMail(
                $otp
            )
        );

        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'success' => true,

            'message' => 'OTP sent successfully.',

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Verify OTP
    |--------------------------------------------------------------------------
    */

    public function verifyOtp(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Validate Request
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'email' => 'required|email',

            'otp' => 'required|digits:6',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Get Latest OTP
        |--------------------------------------------------------------------------
        */

        $record =
            EmailOtp::where(
                'email',
                $request->email
            )
                ->latest()
                ->first();

        /*
        |--------------------------------------------------------------------------
        | OTP Not Found
        |--------------------------------------------------------------------------
        */

        if (! $record) {

            return response()->json([

                'success' => false,

                'message' => 'No OTP found for this email.',

            ], 422);

        }

        /*
        |--------------------------------------------------------------------------
        | Check OTP Expiration
        |--------------------------------------------------------------------------
        */

        if (
            $record->expires_at &&
            Carbon::parse(
                $record->expires_at
            )->isPast()
        ) {

            return response()->json([

                'success' => false,

                'message' => 'This OTP has expired. Please request a new one.',

            ], 422);

        }

        /*
        |--------------------------------------------------------------------------
        | Incorrect OTP
        |--------------------------------------------------------------------------
        */

        if (
            (string) $record->otp !==
            (string) $request->otp
        ) {

            return response()->json([

                'success' => false,

                'message' => 'Incorrect OTP.',

            ], 422);

        }

        /*
        |--------------------------------------------------------------------------
        | Mark OTP Verified
        |--------------------------------------------------------------------------
        */

        $record->update([

            'verified_at' => now(),

        ]);

        /*
        |--------------------------------------------------------------------------
        | Save Verification Session
        |--------------------------------------------------------------------------
        */

        session([

            'registration.email_verified' => true,

            'registration.verified_email' => $request->email,

        ]);

        /*
        |--------------------------------------------------------------------------
        | Success
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'success' => true,

            'message' => 'Email verified.',

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Step Validation Helper
    |--------------------------------------------------------------------------
    */

    private function hasPersonalStep()
    {
        return session()->has(
            'registration.personal'
        );
    }
}
