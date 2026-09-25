<div id="editAnnouncementModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">

    <div class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-xl">

        <!-- Header -->

        <div class="flex items-center justify-between border-b px-5 py-3">

            <h2 class="text-lg font-bold text-gray-900">

                Edit Announcement

            </h2>

            <button type="button" id="closeEditAnnouncement"
                class="text-2xl leading-none text-red-500 hover:text-red-600">

                ×

            </button>

        </div>

        <form id="editAnnouncementForm" method="POST" enctype="multipart/form-data">

            <?php echo csrf_field(); ?>

            <?php echo method_field('PUT'); ?>

            <div class="space-y-4 p-5">

                <!-- Title -->

                <div>

                    <label class="mb-1 block text-sm font-medium text-gray-700">

                        Title

                    </label>

                    <input id="editTitle" type="text" name="title"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20">

                </div>

                <!-- Category -->

                <div>

                    <label class="mb-1 block text-sm font-medium text-gray-700">

                        Category

                    </label>

                    <select id="editCategory" name="category"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20">

                        <option value="important">

                            Important

                        </option>

                        <option value="event">

                            Event

                        </option>

                        <option value="meeting">

                            Meeting

                        </option>

                        <option value="fees">

                            Fees

                        </option>

                    </select>

                </div>

                <!-- Pin Announcement -->

                <div class="flex items-center gap-3 rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">

                    <input type="checkbox" id="editPinned" name="pinned" value="1"
                        class="h-4 w-4 rounded border-gray-300 text-[#123f5e] focus:ring-[#123f5e]">

                    <div>

                        <label for="editPinned" class="cursor-pointer text-sm font-medium text-gray-700">

                            Pin Announcement

                        </label>

                        <p class="text-xs text-gray-500">

                            Pinned announcements will stay at the top of the list.

                        </p>

                    </div>

                </div>

                <!-- Announcement -->

                <div>

                    <label class="mb-1 block text-sm font-medium text-gray-700">

                        Announcement

                    </label>

                    <textarea id="editBody" name="body" rows="3"
                        class="w-full resize-none rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20"></textarea>

                </div>

                <!-- Files -->

                <div class="grid grid-cols-2 gap-4">

                    <!-- Cover -->

                    <div>

                        <label class="mb-1 block text-sm font-medium text-gray-700">

                            Cover

                        </label>

                        <input type="file" name="cover_photo" accept=".jpg,.jpeg,.png" class="block w-full text-xs">

                    </div>

                    <!-- Attachment -->

                    <div>

                        <label class="mb-1 block text-sm font-medium text-gray-700">

                            Attachment

                        </label>

                        <input type="file" name="attachment" accept=".pdf,.doc,.docx" class="block w-full text-xs">

                    </div>

                </div>

            </div>

            <!-- Footer -->

            <div class="flex justify-end gap-2 border-t px-5 py-3">

                <button type="button" id="cancelEditAnnouncement"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">

                    Cancel

                </button>

                <button type="submit"
                    class="rounded-lg bg-[#123f5e] px-4 py-2 text-sm font-medium text-white hover:bg-[#0f3550]">

                    Save Changes

                </button>

            </div>

        </form>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/meetings/partials/edit-announcement-modal.blade.php ENDPATH**/ ?>