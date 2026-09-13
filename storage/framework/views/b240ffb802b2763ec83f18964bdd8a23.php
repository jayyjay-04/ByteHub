<div id="editPostModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">

    <div class="flex w-full max-w-2xl max-h-[85vh] flex-col overflow-hidden rounded-2xl bg-white shadow-xl">

        <!-- Header -->

        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">

            <div>

                <h2 class="text-2xl font-semibold text-gray-900">

                    Edit Discussion

                </h2>

                <p class="mt-1 text-sm text-gray-500">

                    Update your discussion details.

                </p>

            </div>

            <button type="button" onclick="closeEditPostModal()"
                class="text-3xl leading-none text-gray-500 transition hover:text-red-500">

                ×

            </button>

        </div>


        <form id="editForumForm" method="POST" enctype="multipart/form-data"
            class="flex flex-1 flex-col overflow-hidden">

            <?php echo csrf_field(); ?>

            <?php echo method_field('PUT'); ?>


            <div class="flex-1 overflow-y-auto px-5 py-4 space-y-4">

                <!-- TITLE -->

                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">

                        Title

                    </label>

                    <input id="editForumTitle" type="text" name="title" maxlength="255" required
                        placeholder="Enter a discussion title..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-[#123f5e] focus:ring-2 focus:ring-[#123f5e]/20">

                </div>


                <!-- CATEGORY -->

                <div class="w-64">

                    <label class="mb-2 block text-sm font-medium text-gray-700">

                        Category

                    </label>

                    <select id="editForumCategory" name="forum_category_id" required
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-[#123f5e] focus:ring-2 focus:ring-[#123f5e]/20">

                        <?php $__currentLoopData = $categories->sortBy(fn($category) => strtolower($category->name) === 'others' ? 1 : 0); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>">

                                <?php echo e($category->name); ?>


                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </select>

                </div>


                <!-- CONTENT -->

                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">

                        Content

                    </label>

                    <div class="overflow-hidden rounded-xl border border-gray-300 bg-white">

                        <div id="editForumEditor" class="min-h-[180px] text-sm">

                        </div>

                    </div>

                    <input type="hidden" id="editForumBody" name="body">

                </div>


                <!-- IMAGE -->

                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">

                        Replace Image

                    </label>

                    <input id="editPostImage" type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                        class="block w-full text-sm text-gray-600
                        file:mr-4 file:rounded-lg file:border-0
                        file:bg-[#123f5e] file:px-4 file:py-2
                        file:text-sm file:font-medium file:text-white
                        hover:file:bg-[#0f3550]">

                    <p class="mt-2 text-xs text-gray-400">

                        Leave this empty if you want to keep the current image.

                    </p>

                </div>

            </div>


            <!-- FOOTER -->

            <div class="shrink-0 flex justify-end gap-3 border-t px-5 py-3">

                <button type="button" onclick="closeEditPostModal()" class="border rounded-lg px-5 py-2 text-sm">

                    Cancel

                </button>

                <button type="submit" class="bg-[#123f5e] text-white rounded-lg px-6 py-2 text-sm">

                    Save Changes

                </button>

            </div>

        </form>

    </div>

</div>


<style>
    #editPostModal .ql-toolbar.ql-snow {

        border: none !important;

        border-bottom: 1px solid #e5e7eb !important;

        background: #f9fafb;

        padding: 10px 12px;

    }

    #editPostModal .ql-container.ql-snow {

        border: none !important;

        font-size: 14px;

    }

    #editPostModal .ql-editor {

        min-height: 140px;

        padding: 18px;

        line-height: 1.7;

    }

    #editPostModal .ql-editor.ql-blank::before {

        color: #9ca3af;

        font-style: normal;

    }
</style>


<script>
    let editQuill;


    document.addEventListener('DOMContentLoaded', function() {

        editQuill = new Quill('#editForumEditor', {

            theme: 'snow',

            placeholder: 'Write your discussion...',

            modules: {

                toolbar: [

                    ['bold', 'italic', 'underline'],

                    [{
                        header: [1, 2, 3, false]
                    }],

                    [{
                            list: 'ordered'
                        },
                        {
                            list: 'bullet'
                        }
                    ],

                    ['link'],

                    ['clean']

                ]

            }

        });


        editQuill.on('text-change', function() {

            document.getElementById('editForumBody').value =
                editQuill.root.innerHTML;

        });


        document
            .getElementById('editForumForm')
            .addEventListener('submit', function() {

                document.getElementById('editForumBody').value =
                    editQuill.root.innerHTML;

            });

    });


    window.openEditPostModal = function(button) {

        const modal =
            document.getElementById('editPostModal');

        const form =
            document.getElementById('editForumForm');

        const title =
            button.dataset.title;

        const categoryId =
            button.dataset.category;

        const body =
            atob(button.dataset.body);

        const updateUrl =
            button.dataset.url;


        form.action = updateUrl;


        document
            .getElementById('editForumTitle')
            .value = title;


        document
            .getElementById('editForumCategory')
            .value = categoryId;


        document
            .getElementById('editForumBody')
            .value = body;


        if (editQuill) {

            editQuill.root.innerHTML = body;

        }


        modal.classList.remove('hidden');

        modal.classList.add('flex');

    };


    window.closeEditPostModal = function() {

        const modal =
            document.getElementById('editPostModal');

        modal.classList.add('hidden');

        modal.classList.remove('flex');

    };
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/forums/partials/edit-post-modal.blade.php ENDPATH**/ ?>