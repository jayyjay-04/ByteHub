<div class="overflow-x-auto max-h-[60vh] overflow-y-auto">

    <table class="w-full text-sm border border-gray-200">

        <thead class="bg-gray-100">

            <tr>

                <th class="px-4 py-3 text-left">
                    Member
                </th>

                <th class="px-4 py-3 text-left">
                    Fee Type
                </th>

                <th class="px-4 py-3 text-left">
                    Amount
                </th>

                <th class="px-4 py-3 text-left">
                    Date Submitted
                </th>

                <th class="px-4 py-3 text-left">
                    Archived At
                </th>

                <th class="px-4 py-3 text-center">
                    Actions
                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($payments as $payment)
                @php

                    $profile = $payment->user?->memberProfile;

                    $memberName = $profile
                        ? trim(($profile->first_name ?? '') . ' ' . ($profile->last_name ?? ''))
                        : $payment->user?->name ?? 'Unknown Member';
                @endphp

                <tr class="border-t">

                    <!-- MEMBER -->

                    <td class="px-4 py-3">

                        <div class="font-medium">

                            {{ $memberName }}

                        </div>

                        @if ($profile?->student_number)
                            <div class="text-xs text-gray-500 mt-1">

                                {{ $profile->student_number }}

                            </div>
                        @endif

                    </td>


                    <!-- FEE TYPE -->

                    <td class="px-4 py-3">

                        @switch($payment->fee_type)
                            @case('membership')
                                Membership Fee
                            @break

                            @case('event')
                                Event Fee
                            @break

                            @case('merchandise')
                                Merchandise Fee
                            @break

                            @default
                                {{ ucfirst($payment->fee_type ?? 'Unknown') }}
                        @endswitch

                    </td>


                    <!-- AMOUNT -->

                    <td class="px-4 py-3">

                        ₱{{ number_format($payment->amount, 2) }}

                    </td>


                    <!-- DATE SUBMITTED -->

                    <td class="px-4 py-3">

                        {{ $payment->created_at ? $payment->created_at->format('F d, Y h:i A') : '—' }}

                    </td>


                    <!-- ARCHIVED AT -->

                    <td class="px-4 py-3">

                        {{ $payment->deleted_at ? $payment->deleted_at->format('F d, Y h:i A') : '—' }}

                    </td>


                    <!-- ACTIONS -->

                    <td class="px-4 py-3">

                        <div class="flex justify-center gap-2">


                            <!-- RESTORE -->

                            <form action="{{ route('admin.fees.payments.restore', $payment) }}" method="POST">

                                @csrf

                                @method('PATCH')

                                <button type="submit" onclick="return confirm('Restore this payment record?')"
                                    class="px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700">

                                    Restore

                                </button>

                            </form>


                            <!-- PERMANENT DELETE -->

                            <form action="{{ route('admin.fees.payments.forceDelete', $payment) }}" method="POST"
                                onsubmit="return confirm('This will permanently delete this payment and cannot be undone. Continue?')">

                                @csrf

                                @method('DELETE')

                                <button type="submit"
                                    class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700">

                                    Permanently Delete

                                </button>

                            </form>


                        </div>

                    </td>

                </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-8 text-gray-500">

                            No archived payments found.

                        </td>

                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>
