<div id="editCommentModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-lg">

        <!-- Header -->

        <div class="flex justify-between items-center px-5 py-4 border-b">

            <h2 class="text-lg font-semibold">

                Edit Comment

            </h2>

            <button id="closeCommentModal" class="text-red-500 text-3xl leading-none">

                ×

            </button>

        </div>

        <form id="editCommentForm" method="POST">

            <?php echo csrf_field(); ?>

            <?php echo method_field('PUT'); ?>

            <div class="p-5">

                <textarea id="editCommentContent" name="content" rows="5" required
                    class="w-full border rounded-lg px-4 py-3 resize-none"></textarea>

            </div>

            <div class="flex justify-end gap-3 px-5 py-4 border-t">

                <button type="button" id="cancelCommentEdit" class="border rounded-lg px-5 py-2">

                    Cancel

                </button>

                <button class="bg-[#123f5e] text-white rounded-lg px-6 py-2">

                    Save Changes

                </button>

            </div>

        </form>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/forums/partials/edit-comment.blade.php ENDPATH**/ ?>