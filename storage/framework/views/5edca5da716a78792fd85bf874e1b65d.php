<div id="createAnnouncementModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-6">

    <div class="bg-white rounded-3xl shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">

        <!-- Header -->

        <div class="flex items-center justify-between border-b px-8 py-5">

            <h2 class="text-2xl font-bold">

                Create Announcement

            </h2>

            <button type="button" id="closeCreateAnnouncement" class="text-3xl text-red-500">

                ×

            </button>

        </div>

        <form id="createAnnouncementForm" action="<?php echo e(route('announcements.store')); ?>" method="POST"
            enctype="multipart/form-data">

            <?php echo csrf_field(); ?>

            <div class="p-8 space-y-6">

                <!-- Title -->

                <div>

                    <label class="block mb-2 text-sm font-semibold">

                        Title

                    </label>

                    <input type="text" name="title" class="w-full rounded-xl border px-4 py-3">

                </div>

                <!-- Category -->

                <div>

                    <label class="block mb-2 text-sm font-semibold">

                        Category

                    </label>

                    <select name="category" class="w-full rounded-xl border px-4 py-3">

                        <option value="important">

                            Important

                        </option>

                        <option value="event">

                            Event

                        </option>

                        <option value="fees">

                            Fees

                        </option>

                    </select>

                </div>

                <!-- Announcement -->

                <div>

                    <label class="block mb-2 text-sm font-semibold">

                        Announcement

                    </label>

                    <textarea name="body" rows="8" class="w-full rounded-xl border px-4 py-3 resize-none"></textarea>

                </div>

                <!-- Cover -->

                <div>

                    <label class="block mb-2 text-sm font-semibold">

                        Cover Photo

                    </label>

                    <input type="file" name="cover_photo" accept=".jpg,.jpeg,.png" class="w-full">

                </div>

                <!-- Attachment -->

                <div>

                    <label class="block mb-2 text-sm font-semibold">

                        Attachment

                    </label>

                    <input type="file" name="attachment" accept=".pdf,.doc,.docx" class="w-full">

                </div>

            </div>

            <div class="border-t px-8 py-5 flex justify-end gap-3">

                <button type="button" id="cancelCreateAnnouncement" class="rounded-lg border px-6 py-2">

                    Cancel

                </button>

                <button type="submit" class="rounded-lg bg-[#123f5e] px-6 py-2 text-white">

                    Publish

                </button>

            </div>

        </form>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/partials/create-announcement-modal.blade.php ENDPATH**/ ?>