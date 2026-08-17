@extends('layouts.member')

@section('title', 'Payment Center')

@section('content')

    <div class="h-[calc(100vh-120px)] flex flex-col gap-4 overflow-y-auto overflow-x-hidden pr-1 sm:pr-2">

        <!-- BANNER -->

        <div
            class="relative mb-5 min-h-[110px] overflow-hidden rounded-2xl bg-[#123f5e] text-white shadow-lg sm:mb-7 sm:min-h-[130px]">

            <!-- BACKGROUND -->

            <div class="absolute inset-0 z-0">

                <img src="{{ asset('Images/Member-Side/Fees/fees_headerBG.png') }}" alt="Fees Header"
                    class="h-full w-full object-cover">

            </div>

            <!-- CONTENT -->

            <div
                class="relative z-10 flex min-h-[110px] flex-col justify-center px-4 py-4 sm:min-h-[130px] sm:px-6 sm:py-5 lg:px-8 lg:py-6">

                <h1 class="text-xl font-bold sm:text-2xl">

                    Payment Center

                </h1>

                <p class="mt-1 text-[10px] leading-4 text-white/80 sm:mt-2 sm:text-sm sm:leading-normal">

                    Manage your fee payments and track transaction status.

                </p>

            </div>

        </div>

        <!-- DUE PAYMENTS -->

        <div class="flex-shrink-0">

            <!-- HEADER -->

            <div class="mb-3 flex items-center justify-between gap-2 sm:mb-4">

                <h2 class="text-base font-bold text-gray-900 sm:text-xl">

                    Due Payments

                </h2>

                <a href="{{ route('member.fees.due') }}"
                    class="inline-flex shrink-0 items-center gap-1 text-[8px] font-semibold text-[#2563eb] transition hover:underline sm:gap-2 sm:text-sm">

                    <span class="sm:inline">

                        View All Due Payments

                    </span>

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 sm:h-4 sm:w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />

                    </svg>

                </a>

            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                @include('member.fees.partials.due-payments')

            </div>

        </div>

        <!-- PAYMENT HISTORY -->

        <div class="flex-shrink-0">

            @include('member.fees.partials.payment-history')

        </div>

    </div>

    @include('member.fees.partials.payment-modal')

@endsection

@push('scripts')
    @include('member.fees.scripts.payment-modal')
@endpush
