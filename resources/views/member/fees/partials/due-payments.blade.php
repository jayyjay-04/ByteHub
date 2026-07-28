<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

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

        <div class="bg-white rounded-2xl shadow-lg border-b-4 {{ $style['border'] }} p-5 h-[315px] flex flex-col">

            <!-- Header -->

            <div class="flex justify-between items-start gap-3 min-h-[72px]">

                <div class="flex gap-3 flex-1 min-w-0">

                    <div class="flex h-11 w-11 items-center justify-center">

                        @if ($fee->fee_type == 'membership')
                            <img src="{{ asset('Images/Member-Side/Fees/membership_ic.png') }}" alt="Membership"
                                class="h-11 w-11 object-contain">
                        @elseif($fee->fee_type == 'event')
                            <img src="{{ asset('Images/Member-Side/Fees/events_ic.png') }}" alt="Event"
                                class="h-11 w-11 object-contain">
                        @else
                            <img src="{{ asset('Images/Member-Side/Fees/merch_ic.png') }}" alt="Merchandise"
                                class="h-11 w-11 object-contain">
                        @endif

                    </div>

                    <div>

                        <h3 class="font-semibold text-[17px] text-gray-900 line-clamp-2 break-words">

                            {{ $fee->title }}

                        </h3>

                        <p class="mt-1 text-xs text-gray-500 line-clamp-2 h-8">

                            {{ Str::limit($fee->description, 45) }}

                        </p>

                    </div>

                </div>

                <span
                    class="shrink-0 whitespace-nowrap px-2.5 py-1 rounded-full text-[10px] font-medium {{ $statusClass }}">

                    {{ $status }}

                </span>

            </div>

            <!-- Amount -->

            <div class="mt-5 h-[72px]">

                <p class="text-[31px] font-bold leading-none">

                    ₱ {{ number_format($fee->amount, 2) }}

                </p>

                <div class="flex items-center gap-2 mt-2 text-xs text-gray-500">

                    <img src="{{ asset('Images/Member-Side/Fees/due_Date.png') }}" alt="Due Date"
                        class="w-4 h-4 object-contain">

                    {{ $fee->due_date->format('F d, Y') }}

                </div>

            </div>

            <!-- Button -->

            <div class="mt-auto pt-5">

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
                        class="w-full rounded-lg bg-[#123f5e] py-3 text-sm font-semibold text-white hover:bg-[#0f3650]">

                        Pay Now

                    </button>
                @elseif($fee->payment->payment_status === 'pending')
                    <div class="flex flex-col items-center">

                        <button disabled
                            class="w-full rounded-lg bg-yellow-100 py-3 text-sm font-semibold text-yellow-700 cursor-not-allowed">

                            Pending

                        </button>

                        @if ($fee->payment->proof_of_payment)
                            <button type="button"
                                onclick="openReceiptModal('{{ asset('storage/' . $fee->payment->proof_of_payment) }}')"
                                class="mt-2 text-xs font-medium text-[#123f5e] hover:underline">

                                View Submission

                            </button>
                        @endif

                    </div>
                @elseif($fee->payment->payment_status == 'approved')
                    <button disabled class="w-full rounded-lg bg-gray-200 py-3 text-sm font-semibold text-gray-700">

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
                        class="w-full rounded-lg bg-[#123f5e] py-3 text-sm font-semibold text-white hover:bg-[#0f3650]">

                        Pay Now

                    </button>
                @endif

            </div>

        </div>

    @empty

        <div class="col-span-3 rounded-2xl border border-dashed bg-white py-14 text-center">

            <h3 class="text-lg font-semibold text-gray-700">

                No Due Payments

            </h3>

            <p class="mt-2 text-sm text-gray-500">

                There are currently no active fees.

            </p>

        </div>
    @endforelse



</div>
