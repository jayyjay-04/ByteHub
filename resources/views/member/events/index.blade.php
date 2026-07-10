@extends('layouts.member')

@section('title', 'Events')

@section('content')

    <div class="max-w-7xl mx-auto">

        <!-- Banner -->

        <div class="relative overflow-hidden rounded-2xl bg-[#123f5e] text-white mb-8 shadow-lg">

            <div class="absolute inset-0">

                <img src="{{ asset('Images/events-imgs/events-banner.png') }}" class="w-full h-full object-cover opacity-20">

            </div>

            <div class="relative px-8 py-6 flex flex-col lg:flex-row justify-between items-center">

                <!-- Left -->

                <div>

                    <div class="inline-flex items-center gap-2 bg-white/20 rounded-xl px-4 py-2 mb-6">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3M5 11h14" />

                        </svg>

                        {{ now()->format('F d, Y') }}

                    </div>

                    <h1 class="text-4xl font-bold">

                        Good Day,

                        {{ $memberProfile->fullName() }}

                    </h1>

                    <p class="mt-3 text-blue-100 max-w-xl">

                        Your gateway to upcoming activities, programs, and opportunities.

                    </p>

                </div>

                <!-- QR -->

                <div class="mt-8 lg:mt-0">

                    <div id="qrPreview" class="bg-white rounded-xl p-3 shadow-lg cursor-pointer hover:scale-105 transition">

                        @if ($memberProfile->qr_code_path)
                            <img src="{{ asset('storage/' . $memberProfile->qr_code_path) }}"
                                class="w-32 h-32 object-contain">
                        @else
                            <div class="w-32 h-32 flex items-center justify-center text-gray-400">

                                No QR

                            </div>
                        @endif

                        <p class="text-xs text-gray-700 text-center mt-2">

                            Member Qr

                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- QR Preview Modal -->

        <div id="qrModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center">

            <div class="relative bg-white rounded-2xl p-6">

                <button id="closeQrModal" class="absolute top-3 right-4 text-3xl text-red-500">

                    ×

                </button>

                <img src="{{ asset('storage/' . $memberProfile->qr_code_path) }}" class="w-96 h-96 object-contain">

                <p class="mt-4 text-center font-semibold text-lg">

                    {{ $memberProfile->fullName() }}

                </p>

                <p class="text-center text-gray-500">

                    Membership ID:
                    {{ $memberProfile->membership_id }}

                </p>

            </div>

        </div>

        <!-- Search -->

        <div class="mb-6">

            <form action="{{ route('member.events.index') }}" method="GET">

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search events..."
                    class="w-full border border-[#cfd9e5] rounded-xl px-5 py-3 shadow-sm">

            </form>

        </div>

        <!-- Status Tabs -->

        <div class="flex justify-center gap-4 mb-10">

            <a href="{{ route('member.events.index') }}"
                class="px-6 py-2 rounded-full transition

                {{ request('status') == null
                    ? 'bg-[#123f5e] text-white'
                    : 'bg-white border border-[#cfd9e5] hover:bg-[#123f5e] hover:text-white' }}">

                All

            </a>

            <a href="{{ route('member.events.index', ['status' => 'upcoming']) }}"
                class="px-6 py-2 rounded-full transition

                {{ request('status') == 'upcoming'
                    ? 'bg-[#123f5e] text-white'
                    : 'bg-white border border-[#cfd9e5] hover:bg-[#123f5e] hover:text-white' }}">

                Upcoming

            </a>

            <a href="{{ route('member.events.index', ['status' => 'present']) }}"
                class="px-6 py-2 rounded-full transition

                {{ request('status') == 'present'
                    ? 'bg-[#123f5e] text-white'
                    : 'bg-white border border-[#cfd9e5] hover:bg-[#123f5e] hover:text-white' }}">

                Present

            </a>

            <a href="{{ route('member.events.index', ['status' => 'finished']) }}"
                class="px-6 py-2 rounded-full transition

                {{ request('status') == 'finished'
                    ? 'bg-[#123f5e] text-white'
                    : 'bg-white border border-[#cfd9e5] hover:bg-[#123f5e] hover:text-white' }}">

                Finished

            </a>

        </div>

        <!-- Carousel -->

        @if ($events->count())
            @include('member.events.partials.event-carousel', [
                'posts' => $events,
            ])
        @else
            <div class="bg-white rounded-2xl border border-[#d9e2ec] p-20 text-center">

                <h2 class="text-2xl font-semibold text-gray-700">

                    No Events Available

                </h2>

                <p class="mt-3 text-gray-500">

                    There are currently no events under this category.

                </p>

            </div>
        @endif

    </div>

    @include('member.events.partials.event-details-modal')

    @include('member.events.partials.pre-register-modal')

    @push('scripts')
        @include('member.events.scripts.event-js')
    @endpush

@endsection
