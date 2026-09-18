@php
    use Illuminate\Support\Facades\Storage;
@endphp

@forelse ($dueFees->take(3) as $fee)

    @php

        $colors = [
            'membership' => [
                'border' => 'border-blue-500',
            ],

            'event' => [
                'border' => 'border-green-500',
            ],

            'merchandise' => [
                'border' => 'border-purple-500',
            ],
        ];

        $style = $colors[$fee->fee_type] ?? [
            'border' => 'border-gray-300',
        ];

        if (!$fee->payment) {
            $status = 'Due Soon';
            $statusClass = 'bg-yellow-100 text-yellow-700';
        } elseif ($fee->payment->payment_status == 'pending') {
            $status = 'In Review';
            $statusClass = 'bg-purple-100 text-purple-700';
        } elseif ($fee->payment->payment_status == 'approved') {
            $status = 'Paid';
            $statusClass = 'bg-green-100 text-green-700';
        } else {
            $status = 'Rejected';
            $statusClass = 'bg-red-100 text-red-700';
        }

    @endphp


    <!-- PAYMENT CARD -->

    <div
        class="bg-white rounded-xl sm:rounded-2xl shadow-lg border-b-4 {{ $style['border'] }}
               p-3.5 sm:p-4
               h-[236px] sm:h-[236px]
               flex flex-col">


        <!-- HEADER -->

        <div class="flex justify-between items-start gap-2 sm:gap-2.5 min-h-[54px] sm:min-h-[54px]">

            <div class="flex gap-2 sm:gap-2.5 flex-1 min-w-0">


                <!-- ICON -->

                <div class="flex h-8 w-8 sm:h-8 sm:w-8 shrink-0 items-center justify-center">

                    @if ($fee->fee_type == 'membership')
                        <img src="{{ asset('Images/Member-Side/Fees/membership_ic.png') }}" alt="Membership"
                            class="h-8 w-8 object-contain">
                    @elseif($fee->fee_type == 'event')
                        <img src="{{ asset('Images/Member-Side/Fees/events_ic.png') }}" alt="Event"
                            class="h-8 w-8 object-contain">
                    @else
                        <img src="{{ asset('Images/Member-Side/Fees/merch_ic.png') }}" alt="Merchandise"
                            class="h-8 w-8 object-contain">
                    @endif

                </div>


                <!-- TITLE -->

                <div class="min-w-0">

                    <h3
                        class="font-semibold text-[16px] sm:text-[15px] text-gray-900
                               line-clamp-2 break-words leading-tight">

                        {{ $fee->title }}

                    </h3>


                    <p
                        class="mt-0.5 text-[11px] sm:text-[9px] text-gray-500
                               line-clamp-2 h-6 leading-tight">

                        {{ Str::limit($fee->description, 45) }}

                    </p>

                </div>

            </div>


            <!-- STATUS -->

            <span
                class="shrink-0 whitespace-nowrap
                       px-1.5 py-0.5
                       rounded-full
                       text-[11px] sm:text-[10px]
                       leading-none
                       font-medium
                       {{ $statusClass }}">

                {{ $status }}

            </span>

        </div>


        <!-- AMOUNT -->

        <div class="mt-3 h-[54px]">

            <p class="text-[25px] sm:text-[23px] font-bold leading-none">

                ₱ {{ number_format($fee->amount, 2) }}

            </p>


            <div class="flex items-center gap-1.5 mt-1.5 text-[11px] sm:text-[9px] text-gray-500">

                <img src="{{ asset('Images/Member-Side/Fees/due_Date.png') }}" alt="Due Date"
                    class="w-3 h-3 object-contain">

                <span>

                    {{ $fee->due_date->format('F d, Y') }}

                </span>

            </div>

        </div>


        <!-- BUTTON -->

        <div class="mt-auto pt-3">

            @if (!$fee->payment)
                <button type="button"
                    onclick='openPaymentModal(
                        {{ $fee->id }},
                        @json($fee->title),
                        @json($fee->description),
                        @json($fee->fee_type),
                        @json(number_format($fee->amount, 2)),
                        @json($fee->due_date->format('F d, Y')),
                        @json(route('member.fees.submit', $fee->id))
                    )'
                    class="w-full rounded-md
                           bg-[#123f5e]
                           py-2
                           text-[12px] sm:text-[10px]
                           font-semibold
                           text-white
                           hover:bg-[#0f3650]
                           transition">

                    Pay Now

                </button>
            @elseif($fee->payment->payment_status === 'pending')
                <div class="flex flex-col items-center">

                    <button disabled
                        class="w-full rounded-md
                               bg-yellow-100
                               py-2
                               text-[12px] sm:text-[10px]
                               font-semibold
                               text-yellow-700
                               cursor-not-allowed">

                        Pending

                    </button>


                    @if ($fee->payment->proof_of_payment)
                        @php
                            $receiptUrl = Storage::disk(config('filesystems.default'))->url(
                                $fee->payment->proof_of_payment,
                            );
                        @endphp

                        <button type="button" onclick='openReceiptModal(@json($receiptUrl))'
                            class="mt-1.5
                                   text-[11px] sm:text-[9px]
                                   font-medium
                                   text-[#123f5e]
                                   hover:underline">

                            View Submission

                        </button>
                    @endif

                </div>
            @elseif($fee->payment->payment_status == 'approved')
                <button disabled
                    class="w-full rounded-md
                           bg-gray-200
                           py-2
                           text-[12px] sm:text-[10px]
                           font-semibold
                           text-gray-700">

                    Paid

                </button>
            @else
                <button type="button"
                    onclick='openPaymentModal(
                        {{ $fee->id }},
                        @json($fee->title),
                        @json($fee->description),
                        @json($fee->fee_type),
                        @json(number_format($fee->amount, 2)),
                        @json($fee->due_date->format('F d, Y')),
                        @json(route('member.fees.submit', $fee))
                    )'
                    class="w-full rounded-md
                           bg-[#123f5e]
                           py-2
                           text-[12px] sm:text-[10px]
                           font-semibold
                           text-white
                           hover:bg-[#0f3650]
                           transition">

                    Pay Now

                </button>
            @endif

        </div>

    </div>


@empty

    <!-- EMPTY STATE -->

    <div
        class="col-span-3
               rounded-xl
               border border-dashed
               bg-white
               py-10
               text-center">

        <h3 class="text-lg sm:text-base font-semibold text-gray-700">

            No Due Payments

        </h3>

        <p class="mt-2 text-sm sm:text-xs text-gray-500">

            There are currently no active fees.

        </p>

    </div>

@endforelse
