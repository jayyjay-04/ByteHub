@extends('layouts.member')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Events')

@section('content')

    <div class="h-[calc(100vh-120px)] overflow-y-auto overflow-x-hidden pr-2 max-w-7xl mx-auto">

        <!-- Banner -->

        <div class="relative overflow-hidden rounded-2xl bg-[#123f5e] text-white mb-7 shadow-lg">

            <div class="absolute inset-0">

                <img src="{{ asset('Images/events-imgs/events-banner.png') }}" class="w-full h-full object-cover opacity-20">

            </div>

            <div class="relative px-7 py-5 flex justify-between items-center">

                <!-- LEFT -->

                <div>

                    <div class="inline-flex items-center gap-2 bg-white/20 rounded-lg px-4 py-2 mb-5">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3M5 11h14" />

                        </svg>

                        {{ now()->format('F d, Y') }}

                    </div>

                    <h1 class="text-[28px] font-bold">

                        Good Day,

                        {{ $memberProfile->fullName() }}

                    </h1>

                    <p class="mt-2 text-blue-100">

                        Your gateway to upcoming activities, programs, and opportunities.

                    </p>

                </div>

                <!-- QR -->

                <div>

                    <div id="qrPreview" class="bg-white rounded-xl p-3 shadow-lg cursor-pointer hover:scale-105 transition">

                        @if ($memberProfile->qr_code_path)
                            <img src="{{ Storage::disk(config('filesystems.default'))->url($memberProfile->qr_code_path) }}"
                                class="w-32 h-32 object-contain">
                        @else
                            <div class="w-32 h-32 flex items-center justify-center text-gray-400">

                                No QR

                            </div>
                        @endif

                        <p class="text-xs text-gray-700 text-center mt-2">

                            QR Code for attendance

                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- QR Modal -->

        <div id="qrModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center">

            <div class="relative bg-white rounded-2xl p-6">

                <button id="closeQrModal" class="absolute top-3 right-4 text-3xl text-red-500">

                    ×

                </button>

                @if ($memberProfile->qr_code_path)
                    <img src="{{ Storage::disk(config('filesystems.default'))->url($memberProfile->qr_code_path) }}"
                        class="w-96 h-96 object-contain">
                @endif

                <p class="mt-4 text-center font-semibold text-lg">

                    {{ $memberProfile->fullName() }}

                </p>

                <p class="text-center text-gray-500">

                    Membership ID:
                    {{ $memberProfile->membership_id }}

                </p>

            </div>

        </div>

        <!-- STATUS TABS -->

        <div class="flex justify-center mb-8">

            <div class="bg-white rounded-full shadow-md p-1 flex w-[460px]">

                <a href="{{ route('member.events.index', ['status' => 'upcoming']) }}"
                    class="flex-1 text-center py-2 rounded-full text-sm font-medium transition

                {{ request('status', 'upcoming') == 'upcoming'
                    ? 'text-[#123f5e] border-b-[3px] border-[#123f5e]'
                    : 'text-gray-400' }}">

                    Upcoming

                </a>

                <a href="{{ route('member.events.index', ['status' => 'present']) }}"
                    class="flex-1 text-center py-2 rounded-full text-sm font-medium transition

                {{ request('status') == 'present' ? 'text-[#123f5e] border-b-[3px] border-[#123f5e]' : 'text-gray-400' }}">

                    Present

                </a>

                <a href="{{ route('member.events.index', ['status' => 'finished']) }}"
                    class="flex-1 text-center py-2 rounded-full text-sm font-medium transition

                {{ request('status') == 'finished' ? 'text-[#123f5e] border-b-[3px] border-[#123f5e]' : 'text-gray-400' }}">

                    Finished

                </a>

            </div>

        </div>

        <!-- EVENTS -->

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

                    There are currently no events available.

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
