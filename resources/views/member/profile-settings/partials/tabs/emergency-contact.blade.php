<div id="tab-emergency" class="tab-content hidden bg-white rounded-xl border border-gray-200 p-6">

    <h2 class="text-2xl font-semibold text-gray-900 mb-6">

        Emergency Contact

    </h2>

    <form id="emergencyForm" method="POST" action="{{ route('member.account-settings.emergency') }}">

        @csrf

        @method('PATCH')

        <div class="space-y-5">

            <!-- Parent / Guardian -->

            <div>

                <label class="block text-xs text-gray-500 mb-2">

                    Parents/Guardian Name

                </label>

                <input type="text" name="guardian_name" value="{{ $emergency->guardian_name ?? '' }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

            </div>

            <!-- Relationship -->

            <div>

                <label class="block text-xs text-gray-500 mb-2">

                    Relationship

                </label>

                <input type="text" name="relationship" value="{{ $emergency->relationship ?? '' }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

            </div>

            <!-- Contact Number -->

            <div>

                <label class="block text-xs text-gray-500 mb-2">

                    Contact Number

                </label>

                <input type="text" name="contact_number" value="{{ $emergency->contact_number ?? '' }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

            </div>

            <!-- Province -->

            <div>

                <label class="block text-xs text-gray-500 mb-2">

                    Province

                </label>

                <input type="text" name="province" value="{{ $emergency->province ?? '' }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

            </div>

            <!-- City / Municipality -->

            <div>

                <label class="block text-xs text-gray-500 mb-2">

                    City / Municipality

                </label>

                <input type="text" name="city" value="{{ $emergency->city ?? '' }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

            </div>

            <!-- Barangay -->

            <div>

                <label class="block text-xs text-gray-500 mb-2">

                    Barangay

                </label>

                <input type="text" name="barangay" value="{{ $emergency->barangay ?? '' }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

            </div>

            <!-- House No. / Street / Purok -->

            <div>

                <label class="block text-xs text-gray-500 mb-2">

                    House No. / Street / Purok

                </label>

                <input type="text" name="street_address" value="{{ $emergency->street_address ?? '' }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#123f5e] focus:outline-none">

            </div>

        </div>

        <div class="flex justify-end gap-3 mt-10">

            <button type="button"
                class="cancelBtn border border-gray-300 rounded-lg px-6 py-2 text-sm hover:bg-gray-50">

                Cancel

            </button>

            <button type="button" onclick="openSaveModal('emergencyForm')"
                class="bg-[#123f5e] text-white rounded-lg px-6 py-2 text-sm hover:bg-[#0f3550]">

                Change

            </button>

        </div>

    </form>

    @include('member.profile-settings.partials.components.security-notice')

</div>
