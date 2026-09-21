<div class="overflow-x-auto max-h-[60vh] overflow-y-auto">

    <table class="w-full text-sm border border-gray-200">

        <thead class="bg-gray-100">

            <tr>

                <th class="px-4 py-3 text-left">

                    Event Title

                </th>

                <th class="px-4 py-3 text-left">

                    Event Date

                </th>

                <th class="px-4 py-3 text-left">

                    Status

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

            @forelse($events as $event)
                <tr class="border-t">

                    <td class="px-4 py-3">

                        {{ $event->title }}

                    </td>

                    <td class="px-4 py-3">

                        {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}

                    </td>

                    <td class="px-4 py-3">

                        {{ ucfirst($event->event_status) }}

                    </td>

                    <td class="px-4 py-3">

                        {{ $event->deleted_at->format('F d, Y h:i A') }}

                    </td>

                    <td class="px-4 py-3">

                        <div class="flex justify-center gap-2">

                            <form action="{{ route('admin.events.restore', $event->id) }}" method="POST">

                                @csrf

                                @method('PATCH')

                                <button class="px-3 py-1 bg-blue-600 text-white rounded text-xs">

                                    Restore

                                </button>

                            </form>

                            <form action="{{ route('admin.events.forceDelete', $event->id) }}" method="POST"
                                onsubmit="return confirm('This will permanently delete this event. Continue?')">

                                @csrf

                                @method('DELETE')

                                <button class="px-3 py-1 bg-red-600 text-white rounded text-xs">

                                    Permanently Delete

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5" class="text-center py-8 text-gray-500">

                        No archived events found.

                    </td>

                </tr>
            @endforelse

        </tbody>

    </table>

</div>
