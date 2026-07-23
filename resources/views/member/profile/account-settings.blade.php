@extends('layouts.member')
@section('content')
    <div class="p-6 bg-[#eef1f5] min-h-screen">
        <h1 class="text-2xl font-bold">Account Settings</h1>
        <div class="text-sm text-gray-500 mt-1 mb-6 flex gap-2"><a href="/">Home</a> <span>></span> <span
                class="text-[#123f5e]">Account Settings</span></div>

        <div class="grid grid-cols-12 gap-6">
            <!-- Left Tabs -->
            <div class="col-span-3">
                <div class="bg-white rounded-xl border p-3">
                    <button data-tab="personal"
                        class="tab-btn w-full text-left px-4 py-2.5 rounded-lg bg-[#eef1f5] text-sm font-medium text-[#123f5e]">Personal
                        Information</button>
                    <button data-tab="emergency"
                        class="tab-btn w-full text-left px-4 py-2.5 rounded-lg text-sm text-gray-600 mt-1 hover:bg-gray-50">Emergency
                        Contact</button>
                    <button data-tab="password"
                        class="tab-btn w-full text-left px-4 py-2.5 rounded-lg text-sm text-gray-600 mt-1 hover:bg-gray-50">Password
                        & Security</button>
                    <button data-tab="about"
                        class="tab-btn w-full text-left px-4 py-2.5 rounded-lg text-sm text-gray-600 mt-1 hover:bg-gray-50">About
                        ByteHub</button>
                </div>
            </div>

            <!-- Right Content -->
            <div class="col-span-9">
                <!-- Personal Information Tab - Screenshot 124832 -->
                <div id="tab-personal" class="tab-content bg-white rounded-xl border p-6">
                    <h2 class="font-semibold mb-6">Personal Information</h2>
                    <form id="personalForm" method="POST" action="{{ route('member.account-settings.personal') }}">
                        @csrf @method('PATCH')
                        <div class="grid grid-cols-2 gap-5">
                            <div><label class="text-xs text-gray-500">Full Name</label><input name="full_name"
                                    value="{{ $profile->fullName() }}"
                                    class="w-full border rounded-lg px-3 py-2 mt-1 text-sm"></div>
                            <div><label class="text-xs text-gray-500">School Email</label>
                                <div class="relative"><input value="{{ $user->email }}" disabled
                                        class="w-full border rounded-lg px-3 py-2 mt-1 text-sm bg-gray-100"><span
                                        class="absolute right-3 top-3 text-gray-400">🔒</span></div>
                            </div>
                            <div><label class="text-xs text-gray-500">Username</label><input name="username"
                                    value="{{ $user->username }}" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm">
                            </div>
                            <div><label class="text-xs text-gray-500">Course & Year</label>
                                <div class="relative"><input value="{{ $profile->course }} - {{ $profile->year_level }}"
                                        disabled class="w-full border rounded-lg px-3 py-2 mt-1 text-sm bg-gray-100"><span
                                        class="absolute right-3 top-3 text-gray-400">🔒</span></div>
                            </div>
                            <div><label class="text-xs text-gray-500">Contact Number</label><input name="mobile_number"
                                    value="{{ $profile->mobile_number }}"
                                    class="w-full border rounded-lg px-3 py-2 mt-1 text-sm"></div>
                            <div><label class="text-xs text-gray-500">Date of Birth</label><input type="date"
                                    name="date_of_birth" value="{{ $profile->date_of_birth }}"
                                    class="w-full border rounded-lg px-3 py-2 mt-1 text-sm"></div>
                            <div><label class="text-xs text-gray-500">Address</label><input name="address"
                                    value="{{ $profile->address }}" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm">
                            </div>
                            <div><label class="text-xs text-gray-500">Gender</label><input name="gender"
                                    value="{{ $profile->gender }}" placeholder="Male"
                                    class="w-full border rounded-lg px-3 py-2 mt-1 text-sm"></div>
                        </div>
                        <div class="flex justify-end gap-3 mt-8"><button type="button"
                                class="cancelBtn border rounded-lg px-5 py-2 text-sm">Cancel</button><button type="button"
                                onclick="openSaveModal('personalForm')"
                                class="bg-[#123f5e] text-white rounded-lg px-6 py-2 text-sm">Change</button></div>
                    </form>
                    <div class="mt-6 bg-blue-50 border border-blue-100 rounded-lg p-4 flex gap-3"><span>ⓘ</span>
                        <div>
                            <p class="text-sm font-semibold text-[#123f5e]">Keep your account secure</p>
                            <p class="text-xs text-gray-500">Use a strong password and don't share it with anyone. You can
                                change your password anytime.</p>
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact Tab - Screenshot 124839 -->
                <div id="tab-emergency" class="tab-content hidden bg-white rounded-xl border p-6">
                    <h2 class="font-semibold mb-6">Emergency Contact</h2>
                    <form id="emergencyForm" method="POST" action="{{ route('member.account-settings.emergency') }}">
                        @csrf @method('PATCH')
                        <div class="space-y-5">
                            <div><label class="text-xs text-gray-500">Parents/Guardian Name</label><input
                                    name="guardian_name" value="{{ $emergency->guardian_name ?? '' }}"
                                    class="w-full border rounded-lg px-3 py-2 mt-1 text-sm"></div>
                            <div><label class="text-xs text-gray-500">Relationship</label><input name="relationship"
                                    value="{{ $emergency->relationship ?? '' }}"
                                    class="w-full border rounded-lg px-3 py-2 mt-1 text-sm"></div>
                            <div><label class="text-xs text-gray-500">Contact Number</label><input name="contact_number"
                                    value="{{ $emergency->contact_number ?? '' }}"
                                    class="w-full border rounded-lg px-3 py-2 mt-1 text-sm"></div>
                            <div><label class="text-xs text-gray-500">Address</label><input name="address"
                                    value="{{ $emergency->address ?? '' }}"
                                    class="w-full border rounded-lg px-3 py-2 mt-1 text-sm"></div>
                        </div>
                        <div class="flex justify-end gap-3 mt-8"><button type="button"
                                class="cancelBtn border rounded-lg px-5 py-2 text-sm">Cancel</button><button type="button"
                                onclick="openSaveModal('emergencyForm')"
                                class="bg-[#123f5e] text-white rounded-lg px-6 py-2 text-sm">Change</button></div>
                    </form>
                    <div class="mt-6 bg-blue-50 border border-blue-100 rounded-lg p-4 flex gap-3"><span>ⓘ</span>
                        <div>
                            <p class="text-sm font-semibold">Keep your account secure</p>
                            <p class="text-xs text-gray-500">Use a strong password and don't share it with anyone. You can
                                change your password anytime.</p>
                        </div>
                    </div>
                </div>

                <!-- Password & Security Tab - Screenshot 124849 -->
                <div id="tab-password" class="tab-content hidden bg-white rounded-xl border p-6">
                    <h2 class="font-semibold mb-6">Password & Security</h2>
                    <form id="passwordForm" method="POST" action="{{ route('member.account-settings.password') }}">
                        @csrf @method('PATCH')
                        <div class="space-y-5">
                            <div><label class="text-xs text-gray-500">Current Password</label>
                                <div class="relative"><input type="password" name="current_password"
                                        id="current_password"
                                        class="w-full border rounded-lg px-3 py-2 mt-1 text-sm pr-10"><button
                                        type="button" onclick="togglePass('current_password', this)"
                                        class="absolute right-3 top-3 text-gray-400">👁</button></div>
                            </div>
                            <div><label class="text-xs text-gray-500">New Password</label>
                                <div class="relative"><input type="password" name="new_password" id="new_password"
                                        class="w-full border rounded-lg px-3 py-2 mt-1 text-sm pr-10"><button
                                        type="button" onclick="togglePass('new_password', this)"
                                        class="absolute right-3 top-3 text-gray-400">👁‍🗨</button></div>
                            </div>
                            <div><label class="text-xs text-gray-500">Confirm Password</label>
                                <div class="relative"><input type="password" name="new_password_confirmation"
                                        id="confirm_password"
                                        class="w-full border rounded-lg px-3 py-2 mt-1 text-sm pr-10"><button
                                        type="button" onclick="togglePass('confirm_password', this)"
                                        class="absolute right-3 top-3 text-gray-400">👁</button></div>
                            </div>
                        </div>
                        <div class="flex justify-end gap-3 mt-8"><button type="button"
                                class="cancelBtn border rounded-lg px-5 py-2 text-sm">Cancel</button><button
                                type="button" onclick="openSaveModal('passwordForm')"
                                class="bg-[#123f5e] text-white rounded-lg px-6 py-2 text-sm">Change</button></div>
                    </form>
                    <div class="mt-6 bg-blue-50 border border-blue-100 rounded-lg p-4 flex gap-3"><span>ⓘ</span>
                        <div>
                            <p class="text-sm font-semibold">Keep your account secure</p>
                            <p class="text-xs text-gray-500">Use a strong password and don't share it with anyone. You can
                                change your password anytime.</p>
                        </div>
                    </div>
                </div>

                <!-- About Tab -->
                <div id="tab-about" class="tab-content hidden bg-white rounded-xl border p-6">
                    <h2 class="font-semibold">About ByteHub</h2>
                    <p class="text-sm text-gray-500 mt-3">ByteHub, 2026. Organization management system for BS Information
                        Technology.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Save Changes Modal - Screenshot 124856 -->
    <div id="saveModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center">
        <div class="bg-white rounded-xl p-8 w- text-center">
            <h2 class="font-bold text-lg mb-2">Save Changes</h2>
            <p class="text-sm text-gray-600 mb-6">Are you sure you want to save your changes?</p>
            <div class="flex justify-center gap-3"><button onclick="closeSaveModal()"
                    class="border rounded-lg px-6 py-2 text-sm">Cancel</button><button id="confirmSaveBtn"
                    class="bg-[#123f5e] text-white rounded-lg px-6 py-2 text-sm">Save</button></div>
        </div>
    </div>

    <script>
        let formToSubmit = null;

        function openSaveModal(formId) {
            formToSubmit = document.getElementById(formId);
            document.getElementById('saveModal').classList.remove('hidden');
        }

        function closeSaveModal() {
            document.getElementById('saveModal').classList.add('hidden');
            formToSubmit = null;
        }
        document.getElementById('confirmSaveBtn').addEventListener('click', function() {
            if (formToSubmit) formToSubmit.submit();
        });
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const tab = this.dataset.tab;
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('bg-[#eef1f5]',
                    'text-[#123f5e]'));
                this.classList.add('bg-[#eef1f5]', 'text-[#123f5e]');
                document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
                document.getElementById('tab-' + tab).classList.remove('hidden');
            });
        });

        function togglePass(id, btn) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
        document.querySelectorAll('.cancelBtn').forEach(b => b.addEventListener('click', () => location.reload()));
    </script>
@endsection
