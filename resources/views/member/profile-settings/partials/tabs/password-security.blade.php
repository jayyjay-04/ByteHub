<div id="tab-password" class="tab-content hidden bg-white rounded-xl border border-gray-200 p-6">

    <h2 class="text-2xl font-semibold text-gray-900 mb-6">

        Password & Security

    </h2>

    <form id="passwordForm" method="POST" action="{{ route('member.account-settings.password') }}">

        @csrf

        @method('PATCH')

        <div class="space-y-5">

            <!-- Current Password -->

            <div>

                <label class="block text-xs text-gray-500 mb-2">

                    Current Password

                </label>

                <div class="relative">

                    <input type="password" id="current_password" name="current_password"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 pr-12 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

                    <button type="button" onclick="togglePass('current_password', this)"
                        class="absolute right-4 top-1/2 -translate-y-1/2">

                        <img src="{{ asset('Images/Auth/show_password.png') }}" alt="Show Password"
                            class="h-5 w-5 object-contain">

                    </button>

                </div>

            </div>


            <!-- New Password -->

            <div>

                <label class="block text-xs text-gray-500 mb-2">

                    New Password

                </label>

                <div class="relative">

                    <input type="password" id="new_password" name="new_password"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 pr-12 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

                    <button type="button" onclick="togglePass('new_password', this)"
                        class="absolute right-4 top-1/2 -translate-y-1/2">

                        <img src="{{ asset('Images/Auth/show_password.png') }}" alt="Show Password"
                            class="h-5 w-5 object-contain">

                    </button>

                </div>

            </div>


            <!-- Confirm Password -->

            <div>

                <label class="block text-xs text-gray-500 mb-2">

                    Confirm Password

                </label>

                <div class="relative">

                    <input type="password" id="confirm_password" name="new_password_confirmation"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 pr-12 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

                    <button type="button" onclick="togglePass('confirm_password', this)"
                        class="absolute right-4 top-1/2 -translate-y-1/2">

                        <img src="{{ asset('Images/Auth/show_password.png') }}" alt="Show Password"
                            class="h-5 w-5 object-contain">

                    </button>

                </div>

            </div>

        </div>


        <div class="flex justify-end gap-3 mt-10">

            <button type="button"
                class="cancelBtn border border-gray-300 rounded-lg px-6 py-2 text-sm hover:bg-gray-50">

                Cancel

            </button>

            <button type="button" onclick="openSaveModal('passwordForm')"
                class="bg-[#123f5e] text-white rounded-lg px-6 py-2 text-sm hover:bg-[#0f3550]">

                Change

            </button>

        </div>

    </form>

    @include('member.profile-settings.partials.components.security-notice')

</div>
