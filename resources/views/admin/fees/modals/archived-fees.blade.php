<div class="overflow-x-auto max-h-[60vh] overflow-y-auto">

    <table class="w-full text-sm border border-gray-200">

        <thead class="bg-gray-100">

            <tr>

                <th class="px-4 py-3 text-left">

                    Title

                </th>

                <th class="px-4 py-3 text-left">

                    Fee Type

                </th>

                <th class="px-4 py-3 text-left">

                    Amount

                </th>

                <th class="px-4 py-3 text-left">

                    Due Date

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

            @forelse($fees as $fee)
                <tr class="border-t">

                    <!-- TITLE -->

                    <td class="px-4 py-3">

                        <div class="font-medium">

                            {{ $fee->title }}

                        </div>

                        <div class="text-xs text-gray-500 mt-1 max-w-[250px] truncate">

                            {{ $fee->description }}

                        </div>

                    </td>


                    <!-- FEE TYPE -->

                    <td class="px-4 py-3">

                        @switch($fee->fee_type)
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
                                {{ ucfirst($fee->fee_type) }}
                        @endswitch

                    </td>


                    <!-- AMOUNT -->

                    <td class="px-4 py-3">

                        ₱{{ number_format($fee->amount, 2) }}

                    </td>


                    <!-- DUE DATE -->

                    <td class="px-4 py-3">

                        {{ $fee->due_date ? $fee->due_date->format('F d, Y') : 'No due date' }}

                    </td>


                    <!-- ARCHIVED AT -->

                    <td class="px-4 py-3">

                        {{ $fee->updated_at->format('F d, Y h:i A') }}

                    </td>


                    <!-- ACTIONS -->

                    <td class="px-4 py-3">

                        <div class="flex justify-center gap-2">

                            <!-- RESTORE -->

                            <form action="{{ route('admin.fees.record.restore', $fee) }}" method="POST">

                                @csrf

                                @method('PATCH')

                                <button type="submit"
                                    class="px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700">

                                    Restore

                                </button>

                            </form>


                            <!-- PERMANENT DELETE -->

                            <form action="{{ route('admin.fees.record.forceDelete', $fee) }}" method="POST"
                                onsubmit="return confirm('This will permanently delete this fee and cannot be undone. Continue?')">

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

                            No archived fees found.

                        </td>

                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>
