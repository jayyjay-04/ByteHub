<div id="editAnnouncementModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-6">

    <div class="bg-white rounded-3xl shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">

        <div class="flex items-center justify-between border-b px-8 py-5">

            <h2 class="text-2xl font-bold">

                Edit Announcement

            </h2>

            <button type="button" id="closeEditAnnouncement" class="text-3xl text-red-500">

                ×

            </button>

        </div>

        <form id="editAnnouncementForm" method="POST" enctype="multipart/form-data">

            <?php echo csrf_field(); ?>

            <?php echo method_field('PUT'); ?>

            <div class="p-8 space-y-6">

                <div>

                    <label class="block mb-2 text-sm font-semibold">

                        Title

                    </label>

                    <input id="editTitle" type="text" name="title" class="w-full rounded-xl border px-4 py-3">

                </div>

                <div>

                    <label class="block mb-2 text-sm font-semibold">

                        Category

                    </label>

                    <select id="editCategory" name="category" class="w-full rounded-xl border px-4 py-3">

                        <option value="important">Important</option>

                        <option value="event">Event</option>

                        <option value="fees">Fees</option>

                    </select>

                </div>

                <div>

                    <label class="block mb-2 text-sm font-semibold">

                        Announcement

                    </label>

                    <textarea id="editBody" name="body" rows="8" class="w-full rounded-xl border px-4 py-3 resize-none"></textarea>

                </div>

                <div>

                    <label class="block mb-2 text-sm font-semibold">

                        Cover Photo

                    </label>

                    <input type="file" name="cover_photo" class="w-full">

                </div>

                <div>

                    <label class="block mb-2 text-sm font-semibold">

                        Attachment

                    </label>

                    <input type="file" name="attachment" class="w-full">

                </div>

            </div>

            <div class="border-t px-8 py-5 flex justify-end gap-3">

                <button type="button" id="cancelEditAnnouncement" class="rounded-lg border px-6 py-2">

                    Cancel

                </button>

                <button type="submit" class="rounded-lg bg-[#123f5e] px-6 py-2 text-white">

                    Save Changes

                </button>

            </div>

        </form>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/partials/edit-announcement-modal.blade.php ENDPATH**/ ?>