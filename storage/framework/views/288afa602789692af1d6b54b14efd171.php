<div id="createMeetingModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">

    <div class="w-full max-w-xl rounded-2xl bg-white shadow-xl">

        <!-- Header -->

        <div class="flex items-center justify-between border-b px-6 py-5">

            <div>

                <h2 class="text-xl font-semibold text-gray-800">

                    Create Meeting Link

                </h2>

                <p class="mt-1 text-sm text-gray-500">

                    Create a new virtual meeting for members.

                </p>

            </div>

            <button type="button" onclick="closeCreateMeetingModal()"
                class="text-3xl leading-none text-gray-400 hover:text-red-500">

                &times;

            </button>

        </div>

        <form action="<?php echo e(route('admin.meetings.store')); ?>" method="POST">

            <?php echo csrf_field(); ?>

            <div class="space-y-5 p-6">

                <!-- Meeting Link -->

                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">

                        Meeting Link

                    </label>

                    <input type="url" name="meeting_link" value="<?php echo e(old('meeting_link')); ?>"
                        placeholder="https://meet.google.com/..." required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#123f5e] focus:outline-none">

                </div>

                <!-- Meeting Title -->

                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">

                        Meeting Title

                    </label>

                    <input type="text" name="title" value="<?php echo e(old('title')); ?>" placeholder="Enter meeting title"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#123f5e] focus:outline-none">

                </div>

                <!-- Description -->

                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">

                        Description

                    </label>

                    <textarea name="description" rows="5" placeholder="Enter meeting description..."
                        class="w-full resize-none rounded-lg border border-gray-300 px-4 py-3 focus:border-[#123f5e] focus:outline-none"><?php echo e(old('description')); ?></textarea>

                </div>

            </div>

            <!-- Footer -->

            <div class="flex justify-end gap-3 border-t px-6 py-5">

                <button type="button" onclick="closeCreateMeetingModal()"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100">

                    Cancel

                </button>

                <button type="submit"
                    class="rounded-lg bg-[#123f5e] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#0f3650]">

                    Create Meeting

                </button>

            </div>

        </form>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/meetings/partials/create-modal.blade.php ENDPATH**/ ?>