<div class="overflow-x-auto max-h-[60vh] overflow-y-auto">

    <table class="w-full text-sm border border-gray-200">

        <thead class="bg-gray-100">

            <tr>

                <th class="px-4 py-3 text-left">Name</th>

                <th class="px-4 py-3 text-left">Student Number</th>

                <th class="px-4 py-3 text-left">Role</th>

                <th class="px-4 py-3 text-left">Archived At</th>

                <th class="px-4 py-3 text-center">Actions</th>

            </tr>

        </thead>

        <tbody>

            @forelse($members as $member)
                <tr class="border-t">

                    <td class="px-4 py-3">

                        {{ $member->first_name }}
                        {{ $member->last_name }}

                    </td>

                    <td class="px-4 py-3">

                        {{ $member->student_number }}

                    </td>

                    <td class="px-4 py-3">

                        {{ ucfirst($member->user->role) }}

                    </td>

                    <td class="px-4 py-3">

                        {{ $member->deleted_at->format('F d, Y h:i A') }}

                    </td>

                    <td class="px-4 py-3">

                        <div class="flex justify-center gap-2">

                            <form action="{{ route('admin.members.restore', $member->id) }}" method="POST">

                                @csrf

                                @method('PATCH')

                                <button class="px-3 py-1 bg-blue-600 text-white rounded text-xs">

                                    Restore

                                </button>

                            </form>

                            <form action="{{ route('admin.members.forceDelete', $member->id) }}" method="POST"
                                onsubmit="return confirm('This will permanently delete this member. Continue?')">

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

                        No archived members found.

                    </td>

                </tr>
            @endforelse

        </tbody>

    </table>

</div>
