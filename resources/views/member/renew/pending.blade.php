@extends('layouts.auth')

@section('page-title', 'Membership Renewal')

@section('content')

    <div class="min-h-screen flex items-center justify-center bg-gray-100">

        <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8 text-center">

            <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-yellow-100 flex items-center justify-center">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-yellow-600" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12A9 9 0 1112 3a9 9 0 019 9z" />

                </svg>

            </div>

            <h2 class="text-2xl font-bold text-gray-800">

                Renewal Submitted

            </h2>

            <p class="mt-4 text-gray-600">

                Your membership renewal request has been submitted successfully.

            </p>

            <p class="mt-2 text-gray-500 text-sm">

                Please wait while an officer reviews your payment. You will regain access to the system once your renewal
                has been approved.

            </p>

            <form action="{{ route('logout') }}" method="POST" class="mt-8">

                @csrf

                <button type="submit" class="w-full bg-[#123f5e] hover:bg-[#0f3550] text-white py-3 rounded-lg">

                    Logout

                </button>

            </form>

        </div>

    </div>

@endsection
