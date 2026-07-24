@extends('layouts.member')

@section('title', 'Account Settings')

@section('content')

    <div class="max-w-7xl mx-auto h-[calc(100vh-120px)] flex flex-col">

        <!-- PAGE TITLE -->

        <div class="mb-6 shrink-0">

            <h1 class="text-4xl font-bold text-gray-900">

                Account Settings

            </h1>

            <div class="flex items-center gap-2 mt-2 text-sm text-gray-500">

                <span>Home</span>

                <span>&gt;</span>

                <span class="text-[#123f5e]">

                    Account Settings

                </span>

            </div>

        </div>

        <!-- CONTENT -->

        <div class="flex-1 flex gap-6 overflow-hidden">

            <!-- LEFT NAVIGATION -->

            <aside class="w-72 shrink-0">

                @include('member.profile-settings.partials.navigation')

            </aside>

            <!-- RIGHT CONTENT -->

            <main class="flex-1 min-w-0 overflow-y-auto pr-2">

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
