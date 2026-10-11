@extends('layouts.dashboard')

@section('page-title', 'Fee Management')

@section('content')

    <x-alert-error />

    <x-alert-success />

    <div class="h-[calc(100vh-120px)] flex flex-col gap-4 overflow-y-auto overflow-x-hidden pr-2">

        <!-- HEADER -->

        <div class="flex-shrink-0">

            <h1 class="text-4xl font-bold text-gray-900">

                Fee Management

            </h1>

            <p class="text-gray-500 mt-1">

                Manage and monitor member fees, payments, and expenses.

            </p>

        </div>

        <!-- STATISTICS -->

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-3 flex-shrink-0">

            <!-- TOTAL COLLECTED -->

            <div class="bg-white border rounded-xl p-3 flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center overflow-hidden">

                    <img src="{{ asset('Images/fee-management/total-collected.png') }}" alt="Total Collected"
                        class="w-5 h-5 object-contain">

                </div>

                <div>

                    <p class="text-[11px] text-gray-500">
                        Total Collected
                    </p>

                    <h2 class="font-bold text-base">
                        ₱{{ number_format($totalCollected, 2) }}
                    </h2>

                    <p class="text-[10px] text-gray-400">
                        This Year
                    </p>

                </div>

            </div>

            <!-- PENDING -->

            <div class="bg-white border rounded-xl p-3 flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center overflow-hidden">

                    <img src="{{ asset('Images/fee-management/pending-payments.png') }}" alt="Pending Payments"
                        class="w-5 h-5 object-contain">

                </div>

                <div>

                    <p class="text-[11px] text-gray-500">
                        Pending Payments
                    </p>

                    <h2 class="font-bold text-base">
                        {{ $pendingPayments }}
                    </h2>

                    <p class="text-[10px] text-gray-400">
                        Needs Verification
                    </p>

                </div>

            </div>

            <!-- VERIFIED -->

            <div class="bg-white border rounded-xl p-3 flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center overflow-hidden">

                    <img src="{{ asset('Images/fee-management/verified-payments.png') }}" alt="Verified Payments"
                        class="w-5 h-5 object-contain">

                </div>

                <div>

                    <p class="text-[11px] text-gray-500">
                        Verified Payments
                    </p>

                    <h2 class="font-bold text-base">
                        {{ $verifiedPayments }}
                    </h2>

                    <p class="text-[10px] text-gray-400">
                        This Year
                    </p>

                </div>

            </div>

            <!-- REJECTED -->

            <div class="bg-white border rounded-xl p-3 flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center overflow-hidden">

                    <img src="{{ asset('Images/fee-management/rejected-payments.png') }}" alt="Rejected Payments"
                        class="w-5 h-5 object-contain">

                </div>

                <div>

                    <p class="text-[11px] text-gray-500">
                        Rejected Payments
                    </p>

                    <h2 class="font-bold text-base">
                        {{ $rejectedPayments }}
                    </h2>

                    <p class="text-[10px] text-gray-400">
                        This Year
                    </p>

                </div>

            </div>

            <!-- TOTAL EXPENSES -->

            <div class="bg-white border rounded-xl p-3 flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center overflow-hidden">

                    <img src="{{ asset('Images/fee-management/total-expences.png') }}" alt="Total Expenses"
                        class="w-5 h-5 object-contain">

                </div>

                <div>

                    <p class="text-[11px] text-gray-500">
                        Total Expenses
                    </p>

                    <h2 class="font-bold text-base">
                        ₱{{ number_format($totalExpenses, 2) }}
                    </h2>

                    <p class="text-[10px] text-gray-400">
                        This Year
                    </p>

                </div>

            </div>

            <!-- CASH ON HAND -->

            <div class="bg-white border rounded-xl p-3 flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center">

                    <span class="text-yellow-700 font-bold text-lg">
                        ₱
                    </span>

                </div>

                <div>

                    <p class="text-[11px] text-gray-500">
                        On Hand
                    </p>

                    <h2 class="font-bold text-base {{ $onHand < 0 ? 'text-red-600' : 'text-gray-900' }}">
                        ₱{{ number_format($onHand, 2) }}
                    </h2>

                    <p class="text-[10px] text-gray-400">
                        Collected - Expenses
                    </p>

                </div>

            </div>

        </div>

        @php

            $tab = request('tab', 'fees');

        @endphp

        <div class="flex-shrink-0">

            @if ($tab == 'fees')
                @include('admin.fees.partials.create-fees')
            @elseif($tab == 'payments')
                @include('admin.fees.partials.payments')
            @elseif($tab == 'expenses')
                @include('admin.fees.partials.expenses')
            @elseif($tab == 'qr')
                @include('admin.fees.partials.change-payment-qr')
            @endif

        </div>

        @include('admin.fees.modals.payment-details-modal')

        @include('admin.fees.modals.create-fee-modal')

        @include('admin.fees.modals.edit-fee-modal')

        @include('admin.fees.modals.view-fee-modal')

        @include('admin.fees.modals.edit-payment-modal')

        @include('admin.fees.modals.image-preview-modal')

        @include('admin.fees.modals.add-expense-modal')

        @include('admin.fees.modals.edit-expense-modal')

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const successAlert = document.getElementById('successAlert');

                if (successAlert) {

                    setTimeout(() => {

                        successAlert.style.transition = 'opacity .5s';

                        successAlert.style.opacity = '0';

                        setTimeout(() => {

                            successAlert.remove();

                        }, 500);

                    }, 5000);

                }


                /*
                |--------------------------------------------------------------------------
                | Automatically Open Payment Modal
                |--------------------------------------------------------------------------
                */

                @if (request('payment') && request('tab') === 'payments')

                    @php
                        $selectedPayment = $payments->firstWhere('id', request('payment'));

                        $selectedProofUrl = null;

                        if ($selectedPayment && $selectedPayment->proof_of_payment) {
                            $selectedProofUrl = \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($selectedPayment->proof_of_payment);
                        }

                        $selectedCorUrl = null;

                        if ($selectedPayment && $selectedPayment->cor_document) {
                            $selectedCorUrl = \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($selectedPayment->cor_document);
                        }
                    @endphp

                    @if ($selectedPayment)

                        openPaymentModal(
                            @json($selectedPayment->id),

                            @json(
                                ($selectedPayment->user?->memberProfile?->first_name ?? 'Unknown') .
                                    ' ' .
                                    ($selectedPayment->user?->memberProfile?->last_name ?? '')),

                            @json($selectedPayment->fee_type),

                            @json($selectedPayment->payment_title),

                            @json($selectedPayment->amount),

                            @json($selectedPayment->payment_method),

                            @json($selectedPayment->reference_number),

                            @json($selectedPayment->created_at ? $selectedPayment->created_at->format('M d, Y h:i A') : ''),

                            @json($selectedPayment->approved_at ? $selectedPayment->approved_at->format('M d, Y h:i A') : ''),

                            @json($selectedPayment->approver?->username ?? ''),

                            @json($selectedProofUrl),

                            @json($selectedCorUrl)
                        );
                    @endif
                @endif

            });
        </script>

    </div>

@endsection
