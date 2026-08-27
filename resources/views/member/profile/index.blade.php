@extends('layouts.member')

@section('title', 'My Profile')

@section('content')

    <div class="mx-auto flex h-auto min-h-[calc(100vh-120px)] max-w-7xl flex-col">

        <!-- PAGE HEADER -->
        <div class="mb-4 shrink-0 sm:mb-6">

            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">

                My Profile

            </h1>


            <div class="mt-1 flex items-center gap-2 text-xs text-gray-500 sm:text-sm">

                <a href="{{ route('forums.index') }}" class="hover:text-[#123f5e] hover:underline transition">

                    Home

                </a>

                <span>
                    &gt;
                </span>

                <span class="font-medium text-[#123f5e]">

                    My Profile

                </span>

            </div>

        </div>


        <!-- CONTENT -->
        <div class="min-h-0 flex-1 overflow-y-auto pr-0 sm:pr-2">

            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:gap-4">

                <!-- LEFT -->
                <div class="flex min-w-0 flex-1 flex-col gap-4">

                    @include('member.profile.partials.personal-information')

                    @include('member.profile.partials.emergency-contact')

                </div>


                <!-- RIGHT -->
                <div class="flex w-full min-w-0 flex-col gap-4 lg:w-[340px] lg:shrink-0">

                    @include('member.profile.partials.membership-overview')

                    @include('member.profile.partials.qr-code')

                </div>

            </div>

        </div>

    </div>

@endsection
