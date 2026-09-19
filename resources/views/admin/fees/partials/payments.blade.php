{{-- ========================================================= --}}
{{-- PAYMENT RECORDS SECTION --}}
{{-- ========================================================= --}}

@php
    use Illuminate\Support\Facades\Storage;

    $tab = request('tab', 'payments');

    /*
    |--------------------------------------------------------------------------
    | Determine Whether Payment Filters Are Currently Applied
    |--------------------------------------------------------------------------
    |
    | These values come from the URL after Apply Filters has been submitted.
    | They therefore represent the currently applied state.
    |
    */

    $hasPaymentFilters =
        request()->filled('payment_search') ||
        request()->filled('payment_year') ||
        request()->filled('payment_section') ||
        request()->filled('payment_type') ||
        request()->filled('payment_method') ||
        request()->filled('payment_amount_min') ||
        request()->filled('payment_amount_max') ||
        request()->filled('payment_status') ||
        request()->filled('payment_date_from') ||
        request()->filled('payment_date_to');

    $paymentYear = request('payment_year', '');
    $paymentSection = request('payment_section', '');
    $paymentType = request('payment_type', '');
    $paymentMethod = request('payment_method', '');
    $paymentStatus = request('payment_status', '');
    $paymentSort = request('payment_sort', 'latest');
    $paymentAmountMin = request('payment_amount_min', '');
    $paymentAmountMax = request('payment_amount_max', '');
    $paymentDateFrom = request('payment_date_from', '');
    $paymentDateTo = request('payment_date_to', '');
    $paymentSearch = request('payment_search', '');
@endphp

