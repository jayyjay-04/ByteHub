<div id="createPostModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-2xl max-h-[90vh] overflow-y-auto">

        <!-- HEADER -->

        <div class="flex justify-between items-center px-5 py-4 border-b">

            <div>

                <h2 id="forumModalTitle" class="text-lg font-semibold text-gray-800">

                    Create Discussion

                </h2>

                <p class="text-xs text-gray-500 mt-1">

                    Share ideas, ask questions, or start a discussion.

                </p>

            </div>

            <button id="closeCreatePostModal" class="text-red-500 text-3xl leading-none">

                ×

            </button>

        </div>

        <form id="forumForm" action="<?php echo e(route('forums.store')); ?>" method="POST" enctype="multipart/form-data">

            <?php echo csrf_field(); ?>

            <input type="hidden" id="formMethod" name="_method" value="POST">

            <div class="p-5 space-y-4">

                <!-- TITLE -->

                <div>

                    <label class="block text-xs font-medium mb-1">

                        Title

                    </label>

                    <input id="forumTitle" type="text" name="title" maxlength="255" required
                        class="w-full border rounded-lg px-3 py-2 text-sm">

                </div>

                <!-- CATEGORY -->

                <div class="w-60">

                    <label class="block text-xs font-medium mb-1">

                        Category

                    </label>

                    <select id="forumCategory" name="forum_category_id" required
                        class="w-full border rounded-lg px-3 py-2 text-sm">

                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>">

                                <?php echo e($category->name); ?>


                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </select>

                </div>

                <!-- TYPE -->

                <input type="hidden" id="postType" name="post_type" value="text">

                <div class="flex rounded-xl bg-gray-100 p-1 w-48">

                    <button type="button" id="textTab"
                        class="flex-1 rounded-lg py-2 text-sm font-medium forum-tab-active">

                        Text

                    </button>

                    <?php if(in_array(auth()->user()->role, ['admin', 'officer'])): ?>
                        <button type="button" id="pollTab"
                            class="flex-1 rounded-lg py-2 text-sm font-medium forum-tab-inactive">

                            Poll

                        </button>
                    <?php endif; ?>

                </div>

                <!-- CONTENT -->

                <div id="contentContainer">

                    <label class="block text-xs font-medium mb-2">

                        Content

                    </label>

                    <div id="forumEditor" class="border rounded-lg min-h-[180px]">

                    </div>

                    <input type="hidden" id="forumBody" name="body">

                </div>

                <!-- IMAGE -->

                <div>

                    <label class="block text-xs font-medium mb-2">

                        Image (Optional)

                    </label>

                    <input id="postImage" type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                        class="w-full border rounded-lg px-3 py-2 text-sm">

                    <div id="imagePreview" class="hidden mt-3">

                        <img id="previewImage" class="rounded-lg border max-h-60 object-contain">

                    </div>

                </div>

                <!-- POLL -->

                <div id="pollOptionsContainer" class="hidden">

                    <div class="mb-4">

                        <label class="block text-xs font-medium mb-2">

                            Poll Question

                        </label>

                        <textarea id="pollQuestion" name="body" rows="3" class="w-full border rounded-lg px-3 py-2 text-sm"
                            placeholder="Ask your question here..."></textarea>

                    </div>

                    <div id="pollOptions" class="space-y-3">

                        <input type="text" name="options[]" placeholder="Option 1"
                            class="w-full border rounded-lg px-3 py-2 text-sm">

                        <input type="text" name="options[]" placeholder="Option 2"
                            class="w-full border rounded-lg px-3 py-2 text-sm">

                        <input type="text" name="options[]" placeholder="Option 3 (Optional)"
                            class="w-full border rounded-lg px-3 py-2 text-sm">

                        <input type="text" name="options[]" placeholder="Option 4 (Optional)"
                            class="w-full border rounded-lg px-3 py-2 text-sm">

                    </div>

                </div>

            </div>

            <!-- FOOTER -->

            <div class="flex justify-end gap-3 px-5 py-4 border-t">

                <button type="button" id="cancelCreatePost" class="border rounded-lg px-5 py-2 text-sm">

                    Cancel

                </button>

                <button id="forumSubmitButton" type="submit"
                    class="bg-[#123f5e] text-white rounded-lg px-6 py-2 text-sm">

                    Publish

                </button>

            </div>

        </form>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/forums/partials/create-post.blade.php ENDPATH**/ ?>