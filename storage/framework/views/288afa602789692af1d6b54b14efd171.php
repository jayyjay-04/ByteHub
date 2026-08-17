<div id="createMeetingModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">

    <div class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-xl bg-white shadow-2xl">

        <!-- Header -->

        <div class="flex items-center gap-3 border-b border-gray-300 px-5 py-3">

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100">

                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M13.828 10.172a4 4 0 015.657 5.657l-4.243 4.243a4 4 0 01-5.657-5.657l1.414-1.414m3.414-1.414l1.414-1.414a4 4 0 00-5.657-5.657L5.929 9.757a4 4 0 005.657 5.657l.707-.707" />

                </svg>

            </div>

            <div>

                <h2 class="text-lg font-bold text-gray-800">

                    Create Meeting Link Post

                </h2>

                <p class="text-xs text-gray-500">

                    Share a virtual meeting link with members

                </p>

            </div>

        </div>

        <form action="<?php echo e(route('admin.meetings.store')); ?>" method="POST">

            <?php echo csrf_field(); ?>

            <div class="space-y-4 px-5 py-4">

                <!-- Meeting Link -->

                <div>

                    <label class="block text-xs font-semibold text-gray-700">

                        Meeting Link

                        <span class="text-red-500">*</span>

                    </label>

                    <p class="mb-1.5 text-[11px] text-gray-500">

                        Paste the meeting link that members will use to join.

                    </p>

                    <input type="url" name="meeting_link" value="<?php echo e(old('meeting_link')); ?>"
                        placeholder="https://meet.google.com/abc-defg-hij" required
                        class="w-full rounded-lg border border-gray-400 px-3 py-2 text-sm text-gray-700 placeholder-gray-400 focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20">

                    <p class="mt-1 flex items-center gap-1 text-[11px] text-gray-500">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />

                        </svg>

                        Make sure the link works and is accessible.

                    </p>

                </div>

                <!-- Title -->

                <div>

                    <label class="block text-xs font-semibold text-gray-700">

                        Title

                        <span class="text-red-500">*</span>

                    </label>

                    <p class="mb-1.5 text-[11px] text-gray-500">

                        Provide a short and descriptive title for this meeting.

                    </p>

                    <input type="text" name="title" value="<?php echo e(old('title')); ?>"
                        placeholder="e.g Monthly General Assembly" required
                        class="w-full rounded-lg border border-gray-400 px-3 py-2 text-sm text-gray-700 placeholder-gray-400 focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20">

                </div>

                <!-- Description -->

                <div>

                    <label class="block text-xs font-semibold text-gray-700">

                        Description

                        <span class="text-red-500">*</span>

                    </label>

                    <p class="mb-1.5 text-[11px] text-gray-500">

                        Add agenda, reminders, or important notes.

                    </p>

                    <textarea name="description" rows="3" placeholder="Enter meeting details, agenda, instructions, or reminders..."
                        class="w-full resize-none rounded-lg border border-gray-400 px-3 py-2 text-sm text-gray-700 placeholder-gray-400 focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20"><?php echo e(old('description')); ?></textarea>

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

                    <select name="post_for"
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

                            Meeting date.

                        </p>

                        <input type="date" name="meeting_date" value="<?php echo e(old('meeting_date')); ?>" required
                            class="w-full rounded-lg border border-gray-400 px-3 py-2 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20">

                    </div>

                    <!-- Start Time -->

                    <div>

                        <label class="block text-xs font-semibold text-gray-700">

                            Start Time

                            <span class="text-red-500">*</span>

                        </label>

                        <p class="mb-1.5 text-[11px] text-gray-500">

                            Meeting starts.

                        </p>

                        <input type="time" name="meeting_time" value="<?php echo e(old('meeting_time')); ?>" required
                            class="w-full rounded-lg border border-gray-400 px-3 py-2 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20">

                    </div>

                    <!-- End Time -->

                    <div>

                        <label class="block text-xs font-semibold text-gray-700">

                            End Time

                            <span class="text-red-500">*</span>

                        </label>

                        <p class="mb-1.5 text-[11px] text-gray-500">

                            Meeting ends.

                        </p>

                        <input type="time" name="end_time" value="<?php echo e(old('end_time')); ?>" required
                            class="w-full rounded-lg border border-gray-400 px-3 py-2 text-sm text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20">

                    </div>

                </div>

            </div>

            <!-- Footer -->

            <div class="flex justify-end gap-2 border-t border-gray-300 px-5 py-4">

                <button type="button" onclick="closeCreateMeetingModal()"
                    class="rounded-lg border border-gray-400 px-5 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-100">

                    Cancel

                </button>

                <button type="submit"
                    class="flex items-center gap-2 rounded-lg bg-[#123f5e] px-5 py-2 text-xs font-semibold text-white hover:bg-[#0f3650]">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M22 2L11 13" />

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M22 2l-7 20-4-9-9-4 20-7z" />

                    </svg>

                    Post Meeting Link

                </button>

            </div>

        </form>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/meetings/partials/create-modal.blade.php ENDPATH**/ ?>