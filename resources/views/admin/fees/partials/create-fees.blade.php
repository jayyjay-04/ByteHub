<div class="bg-white rounded-xl shadow border h-full flex flex-col overflow-hidden">

    @php
        $tab = request('tab', 'fees');
    @endphp

    <!-- TABS -->

    <div class="border-b flex-shrink-0">

        <div class="flex items-center">

            <a href="{{ route('admin.fees.index', ['tab' => 'fees']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'fees' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]' }}">

                Create Fee

            </a>

            <a href="{{ route('admin.fees.index', ['tab' => 'payments']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'payments' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]' }}">

                Fee Payments

            </a>

            <a href="{{ route('admin.fees.index', ['tab' => 'expenses']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'expenses' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]' }}">

                Expenses

            </a>

            <a href="{{ route('admin.fees.index', ['tab' => 'qr']) }}"
                class="px-5 py-3 text-sm font-medium
                {{ $tab == 'qr' ? 'border-b-2 border-[#123f5e] text-[#123f5e]' : 'text-gray-500 hover:text-[#123f5e]' }}">

                Change Payment QR

            </a>

        </div>

    </div>

    <!-- HEADER -->

    <div class="p-4 border-b flex items-center justify-between">

        <div>

            <h2 class="font-semibold text-sm text-gray-800">

                Fee Management

            </h2>

            <p class="text-xs text-gray-500 mt-1">

                Create and manage fee cards displayed to members.

            </p>

        </div>

    </div>

    <!-- FILTERS -->

    <div class="p-4 border-b">

        <div class="flex flex-wrap items-center justify-between gap-4">

            <!-- FILTER FORM -->

            <form method="GET" action="{{ route('admin.fees.index') }}">

                <input type="hidden" name="tab" value="fees">

                <div class="flex flex-wrap items-center gap-3">

                    <div class="relative">

                        <img src="{{ asset('Images/event-mngt-imgs/search (1).png') }}" alt="Search"
                            class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 object-contain">

                        <input type="text" name="fee_search" value="{{ request('fee_search') }}"
                            placeholder="Search fee..." class="h-10 w-64 rounded-lg border pl-11 pr-4 text-sm">

                    </div>

                    <select name="fee_type" class="h-10 w-44 border rounded-lg px-3 text-sm">

                        <option value="">
                            All Types
                        </option>

                        <option value="membership" {{ request('fee_type') == 'membership' ? 'selected' : '' }}>
                            Membership Fee
                        </option>

                        <option value="event" {{ request('fee_type') == 'event' ? 'selected' : '' }}>
                            Event Fee
                        </option>

                        <option value="merchandise" {{ request('fee_type') == 'merchandise' ? 'selected' : '' }}>
                            Merchandise Fee
                        </option>

                    </select>

                    <select name="fee_status" class="h-10 w-40 border rounded-lg px-3 text-sm">

                        <option value="">
                            All Status
                        </option>

                        <option value="open" {{ request('fee_status') == 'open' ? 'selected' : '' }}>
                            Open
                        </option>

                        <option value="closed" {{ request('fee_status') == 'closed' ? 'selected' : '' }}>
                            Closed
                        </option>

                    </select>

                    <button type="submit"
                        class="h-10 px-5 bg-[#123f5e] hover:bg-[#0e334d] text-white rounded-lg text-sm">

                        Apply

                    </button>

                </div>

            </form>

            <!-- RIGHT SIDE BUTTONS -->

            <div class="flex items-center gap-3 shrink-0">

                <button type="button" onclick="openArchivedFeesModal()"
                    class="h-10 px-4 bg-gray-100 text-gray-700 rounded-lg text-sm flex items-center justify-center hover:bg-gray-200">

                    Archived Fees

                </button>

                <button type="button" onclick="openCreateFeeModal()"
                    class="h-10 px-5 bg-[#123f5e] hover:bg-[#0e334d] text-white rounded-lg text-sm flex items-center justify-center">

                    + Create Fee

                </button>

            </div>

        </div>

    </div>

    <!-- TABLE -->

    <div class="flex-1 p-4 overflow-hidden">

        <div class="h-[400px] border border-[#133A50] rounded-xl overflow-hidden">

            <div class="h-full overflow-y-auto">

                <table class="w-full text-[12px]">

                    <thead class="sticky top-0 bg-white">

                        <tr class="border-b border-[#133A50]">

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

                                Status

                            </th>

                            <th class="px-4 py-3 text-center">

                                Actions

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($fees as $fee)
                            <tr class="border-b border-[#d6dde5] hover:bg-gray-50 h-[54px]">

                                <!-- TITLE -->

                                <td class="px-4 py-3">

                                    <div class="font-medium text-[11px]">

                                        {{ $fee->title }}

                                    </div>

                                    <div class="text-[10px] text-gray-500 truncate max-w-[250px]">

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

                                    {{ $fee->due_date->format('F d, Y') }}

                                </td>

                                <!-- STATUS -->

                                <td class="px-4 py-3">

                                    @if ($fee->status == 'open')
                                        <span class="px-2 py-[2px] rounded bg-green-100 text-green-700 text-[10px]">

                                            Open

                                        </span>
                                    @else
                                        <span class="px-2 py-[2px] rounded bg-red-100 text-red-700 text-[10px]">

                                            Closed

                                        </span>
                                    @endif

                                </td>

                                <!-- ACTIONS -->

                                <td class="px-4 py-3">

                                    <div class="flex items-center justify-center gap-4">

                                        @if (($fee->record_type ?? 'fee') === 'event')

                                            <!-- VIEW EVENT FEE DETAILS -->

                                            <button type="button" title="View Details" aria-label="View Details"
                                                onclick="openViewFeeModal(
            @js($fee->title),
            @js($fee->description),
            'Event',
            '₱{{ number_format($fee->amount, 2) }}',
            '{{ $fee->due_date->format('F d, Y') }}',
            '{{ ucfirst($fee->status) }}',
            '{{ $fee->created_at->format('F d, Y') }}',
            @js(optional(optional($fee->creator)->memberProfile)->first_name ?? 'Unknown'),
            @js(ucfirst(optional($fee->creator)->role ?? 'Unknown'))
        )"
                                                class="w-8 h-8 rounded-lg hover:bg-gray-100 transition flex items-center justify-center">

                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#123f5e]"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">

                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />

                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />

                                                </svg>

                                            </button>
                                        @else
                                            <!-- existing regular Fee View / Edit / Archive buttons -->

                                        @endif
                                        <!-- VIEW FEE -->

                                        <button type="button" title="View Details" aria-label="View Details"
                                            onclick="openViewFeeModal(
                            @js($fee->title),
                            @js($fee->description),
                            @js(ucfirst($fee->fee_type)),
                            '₱{{ number_format($fee->amount, 2) }}',
                            '{{ $fee->due_date->format('F d, Y') }}',
                            '{{ ucfirst($fee->status) }}',
                            '{{ $fee->created_at->format('F d, Y') }}',
                            @js(optional(optional($fee->creator)->memberProfile)->first_name ?? 'Unknown'),
                            @js(ucfirst(optional($fee->creator)->role ?? 'Unknown'))
                        )"
                                            class="w-8 h-8 rounded-lg hover:bg-gray-100 transition flex items-center justify-center">

                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#123f5e]"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542-7z" />

                                            </svg>

                                        </button>

                                        <!-- EDIT FEE -->

                                        <button type="button" title="Edit Fee" aria-label="Edit Fee"
                                            onclick="openEditFeeModal(
                            {{ $fee->id }},
                            @js($fee->title),
                            @js($fee->description),
                            @js($fee->fee_type),
                            {{ $fee->amount }},
                            '{{ $fee->due_date->format('Y-m-d') }}',
                            '{{ $fee->status }}'
                        )"
                                            class="w-8 h-8 rounded-lg hover:bg-gray-100 transition flex items-center justify-center">

                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.586-9.414a2 2 0 112.828 2.828L12 14l-4 1 1-4 8.414-8.414z" />

                                            </svg>

                                        </button>

                                        <!-- ARCHIVE FEE -->

                                        <form action="{{ route('admin.fees.record.archive', $fee) }}" method="POST"
                                            onsubmit="return confirm('Archive this fee?')">

                                            @csrf

                                            @method('PATCH')

                                            <button type="submit" title="Archive Fee" aria-label="Archive Fee"
                                                class="w-8 h-8 rounded-lg hover:bg-gray-100 transition flex items-center justify-center">

                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">

                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M20 7l-1.293 9.05A2 2 0 0116.726 18H7.274a2 2 0 01-1.981-1.95L4 7m16 0H4m16 0l-1-3H5L4 7" />

                                                </svg>

                                            </button>

                                        </form>
                        @endif

            </div>

            </td>

            </tr>

            @empty

                <tr>

                    <td colspan="6" class="py-20 text-center text-gray-400">

                        No fee records found.

                    </td>

                </tr>
                @endforelse

                </tbody>

                </table>

            </div>

        </div>

    </div>

    </div>

    <!-- ARCHIVED FEES MODAL -->

    <div id="archivedFeesModal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">

        <div class="bg-white rounded-xl shadow-xl w-[1050px] max-h-[80vh] overflow-hidden">

            <!-- MODAL HEADER -->

            <div class="flex justify-between items-center px-6 py-4 border-b">

                <div>

                    <h2 class="text-xl font-bold">

                        Archived Fees

                    </h2>

                    <p class="text-sm text-gray-500 mt-1">

                        View and manage archived fee records.

                    </p>

                </div>

                <button type="button" onclick="closeArchivedFeesModal()" class="text-gray-500 hover:text-black text-xl">

                    ×

                </button>

            </div>

            <!-- MODAL CONTENT -->

            <div id="archivedFeesContent" class="p-6 overflow-y-auto max-h-[65vh]">

                Loading...

            </div>

        </div>

    </div>

    <script>
        function openArchivedFeesModal() {

            const modal =
                document.getElementById('archivedFeesModal');

            const content =
                document.getElementById('archivedFeesContent');

            modal.classList.remove('hidden');

            content.innerHTML = `
            <div class="py-10 text-center text-gray-500">

                Loading archived fees...

            </div>
        `;

            fetch("{{ route('admin.fees.archived') }}")
                .then(response => response.text())
                .then(html => {

                    content.innerHTML = html;

                })
                .catch(() => {

                    content.innerHTML = `
                    <div class="py-10 text-center text-red-500">

                        Failed to load archived fees.

                    </div>
                `;

                });

        }


        function closeArchivedFeesModal() {

            const modal =
                document.getElementById('archivedFeesModal');

            modal.classList.add('hidden');

        }


        document
            .getElementById('archivedFeesModal')
            .addEventListener('click', function(event) {

                if (event.target === this) {

                    closeArchivedFeesModal();

                }

            });
    </script>

    <script>
        function toggleFeeMenu(id) {

            const menu =
                document.getElementById('fee-menu-' + id);

            document
                .querySelectorAll('[id^="fee-menu-"]')
                .forEach(item => {

                    if (item !== menu) {

                        item.classList.add('hidden');

                    }

                });

            menu.classList.toggle('hidden');

        }

        document.addEventListener('click', function(e) {

            if (!e.target.closest('.relative')) {

                document
                    .querySelectorAll('[id^="fee-menu-"]')
                    .forEach(item => {

                        item.classList.add('hidden');

                    });

            }

        });
    </script>

    <script>
        function openEditFeeModal(
            id,
            title,
            description,
            feeType,
            amount,
            dueDate,
            status
        ) {

            document
                .getElementById('editFeeForm')
                .action = '/admin/fees/record/' + id;

            document
                .getElementById('edit_title')
                .value = title;

            document
                .getElementById('edit_description')
                .value = description;

            document
                .getElementById('edit_fee_type')
                .value = feeType;

            document
                .getElementById('edit_amount')
                .value = amount;

            document
                .getElementById('edit_due_date')
                .value = dueDate;

            document
                .getElementById('edit_status')
                .value = status;

            document
                .getElementById('editFeeModal')
                .classList.remove('hidden');

            document
                .getElementById('editFeeModal')
                .classList.add('flex');

        }

        function closeEditFeeModal() {

            document
                .getElementById('editFeeModal')
                .classList.remove('flex');

            document
                .getElementById('editFeeModal')
                .classList.add('hidden');

        }
    </script>
