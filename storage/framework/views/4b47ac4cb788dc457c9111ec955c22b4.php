<div id="editMeetingModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">

    <div class="w-full max-w-2xl max-h-[85vh] overflow-y-auto rounded-xl bg-white shadow-2xl">

        <!-- Header -->

        <div class="flex items-start justify-between gap-3 border-b border-gray-300 px-5 py-3">

            <div class="flex items-center gap-3">

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M13.828 10.172a4 4 0 015.657 5.657l-4.243 4.243a4 4 0 01-5.657-5.657l1.414-1.414m3.414-1.414l1.414-1.414a4 4 0 00-5.657-5.657L5.929 9.757a4 4 0 005.657 5.657l.707-.707" />

                    </svg>

                </div>

                <div>

                    <h2 class="text-lg font-bold text-gray-800">

                        Edit Meeting Link Post

                    </h2>

                    <p class="text-xs text-gray-500">

                        Update the meeting information.

                    </p>

                </div>

            </div>

            <button type="button" onclick="closeEditMeetingModal()"
                class="text-2xl leading-none text-gray-400 hover:text-red-500">

                &times;

            </button>

        </div>

        <form id="editMeetingForm" method="POST">

            <?php echo csrf_field(); ?>

            <?php echo method_field('PUT'); ?>

            <div class="space-y-4 px-5 py-4">

                <!-- Meeting Link -->

                <div>

                    <label class="block text-xs font-semibold text-gray-700">

                        Meeting Link

                        <span class="text-red-500">*</span>

                    </label>

                    <p class="mb-1.5 text-[11px] text-gray-500">

                        Paste the meeting link that members will use.

                    </p>

                    <input id="editMeetingLink" type="url" name="meeting_link" required
                        class="w-full rounded-lg border border-gray-400 px-3 py-2 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20">

                </div>

                <!-- Title -->

                <div>

                    <label class="block text-xs font-semibold text-gray-700">

                        Title

                        <span class="text-red-500">*</span>

                    </label>

                    <p class="mb-1.5 text-[11px] text-gray-500">

                        Provide a short and descriptive title.

                    </p>

                    <input id="editMeetingTitle" type="text" name="title" required
                        class="w-full rounded-lg border border-gray-400 px-3 py-2 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20">

                </div>

                <!-- Description -->

                <div>

                    <label class="block text-xs font-semibold text-gray-700">

                        Description

                    </label>

                    <p class="mb-1.5 text-[11px] text-gray-500">

                        Add agenda, reminders, or other important notes.

                    </p>

                    <textarea id="editMeetingDescription" name="description" rows="3"
                        class="w-full resize-none rounded-lg border border-gray-400 px-3 py-2 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20"></textarea>

                </div>

                <!-- Post For -->

                <div>

                    <label class="block text-xs font-semibold text-gray-700">

                        Post For

                        <span class="text-red-500">*</span>

                    </label>

                    <p class="mb-1.5 text-[11px] text-gray-500">

                        Choose who this meeting is for.

                    </p>

                    <select id="editPostFor" name="post_for" required
                        class="w-full rounded-lg border border-gray-400 px-3 py-2 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20">

                        <option value="officer">

                            Officer

                        </option>

                        <option value="member">

                            Member

                        </option>

                        <option value="all">

                            All Members

                        </option>

                    </select>

                </div>

                <!-- Date and Time -->

                <div class="grid grid-cols-1 gap-3 md:grid-cols-3">

                    <!-- Date -->

                    <div>

                        <label class="block text-xs font-semibold text-gray-700">

                            Date

                            <span class="text-red-500">*</span>

                        </label>

                        <p class="mb-1.5 text-[11px] text-gray-500">

                            Select the meeting date.

                        </p>

                        <input id="editMeetingDate" type="date" name="meeting_date" required
                            class="w-full rounded-lg border border-gray-400 px-3 py-2 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20">

                    </div>

                    <!-- Start Time -->

                    <div>

                        <label class="block text-xs font-semibold text-gray-700">

                            Start Time

                            <span class="text-red-500">*</span>

                        </label>

                        <p class="mb-1.5 text-[11px] text-gray-500">

                            What time it starts.

                        </p>

                        <input id="editMeetingTime" type="time" name="meeting_time" required
                            class="w-full rounded-lg border border-gray-400 px-3 py-2 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20">

                    </div>

                    <!-- End Time -->

                    <div>

                        <label class="block text-xs font-semibold text-gray-700">

                            End Time

                            <span class="text-red-500">*</span>

                        </label>

                        <p class="mb-1.5 text-[11px] text-gray-500">

                            What time it ends.

                        </p>

                        <input id="editEndTime" type="time" name="end_time" required
                            class="w-full rounded-lg border border-gray-400 px-3 py-2 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20">

                    </div>

                </div>

            </div>

            <!-- Footer -->

            <div class="flex justify-end gap-2 border-t border-gray-300 px-5 py-3">

                <button type="button" onclick="closeEditMeetingModal()"
                    class="rounded-lg border border-gray-400 px-5 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-100">

                    Cancel

                </button>

                <button type="submit"
                    class="rounded-lg bg-[#123f5e] px-5 py-2 text-xs font-semibold text-white hover:bg-[#0f3650]">

                    Save Changes

                </button>

            </div>

        </form>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/meetings/partials/edit-modal.blade.php ENDPATH**/ ?>