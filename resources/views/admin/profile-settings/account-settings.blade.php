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

                <a href="{{ route('admin.members.index') }}" class="transition hover:text-[#123f5e] hover:underline">

                    Home

                </a>

                <span>
                    &gt;
                </span>

                <span class="text-[#123f5e]">
                    Account Settings
                </span>

            </div>

        </div>


        <!-- CONTENT -->

        <div class="flex min-h-0 flex-1 flex-col gap-4 sm:gap-6 lg:flex-row">

            <!-- ============================================================= -->
            <!-- LEFT NAVIGATION -->
            <!-- ============================================================= -->

            <aside class="w-full shrink-0 lg:w-72">

                <div class="rounded-xl border border-gray-200 bg-white p-3">

                    <!-- PERSONAL INFORMATION TAB -->

                    <button type="button" data-admin-tab="personal"
                        class="admin-settings-tab flex w-full items-center gap-3 rounded-lg bg-[#123f5e] px-4 py-3 text-left text-sm font-medium text-white transition">

                        <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">

                            <path
                                d="M12 12c2.21 0 4-1.79 4-4s-1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />

                        </svg>

                        Personal Information

                    </button>


                    <!-- PASSWORD & SECURITY TAB -->

                    <button type="button" data-admin-tab="password"
                        class="admin-settings-tab mt-1 flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-gray-600 transition hover:bg-gray-100">

                        <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">

                            <path
                                d="M12 1a5 5 0 00-5 5v3H6a2 2 0 00-2 2v10h16V11a2 2 0 00-2-2h-1V6a5 5 0 00-5-5zm-3 8V6a3 3 0 016 0v3H9zm3 4a2 2 0 110 4 2 2 0 010-4z" />

                        </svg>

                        Password & Security

                    </button>

                </div>

            </aside>


            <!-- ============================================================= -->
            <!-- RIGHT CONTENT -->
            <!-- ============================================================= -->

            <main class="min-w-0 flex-1 lg:overflow-y-auto lg:pr-2">

                <!-- ========================================================= -->
                <!-- PERSONAL INFORMATION -->
                <!-- ========================================================= -->

                <div id="admin-tab-personal"
                    class="admin-settings-content rounded-xl border border-gray-200 bg-white p-4 sm:p-6">

                    <h2 class="mb-6 text-xl font-semibold text-gray-900 sm:text-2xl">
                        Personal Information
                    </h2>

                    <form method="POST" action="{{ route('admin.account-settings.personal') }}">

                        @csrf

                        @method('PATCH')

                        <div class="grid grid-cols-1 gap-x-12 gap-y-6 md:grid-cols-2 md:gap-y-8">

                            <!-- FULL NAME -->

                            <div>

                                <label class="mb-3 block text-xs text-gray-500">
                                    Full Name
                                </label>

                                <input type="text" name="full_name" value="{{ $profile->fullName() }}" required
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                                @error('full_name')
                                    <p class="mt-2 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            <!-- EMAIL -->

                            <div>

                                <label class="mb-3 block text-xs text-gray-500">
                                    Email
                                </label>

                                <div class="relative">

                                    <input type="text" value="{{ $user->email }}" disabled
                                        class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2.5 pr-10 text-sm text-gray-500">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"
                                        fill="currentColor" viewBox="0 0 24 24">

                                        <path d="M17 9V7a5 5 0 10-10 0v2H5v11h14V9h-2zm-8 0V7a3 3 0 016 0v2H9z" />

                                    </svg>

                                </div>

                                <p class="mt-2 text-xs text-gray-400">
                                    Email address cannot be changed.
                                </p>

                            </div>


                            <!-- USERNAME -->

                            <div>

                                <label class="mb-3 block text-xs text-gray-500">
                                    Username
                                </label>

                                <input type="text" name="username" value="{{ $user->username }}" required
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                                @error('username')
                                    <p class="mt-2 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            <!-- MOBILE NUMBER -->

                            <div>

                                <label class="mb-3 block text-xs text-gray-500">
                                    Contact Number
                                </label>

                                <input type="text" name="mobile_number" value="{{ $profile->mobile_number }}"
                                    placeholder="09XXXXXXXXX"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                                @error('mobile_number')
                                    <p class="mt-2 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            <!-- FACEBOOK -->

                            <div class="md:col-span-2">

                                <label class="mb-3 block text-xs text-gray-500">
                                    Facebook Link
                                </label>

                                <input type="url" name="facebook_link" value="{{ $profile->facebook_link }}"
                                    placeholder="https://www.facebook.com/..."
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                                @error('facebook_link')
                                    <p class="mt-2 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>


                        <!-- SAVE PERSONAL -->

                        <div class="mt-8 flex justify-end sm:mt-10">

                            <button type="submit"
                                class="w-full rounded-lg bg-[#123f5e] px-6 py-2.5 text-sm font-medium text-white transition hover:bg-[#0f3550] sm:w-auto sm:py-2">

                                Save Changes

                            </button>

                        </div>

                    </form>

                </div>


                <!-- ========================================================= -->
                <!-- PASSWORD & SECURITY -->
                <!-- ========================================================= -->

                <div id="admin-tab-password"
                    class="admin-settings-content hidden rounded-xl border border-gray-200 bg-white p-4 sm:p-6">

                    <h2 class="mb-2 text-xl font-semibold text-gray-900 sm:text-2xl">
                        Password & Security
                    </h2>

                    <p class="mb-6 text-xs text-gray-500 sm:text-sm">
                        Update your administrator account password.
                    </p>


                    <form method="POST" action="{{ route('admin.account-settings.password') }}">

                        @csrf

                        @method('PATCH')


                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                            <!-- ================================================= -->
                            <!-- CURRENT PASSWORD -->
                            <!-- ================================================= -->

                            <div class="md:col-span-2">

                                <label for="currentPassword" class="mb-3 block text-xs text-gray-500">

                                    Current Password

                                </label>

                                <div class="relative">

                                    <input id="currentPassword" type="password" name="current_password" required
                                        autocomplete="current-password"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 pr-12 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                                    <!-- SHOW / HIDE -->

                                    <button type="button"
                                        class="password-toggle absolute right-3 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-md transition hover:bg-gray-100 focus:outline-none"
                                        data-target="currentPassword" aria-label="Show password">

                                        <img src="{{ asset('Images/Auth/hide_password.png') }}"
                                            data-show-icon="{{ asset('Images/Auth/hide_password.png') }}"
                                            data-hide-icon="{{ asset('Images/Auth/show_password.png') }}"
                                            alt="Show password" class="h-5 w-5 object-contain">

                                    </button>

                                </div>

                                @error('current_password')
                                    <p class="mt-2 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            <!-- ================================================= -->
                            <!-- NEW PASSWORD -->
                            <!-- ================================================= -->

                            <div>

                                <label for="newPassword" class="mb-3 block text-xs text-gray-500">

                                    New Password

                                </label>

                                <div class="relative">

                                    <input id="newPassword" type="password" name="new_password" required
                                        autocomplete="new-password"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 pr-12 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                                    <!-- SHOW / HIDE -->

                                    <button type="button"
                                        class="password-toggle absolute right-3 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-md transition hover:bg-gray-100 focus:outline-none"
                                        data-target="newPassword" aria-label="Show password">

                                        <img src="{{ asset('Images/Auth/hide_password.png') }}"
                                            data-show-icon="{{ asset('Images/Auth/hide_password.png') }}"
                                            data-hide-icon="{{ asset('Images/Auth/show_password.png') }}"
                                            alt="Show password" class="h-5 w-5 object-contain">

                                    </button>

                                </div>

                                @error('new_password')
                                    <p class="mt-2 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            <!-- ================================================= -->
                            <!-- CONFIRM NEW PASSWORD -->
                            <!-- ================================================= -->

                            <div>

                                <label for="newPasswordConfirmation" class="mb-3 block text-xs text-gray-500">

                                    Confirm New Password

                                </label>

                                <div class="relative">

                                    <input id="newPasswordConfirmation" type="password" name="new_password_confirmation"
                                        required autocomplete="new-password"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 pr-12 text-sm focus:outline-none focus:ring-2 focus:ring-[#123f5e]">

                                    <!-- SHOW / HIDE -->

                                    <button type="button"
                                        class="password-toggle absolute right-3 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-md transition hover:bg-gray-100 focus:outline-none"
                                        data-target="newPasswordConfirmation" aria-label="Show password">

                                        <img src="{{ asset('Images/Auth/hide_password.png') }}"
                                            data-show-icon="{{ asset('Images/Auth/hide_password.png') }}"
                                            data-hide-icon="{{ asset('Images/Auth/show_password.png') }}"
                                            alt="Show password" class="h-5 w-5 object-contain">

                                    </button>

                                </div>

                                @error('new_password_confirmation')
                                    <p class="mt-2 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>


                        <!-- UPDATE PASSWORD -->

                        <div class="mt-8 flex justify-end">

                            <button type="submit"
                                class="w-full rounded-lg bg-[#123f5e] px-6 py-2.5 text-sm font-medium text-white transition hover:bg-[#0f3550] sm:w-auto sm:py-2">

                                Update Password

                            </button>

                        </div>

                    </form>

                </div>

            </main>

        </div>

    </div>

@endsection


<script>
    document.addEventListener(
        'DOMContentLoaded',
        function() {

            /*
            |--------------------------------------------------------------------------
            | Admin Settings Tabs
            |--------------------------------------------------------------------------
            */

            const tabs =
                document.querySelectorAll(
                    '.admin-settings-tab'
                );

            const contents =
                document.querySelectorAll(
                    '.admin-settings-content'
                );


            /*
            |--------------------------------------------------------------------------
            | Show Admin Tab
            |--------------------------------------------------------------------------
            */

            function showAdminTab(
                tabName
            ) {

                /*
                |--------------------------------------------------------------------------
                | Hide All Content
                |--------------------------------------------------------------------------
                */

                contents.forEach(
                    function(content) {

                        content.classList.add(
                            'hidden'
                        );

                    }
                );


                /*
                |--------------------------------------------------------------------------
                | Show Selected Content
                |--------------------------------------------------------------------------
                */

                const selectedContent =
                    document.getElementById(
                        'admin-tab-' +
                        tabName
                    );

                if (selectedContent) {

                    selectedContent.classList.remove(
                        'hidden'
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | Reset All Tab Buttons
                |--------------------------------------------------------------------------
                */

                tabs.forEach(
                    function(tab) {

                        tab.classList.remove(
                            'bg-[#123f5e]',
                            'text-white',
                            'font-medium'
                        );

                        tab.classList.add(
                            'text-gray-600'
                        );

                    }
                );


                /*
                |--------------------------------------------------------------------------
                | Activate Selected Tab
                |--------------------------------------------------------------------------
                */

                const selectedTab =
                    document.querySelector(
                        '[data-admin-tab="' +
                        tabName +
                        '"]'
                    );

                if (selectedTab) {

                    selectedTab.classList.remove(
                        'text-gray-600'
                    );

                    selectedTab.classList.add(
                        'bg-[#123f5e]',
                        'text-white',
                        'font-medium'
                    );

                }

            }


            /*
            |--------------------------------------------------------------------------
            | Tab Click Events
            |--------------------------------------------------------------------------
            */

            tabs.forEach(
                function(tab) {

                    tab.addEventListener(
                        'click',
                        function() {

                            const tabName =
                                this.dataset.adminTab;

                            showAdminTab(
                                tabName
                            );

                        }
                    );

                }
            );


            /*
            |--------------------------------------------------------------------------
            | Show / Hide Password
            |--------------------------------------------------------------------------
            */

            const passwordToggles =
                document.querySelectorAll(
                    '.password-toggle'
                );

            passwordToggles.forEach(
                function(toggle) {

                    toggle.addEventListener(
                        'click',
                        function() {

                            const targetId =
                                this.dataset.target;

                            const passwordInput =
                                document.getElementById(
                                    targetId
                                );

                            const icon =
                                this.querySelector(
                                    'img'
                                );

                            if (
                                !passwordInput ||
                                !icon
                            ) {

                                return;

                            }

                            /*
                            |--------------------------------------------------------------------------
                            | Show Password
                            |--------------------------------------------------------------------------
                            */

                            if (
                                passwordInput.type ===
                                'password'
                            ) {

                                passwordInput.type =
                                    'text';

                                icon.src =
                                    icon.dataset.hideIcon;

                                icon.alt =
                                    'Hide password';

                                this.setAttribute(
                                    'aria-label',
                                    'Hide password'
                                );

                            }

                            /*
                            |--------------------------------------------------------------------------
                            | Hide Password
                            |--------------------------------------------------------------------------
                            */
                            else {

                                passwordInput.type =
                                    'password';

                                icon.src =
                                    icon.dataset.showIcon;

                                icon.alt =
                                    'Show password';

                                this.setAttribute(
                                    'aria-label',
                                    'Show password'
                                );

                            }

                        }
                    );

                }
            );


            /*
            |--------------------------------------------------------------------------
            | Open Password Tab When Password Validation Fails
            |--------------------------------------------------------------------------
            |
            | If Laravel redirects back with a password-related validation
            | error, automatically reopen Password & Security instead of
            | returning the user to Personal Information.
            |
            */

            const hasPasswordError =
                @json($errors->has('current_password') || $errors->has('new_password') || $errors->has('new_password_confirmation'));

            if (hasPasswordError) {

                showAdminTab(
                    'password'
                );

            } else {

                /*
                |--------------------------------------------------------------------------
                | Default Tab
                |--------------------------------------------------------------------------
                */

                showAdminTab(
                    'personal'
                );

            }

        }
    );
</script>
