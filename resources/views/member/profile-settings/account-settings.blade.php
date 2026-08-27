@extends('layouts.member')

@section('title', 'Account Settings')

@section('content')

    <div class="mx-auto flex h-auto min-h-[calc(100vh-120px)] max-w-7xl flex-col">

        <!-- PAGE TITLE -->
        <div class="mb-4 shrink-0 sm:mb-6">

            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl lg:text-4xl">
                Account Settings
            </h1>

            <div class="mt-2 flex items-center gap-2 text-xs text-gray-500 sm:text-sm">

                <a href="{{ route('forums.index') }}" class="hover:text-[#123f5e] hover:underline transition">

                    Home

                </a>

                <span>&gt;</span>

                <span class="text-[#123f5e]">
                    Account Settings
                </span>

            </div>

        </div>


        <!-- CONTENT -->
        <div class="flex min-h-0 flex-1 flex-col gap-4 sm:gap-6 lg:flex-row">

            <!-- LEFT NAVIGATION -->
            <aside class="w-full shrink-0 lg:w-72">

                @include('member.profile-settings.partials.navigation')

            </aside>


            <!-- RIGHT CONTENT -->
            <main class="min-w-0 flex-1 lg:overflow-y-auto lg:pr-2">

                @include('member.profile-settings.partials.tabs.personal-information')

                @include('member.profile-settings.partials.tabs.emergency-contact')

                @include('member.profile-settings.partials.tabs.password-security')

                @include('member.profile-settings.partials.tabs.about-bytehub')

            </main>

        </div>

    </div>


    @include('member.profile-settings.partials.components.save-modal')

    @include('member.profile-settings.partials.scripts')

@endsection
