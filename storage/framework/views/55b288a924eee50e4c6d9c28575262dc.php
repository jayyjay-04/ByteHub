<div id="deletePostModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/40 p-4">

    <div class="w-full max-w-sm rounded-xl bg-white p-5 shadow-xl">

        <h2 class="text-base font-bold text-gray-900">

            Delete Post

        </h2>


        <p class="mt-2 text-sm text-gray-500">

            Are you sure you want to delete this post?

        </p>


        <form id="deletePostForm" method="POST" class="mt-5 flex justify-end gap-2">

            <?php echo csrf_field(); ?>

            <?php echo method_field('DELETE'); ?>


            <button type="button" onclick="closeDeletePostModal()"
                class="rounded-lg border border-gray-300 px-4 py-2 text-xs font-medium text-gray-700 transition hover:bg-gray-50">

                Cancel

            </button>


            <button type="submit"
                class="rounded-lg bg-red-600 px-4 py-2 text-xs font-medium text-white transition hover:bg-red-700">

                Delete

            </button>

        </form>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/forums/partials/delete-post-modal.blade.php ENDPATH**/ ?>