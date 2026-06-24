@extends('layouts.dashboard')

@section('page-title', 'Fee Management')

@section('content')

    <x-alert-error />

    <x-alert-success />

    <div class="space-y-3 ">

        {{-- Header --}}
        <div>
            <h1 class="text-3xl font-bold">
                Fee Management
            </h1>

            <p class="text-gray-500">
                Manage and monitor member fees, payments, and expenses.
            </p>
        </div>

        {{-- Statistics Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3">

            <div class="bg-white rounded-lg border p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                    <span class="text-green-600 text-lg">₱</span>
                </div>

                <div>
                    <p class="text-xs text-gray-500">
                        Total Collected
                    </p>

                    <h2 class="font-bold text-lg">
                        ₱{{ number_format($totalCollected, 2) }}
                    </h2>

                    <p class="text-xs text-gray-400">
                        This Year
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-lg border p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                    <span class="text-blue-600">⏱</span>
                </div>

                <div>
                    <p class="text-xs text-gray-500">
                        Pending Payments
                    </p>

                    <h2 class="font-bold text-lg">
                        {{ $pendingPayments }}
                    </h2>

                    <p class="text-xs text-gray-400">
                        Requires Verification
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-lg border p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                    <span class="text-green-600">✓</span>
                </div>

                <div>
                    <p class="text-xs text-gray-500">
                        Verified Payments
                    </p>

                    <h2 class="font-bold text-lg">
                        {{ $verifiedPayments }}
                    </h2>

                    <p class="text-xs text-gray-400">
                        This Year
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-lg border p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                    <span class="text-red-600">✕</span>
                </div>

                <div>
                    <p class="text-xs text-gray-500">
                        Rejected Payments
                    </p>

                    <h2 class="font-bold text-lg">
                        {{ $rejectedPayments }}
                    </h2>

                    <p class="text-xs text-gray-400">
                        This Year
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-lg border p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center">
                    <span class="text-purple-600">📄</span>
                </div>

                <div>
                    <p class="text-xs text-gray-500">
                        Total Expenses
                    </p>

                    <h2 class="font-bold text-lg">
                        ₱{{ number_format($totalExpenses, 2) }}
                    </h2>

                    <p class="text-xs text-gray-400">
                        This Year
                    </p>
                </div>
            </div>

        </div>

        {{-- ========================================================= --}}
        {{-- FEE PAYMENTS TAB --}}
        {{-- ========================================================= --}}

        @php
            $tab = request('tab', 'payments');
        @endphp

        @if ($tab == 'payments')
            @include('admin.fees.partials.payments')
        @elseif($tab == 'expenses')
            @include('admin.fees.partials.expenses')
        @elseif($tab == 'qr')
            @include('admin.fees.partials.change-payment-qr')
        @endif

        <script>
            function openPaymentModal(
                id,
                name,
                amount,
                status,
                date,
                image
            ) {

                document.getElementById('modalName').textContent = name;

                document.getElementById('modalAmount').textContent =
                    '₱' + parseFloat(amount).toFixed(2);

                document.getElementById('modalStatus').textContent = status;

                document.getElementById('modalDate').textContent = date;

                document.getElementById('modalProof').src = image;

                document.getElementById('approveForm').action =
                    '/admin/fees/' + id + '/approve';

                document.getElementById('rejectForm').action =
                    '/admin/fees/' + id + '/reject';

                document.getElementById('paymentModal')
                    .classList.remove('hidden');
            }

            function closePaymentModal() {
                document.getElementById('paymentModal')
                    .classList.add('hidden');
            }

            function openImagePreview() {
                const image =
                    document.getElementById('modalProof').src;

                document.getElementById('previewImage').src =
                    image;

                document.getElementById('imagePreviewModal')
                    .classList.remove('hidden');
            }

            function closeImagePreview() {
                document.getElementById('imagePreviewModal')
                    .classList.add('hidden');
            }
        </script>

        <script>
            function toggleMenu(id) {
                const menu = document.getElementById('menu-' + id);

                document.querySelectorAll('[id^="menu-"]').forEach(item => {

                    if (item !== menu) {
                        item.classList.add('hidden');
                    }

                });

                menu.classList.toggle('hidden');
            }

            document.addEventListener('click', function(event) {

                if (
                    !event.target.closest('.relative')
                ) {

                    document.querySelectorAll('[id^="menu-"]').forEach(menu => {

                        menu.classList.add('hidden');

                    });

                }

            });

            function openEditModal(
                id,
                amount,
                status,
                remarks
            ) {
                document.getElementById('editAmount').value =
                    amount;

                document.getElementById('editStatus').value =
                    status;

                document.getElementById('editRemarks').value =
                    remarks ?? '';

                document.getElementById('editForm').action =
                    '/admin/fees/' + id;

                document.getElementById('editModal')
                    .classList.remove('hidden');
            }

            function closeEditModal() {
                document.getElementById('editModal')
                    .classList.add('hidden');
            }
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const successAlert = document.getElementById('successAlert');

                if (successAlert) {

                    setTimeout(() => {

                        successAlert.style.transition = 'opacity 0.5s ease';

                        successAlert.style.opacity = '0';

                        setTimeout(() => {

                            successAlert.remove();

                        }, 500);

                    }, 5000);

                }

            });
        </script>

    @endsection
