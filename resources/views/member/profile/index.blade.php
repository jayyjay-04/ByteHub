@extends('layouts.member')

@section('title', 'My Profile')

@section('content')

    <div class="max-w-7xl mx-auto h-[calc(100vh-120px)] flex flex-col">

        <!-- PAGE HEADER -->

        <div class="mb-6 shrink-0">

            <h1 class="text-3xl font-bold text-gray-900">

                My Profile

            </h1>

            <div class="flex items-center gap-2 mt-1 text-sm text-gray-500">

                <span>Home</span>

                <span>&gt;</span>

                <span class="text-[#123f5e] font-medium">

                    My Profile

                </span>

            </div>

        </div>

        <!-- SCROLLABLE CONTENT -->

        <div class="flex-1 overflow-y-auto pr-2">

            <div class="flex gap-4 items-start">

                <!-- LEFT -->

                <div class="flex-1 flex flex-col gap-4">

                    @include('member.profile.partials.personal-information')

                    @include('member.profile.partials.emergency-contact')

                </div>

                <!-- RIGHT -->

                <div class="w-[340px] shrink-0 flex flex-col gap-4">

                    @include('member.profile.partials.membership-overview')

                    @include('member.profile.partials.qr-code')

                </div>

            </div>

        </div>

    </div>

@endsection