<div class="bg-white rounded-xl shadow border h-full flex flex-col overflow-hidden">

    <!-- ===================================================== -->
    <!-- TABS -->
    <!-- ===================================================== -->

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


    <!-- ===================================================== -->
    <!-- HEADER -->
    <!-- ===================================================== -->

    <div class="p-4 border-b flex-shrink-0">

        <h2 class="font-semibold text-sm text-gray-800">

            Payment Records

        </h2>

        <p class="text-xs text-gray-500 mt-1">

            Review and manage all submitted membership payments.

        </p>

    </div>


    <!-- ===================================================== -->
    <!-- FILTERS -->
    <!-- ===================================================== -->

    <div class="p-4 border-b flex-shrink-0">

        <form method="GET" action="{{ route('admin.fees.index') }}" id="paymentFilterForm">

            <input type="hidden" name="tab" value="payments">


            <!-- ================================================= -->
            <!-- FIRST ROW -->
            <!-- ================================================= -->

            <div class="flex flex-wrap items-center gap-3">

                <!-- SEARCH -->

                <div class="relative">

                    <img src="{{ asset('Images/event-mngt-imgs/search (1).png') }}" alt="Search"
                        class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 object-contain">

                    <input type="text" name="payment_search" value="{{ $paymentSearch }}"
                        placeholder="Search member or fee title..."
                        class="h-10 w-64 border border-gray-300 rounded-lg pl-11 pr-4 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                </div>


                <!-- YEAR -->

                <select name="payment_year" id="paymentYearFilter"
                    class="h-10 w-36 border border-gray-300 rounded-lg px-3 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                    <option value="">
                        All Years
                    </option>

                    <option value="1st Year" {{ $paymentYear === '1st Year' ? 'selected' : '' }}>
                        1st Year
                    </option>

                    <option value="2nd Year" {{ $paymentYear === '2nd Year' ? 'selected' : '' }}>
                        2nd Year
                    </option>

                    <option value="3rd Year" {{ $paymentYear === '3rd Year' ? 'selected' : '' }}>
                        3rd Year
                    </option>

                    <option value="4th Year" {{ $paymentYear === '4th Year' ? 'selected' : '' }}>
                        4th Year
                    </option>

                </select>


                <!-- SECTION -->

                <select name="payment_section" id="paymentSectionFilter"
                    class="h-10 w-36 border border-gray-300 rounded-lg px-3 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                    <option value="">
                        All Sections
                    </option>

                    @foreach ($paymentSections ?? [] as $section)
                        <option value="{{ $section }}" {{ $paymentSection === $section ? 'selected' : '' }}>

                            Section {{ $section }}

                        </option>
                    @endforeach

                </select>


                <!-- FEE TYPE -->

                <select name="payment_type" id="paymentTypeFilter"
                    class="h-10 w-40 border border-gray-300 rounded-lg px-3 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                    <option value="">
                        All Types
                    </option>

                    @foreach ($paymentTypes ?? [] as $type)
                        @php
                            $typeLabel = match ($type) {
                                'membership' => 'Membership Fee',
                                'event' => 'Event Fee',
                                'merchandise' => 'Merchandise Fee',
                                default => ucwords(str_replace('_', ' ', $type)),
                            };
                        @endphp

                        <option value="{{ $type }}" {{ $paymentType === $type ? 'selected' : '' }}>

                            {{ $typeLabel }}

                        </option>
                    @endforeach

                </select>


                <!-- PAYMENT METHOD -->

                <select name="payment_method" id="paymentMethodFilter"
                    class="h-10 w-40 border border-gray-300 rounded-lg px-3 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                    <option value="">
                        All Payment Methods
                    </option>

                    <option value="online" {{ $paymentMethod === 'online' ? 'selected' : '' }}>
                        Online
                    </option>

                    <option value="cash" {{ $paymentMethod === 'cash' ? 'selected' : '' }}>
                        Cash
                    </option>

                </select>


                <!-- STATUS -->

                <select name="payment_status" id="paymentStatusFilter"
                    class="h-10 w-36 border border-gray-300 rounded-lg px-3 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                    <option value="">
                        All Status
                    </option>

                    @foreach ($paymentStatuses ?? [] as $status)
                        @php
                            $statusLabel = match ($status) {
                                'pending' => 'Pending',
                                'approved' => 'Verified',
                                'rejected' => 'Rejected',
                                default => ucfirst(str_replace('_', ' ', $status)),
                            };
                        @endphp

                        <option value="{{ $status }}" {{ $paymentStatus === $status ? 'selected' : '' }}>

                            {{ $statusLabel }}

                        </option>
                    @endforeach

                </select>

            </div>


            <!-- ================================================= -->
            <!-- SECOND ROW -->
            <!-- ================================================= -->

            <div class="flex flex-wrap items-center gap-3 mt-3">

                <!-- MINIMUM AMOUNT -->

                <div class="relative">

                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm">
                        ₱
                    </span>

                    <input type="number" name="payment_amount_min" id="paymentAmountMin"
                        value="{{ $paymentAmountMin }}" min="0" max="99999.99" step="0.01"
                        placeholder="Min Amount"
                        class="h-10 w-36 border border-gray-300 rounded-lg pl-7 pr-3 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                </div>


                <!-- MAXIMUM AMOUNT -->

                <div class="relative">

                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm">
                        ₱
                    </span>

                    <input type="number" name="payment_amount_max" id="paymentAmountMax"
                        value="{{ $paymentAmountMax }}" min="0" max="99999.99" step="0.01"
                        placeholder="Max Amount"
                        class="h-10 w-36 border border-gray-300 rounded-lg pl-7 pr-3 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                </div>


                <!-- DATE FROM -->

                <div class="flex items-center gap-2">

                    <span class="text-xs text-gray-500 whitespace-nowrap">
                        Submitted:
                    </span>

                    <input type="date" name="payment_date_from" id="paymentDateFrom" value="{{ $paymentDateFrom }}"
                        max="2100-12-31" title="Submitted Date From"
                        class="h-10 w-40 border border-gray-300 rounded-lg px-3 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                </div>


                <!-- DATE TO -->

                <div class="flex items-center gap-2">

                    <span class="text-xs text-gray-500 whitespace-nowrap">
                        To
                    </span>

                    <input type="date" name="payment_date_to" id="paymentDateTo" value="{{ $paymentDateTo }}"
                        max="2100-12-31" title="Submitted Date To"
                        class="h-10 w-40 border border-gray-300 rounded-lg px-3 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                </div>


                <!-- SORT -->

                <select name="payment_sort" id="paymentSortFilter"
                    class="h-10 w-36 border border-gray-300 rounded-lg px-3 text-sm focus:outline-none focus:ring-1 focus:ring-[#123f5e]">

                    <option value="latest" {{ $paymentSort === 'latest' ? 'selected' : '' }}>
                        Newest
                    </option>

                    <option value="oldest" {{ $paymentSort === 'oldest' ? 'selected' : '' }}>
                        Oldest
                    </option>

                    <option value="amount_desc" {{ $paymentSort === 'amount_desc' ? 'selected' : '' }}>
                        Amount High-Low
                    </option>

                    <option value="amount_asc" {{ $paymentSort === 'amount_asc' ? 'selected' : '' }}>
                        Amount Low-High
                    </option>

                </select>


                <!-- SPACER -->

                <div class="ml-auto"></div>


                <!-- APPLY / CLEAR -->

                <button type="submit" id="paymentFilterButton"
                    class="h-10 px-5 bg-[#123f5e] text-white rounded-lg text-sm transition hover:bg-[#0d3048]">

                    {{ $hasPaymentFilters ? 'Clear Filters' : 'Apply Filters' }}

                </button>


                <!-- GENERATE REPORT -->

                <button type="button" id="generatePaymentReportButton" onclick="generatePaymentReport()"
                    class="h-10 rounded-lg bg-green-600 px-5 text-sm text-white transition hover:bg-green-700">

                    Generate Report

                </button>


                <!-- ARCHIVED PAYMENTS -->

                <button type="button" onclick="openArchivedPaymentsModal()"
                    class="h-10 px-4 bg-gray-100 text-gray-700 rounded-lg text-sm flex items-center justify-center hover:bg-gray-200">

                    Archived Payments

                </button>

            </div>

        </form>

    </div>


    <!-- ===================================================== -->
    <!-- TABLE -->
    <!-- ===================================================== -->

    <div class="flex-1 p-4 overflow-hidden">

        <div class="h-[400px] border border-[#133A50] rounded-xl overflow-hidden">

            <div class="h-full overflow-y-auto">

                <table class="w-full text-[12px]">

                    <thead class="sticky top-0 bg-white z-20">

                        <tr class="border-b border-[#133A50]">

                            <th class="px-4 py-3 text-left font-medium">
                                Member
                            </th>

                            <th class="px-4 py-3 text-left font-medium">
                                Fee Title
                            </th>

                            <th class="px-4 py-3 text-left font-medium">
                                Fee Type
                            </th>

                            <th class="px-4 py-3 text-left font-medium">
                                Amount
                            </th>

                            <th class="px-4 py-3 text-left font-medium">
                                Date Submitted
                            </th>

                            <th class="px-4 py-3 text-left font-medium">
                                Payment Method
                            </th>

                            <th class="px-4 py-3 text-left font-medium">
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($payments as $payment)
                            <tr class="border-b border-[#d6dde5] hover:bg-gray-50 h-[54px]">

                                <!-- MEMBER -->

                                <td class="px-4 py-3">

                                    <div class="font-medium text-[11px]">
                                        {{ $payment->user?->memberProfile?->last_name ?? '' }},
                                        {{ $payment->user?->memberProfile?->first_name ?? '' }}
                                    </div>

                                    <div class="text-[10px] text-gray-500">

                                        {{ $payment->user?->memberProfile?->student_number ?? 'N/A' }}

                                    </div>

                                </td>

                                <!-- FEE TITLE -->

                                <td class="px-4 py-3">

                                    <div class="font-medium text-[11px]">
                                        {{ $payment->payment_title ?? 'N/A' }}
                                    </div>

                                </td>


                                <!-- TYPE -->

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
                                            {{ ucfirst(str_replace('_', ' ', $payment->fee_type)) }}
                                    @endswitch

                                </td>


                                <!-- AMOUNT -->

                                <td class="px-4 py-3">

                                    ₱{{ number_format($payment->amount, 2) }}

                                </td>


                                <!-- DATE -->

                                <td class="px-4 py-3">

                                    {{ $payment->created_at->format('F d, Y') }}

                                </td>

                                <!-- PAYMENT METHOD -->

                                <td class="px-4 py-3">

                                    {{ $payment->payment_method ? ucfirst($payment->payment_method) : 'N/A' }}

                                </td>


                                <!-- STATUS -->

                                <td class="px-4 py-3">

                                    @if ($payment->payment_status === 'pending')
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-yellow-100 text-yellow-700">

                                            Pending

                                        </span>
                                    @elseif ($payment->payment_status === 'approved')
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-green-100 text-green-700">

                                            Verified

                                        </span>
                                    @elseif ($payment->payment_status === 'rejected')
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-red-100 text-red-700">

                                            Rejected

                                        </span>
                                    @else
                                        <span class="px-2 py-[2px] text-[10px] rounded bg-gray-100 text-gray-700">

                                            {{ ucfirst(str_replace('_', ' ', $payment->payment_status)) }}

                                        </span>
                                    @endif

                                </td>


                                <!-- ACTIONS -->

                                <td class="px-4 py-3">

                                    <div class="flex items-center justify-center gap-4">

                                        @php

                                            $proofUrl = null;

                                            if ($payment->proof_of_payment) {
                                                $proofUrl = Storage::disk(config('filesystems.default'))->url(
                                                    $payment->proof_of_payment,
                                                );
                                            }

                                            $corUrl = null;

                                            if ($payment->cor_document) {
                                                $corUrl = Storage::disk(config('filesystems.default'))->url(
                                                    $payment->cor_document,
                                                );
                                            }

                                        @endphp


                                        <!-- VIEW DETAILS -->

                                        <button type="button" title="View Details" aria-label="View Details"
                                            onclick='openPaymentModal(
                                                @json($payment->id),
                                                    @json(
                                                        ($payment->user?->memberProfile?->last_name ?? 'Unknown') .
                                                            ', ' .
                                                            ($payment->user?->memberProfile?->first_name ?? '')),
                                                    @json($payment->fee_type),
                                                    @json($payment->payment_title),
                                                    @json($payment->amount),
                                                    @json($payment->payment_method),
                                                    @json($payment->reference_number),
                                                    @json($payment->created_at ? $payment->created_at->format('M d, Y h:i A') : ''),
                                                    @json($payment->approved_at ? $payment->approved_at->format('M d, Y h:i A') : ''),
                                                    @json($payment->approver?->username ?? ''),
                                                    @json($proofUrl),
                                                    @json($corUrl))'
                                            class="h-8 px-3 border border-[#133A50] rounded-lg text-[11px] hover:bg-gray-50 transition">

                                            View

                                        </button>


                                        <!-- ARCHIVE RECORD -->

                                        @if ($payment->payment_status !== 'approved')
                                            <form action="{{ route('admin.fees.destroy', $payment) }}" method="POST"
                                                onsubmit="return confirm('Archive this payment record?')">

                                                @csrf

                                                @method('DELETE')

                                                <button type="submit" title="Archive Payment"
                                                    aria-label="Archive Payment"
                                                    class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-red-50 transition">

                                                    <img src="{{ asset('Images/member-mngt-imgs/Archive.png') }}"
                                                        alt="Archive Payment" class="w-5 h-5 object-contain">

                                                </button>

                                            </form>
                                        @else
                                            <!-- ARCHIVE DISABLED FOR APPROVED PAYMENTS -->

                                            <button type="button" title="Archive Payment"
                                                aria-label="Archive Payment" disabled
                                                class="w-8 h-8 flex items-center justify-center rounded-lg cursor-not-allowed">

                                                <img src="{{ asset('Images/member-mngt-imgs/Archive.png') }}"
                                                    alt="Archive Payment" class="w-5 h-5 object-contain opacity-40">

                                            </button>
                                        @endif

                                    </div>

                                </td>

                            </tr>

                            @empty

                                <tr>

                                    <td colspan="8" class="py-10 text-center text-gray-500">

                                        No payment records found.

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        @include('admin.fees.modals.archived-payments-modal')

        <!-- ===================================================== -->
        <!-- JAVASCRIPT -->
        <!-- ===================================================== -->

        <script>
            /*
                                                                                                                                                |--------------------------------------------------------------------------
                                                                                                                                                | Archived Payments Modal
                                                                                                                                                |--------------------------------------------------------------------------
                                                                                                                                                */

            function openArchivedPaymentsModal() {

                const modal =
                    document.getElementById('archivedPaymentsModal');

                const content =
                    document.getElementById('archivedPaymentsContent');


                if (!modal || !content) {
                    return;
                }


                modal.classList.remove('hidden');


                content.innerHTML = `
        <div class="text-center text-gray-500 py-10">
            Loading...
        </div>
    `;


                fetch("{{ route('admin.fees.payments.archived') }}")

                    .then(response => {

                        if (!response.ok) {
                            throw new Error(
                                'Failed to load archived payments.'
                            );
                        }

                        return response.text();

                    })

                    .then(html => {

                        content.innerHTML = html;

                    })

                    .catch(error => {

                        console.error(error);

                        content.innerHTML = `
                <div class="text-center text-red-500 py-10">
                    Failed to load archived payments.
                </div>
            `;

                    });

            }


            function closeArchivedPaymentsModal() {

                const modal =
                    document.getElementById('archivedPaymentsModal');


                if (!modal) {
                    return;
                }


                modal.classList.add('hidden');

            }


            /*
            |--------------------------------------------------------------------------
            | Close Archived Payments Modal When Clicking Outside
            |--------------------------------------------------------------------------
            */

            document.addEventListener(
                'click',
                function(event) {

                    const modal =
                        document.getElementById('archivedPaymentsModal');


                    if (!modal) {
                        return;
                    }


                    if (
                        event.target === modal
                    ) {

                        closeArchivedPaymentsModal();

                    }

                }
            );

            /*
                                        |--------------------------------------------------------------------------
                                        | Payment Filter State
                                        |--------------------------------------------------------------------------
                                        |
                                        | The URL represents the LAST APPLIED filter state.
                                        |
                                        | If the user changes controls without pressing Apply Filters,
                                        | the URL does not change. Therefore Generate Report continues
                                        | using the last applied filters.
                                        |
                                        */

            const paymentFilterForm =
                document.getElementById('paymentFilterForm');

            const paymentFilterButton =
                document.getElementById('paymentFilterButton');

            const generatePaymentReportButton =
                document.getElementById('generatePaymentReportButton');


            /*
            |--------------------------------------------------------------------------
            | Track Whether Current Controls Have Been Changed
            |--------------------------------------------------------------------------
            */

            let paymentFiltersDirty = false;


            /*
            |--------------------------------------------------------------------------
            | Get Payment Controls
            |--------------------------------------------------------------------------
            */

            function getPaymentFilterControls() {

                return paymentFilterForm.querySelectorAll(
                    'input:not([type="hidden"]), select'
                );

            }


            /*
            |--------------------------------------------------------------------------
            | Mark Filters As Changed
            |--------------------------------------------------------------------------
            */

            function markPaymentFiltersDirty() {

                paymentFiltersDirty = true;

                paymentFilterButton.textContent =
                    'Apply Filters';

            }


            /*
            |--------------------------------------------------------------------------
            | Watch Filter Changes
            |--------------------------------------------------------------------------
            */

            getPaymentFilterControls().forEach(control => {

                control.addEventListener(
                    'input',
                    markPaymentFiltersDirty
                );

                control.addEventListener(
                    'change',
                    markPaymentFiltersDirty
                );

            });


            /*
            |--------------------------------------------------------------------------
            | Apply / Clear Filters
            |--------------------------------------------------------------------------
            */

            paymentFilterForm.addEventListener(
                'submit',
                function(event) {

                    /*
                    |--------------------------------------------------------------------------
                    | If Filters Are Currently Applied And The User Has Not
                    | Changed Anything, Treat The Button As CLEAR.
                    |--------------------------------------------------------------------------
                    */

                    if (
                        !paymentFiltersDirty &&
                        paymentFilterButton.textContent.trim() ===
                        'Clear Filters'
                    ) {

                        event.preventDefault();

                        window.location.href =
                            "{{ route('admin.fees.index', ['tab' => 'payments']) }}";

                        return;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Otherwise Apply The Current Filter Values
                    |--------------------------------------------------------------------------
                    */

                    paymentFiltersDirty = false;

                }
            );


            /*
            |--------------------------------------------------------------------------
            | Generate Report
            |--------------------------------------------------------------------------
            |
            | IMPORTANT:
            |
            | This does NOT read the current filter controls.
            |
            | It reads the current URL, which represents the last
            | successfully applied filters.
            |
            */

            function generatePaymentReport() {

                const currentUrl =
                    new URL(
                        window.location.href
                    );

                const reportUrl =
                    new URL(
                        "{{ route('admin.fees.reports.generate') }}",
                        window.location.origin
                    );


                /*
                |--------------------------------------------------------------------------
                | Report Type
                |--------------------------------------------------------------------------
                */

                reportUrl.searchParams.set(
                    'report_type',
                    'payments'
                );


                /*
                |--------------------------------------------------------------------------
                | Copy ONLY Applied Payment Filters
                |--------------------------------------------------------------------------
                */

                const paymentParameters = [

                    'payment_search',

                    'payment_year',

                    'payment_section',

                    'payment_type',

                    'payment_method',

                    'payment_amount_min',

                    'payment_amount_max',

                    'payment_status',

                    'payment_date_from',

                    'payment_date_to',

                    'payment_sort',

                ];


                paymentParameters.forEach(parameter => {

                    const value =
                        currentUrl.searchParams.get(
                            parameter
                        );

                    if (
                        value !== null &&
                        value !== ''
                    ) {

                        reportUrl.searchParams.set(
                            parameter,
                            value
                        );

                    }

                });


                /*
                |--------------------------------------------------------------------------
                | Open Report In New Tab
                |--------------------------------------------------------------------------
                */

                window.open(
                    reportUrl.toString(),
                    '_blank'
                );

            }


            /*
            |--------------------------------------------------------------------------
            | Keep Existing Menu Functionality
            |--------------------------------------------------------------------------
            */

            function toggleMenu(id) {

                const menu =
                    document.getElementById(
                        'menu-' + id
                    );

                if (!menu) {
                    return;
                }

                document
                    .querySelectorAll('[id^="menu-"]')
                    .forEach(item => {

                        if (item !== menu) {

                            item.classList.add(
                                'hidden'
                            );

                        }

                    });

                menu.classList.toggle(
                    'hidden'
                );

            }


            /*
            |--------------------------------------------------------------------------
            | Close Menus When Clicking Outside
            |--------------------------------------------------------------------------
            */

            document.addEventListener(
                'click',
                function(event) {

                    if (
                        !event.target.closest('.relative')
                    ) {

                        document
                            .querySelectorAll('[id^="menu-"]')
                            .forEach(menu => {

                                menu.classList.add(
                                    'hidden'
                                );

                            });

                    }

                }
            );
        </script>

    </div>
