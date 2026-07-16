<script>
    document.addEventListener('DOMContentLoaded', () => {

        /*
        |--------------------------------------------------------------------------
        | Elements
        |--------------------------------------------------------------------------
        */

        const modal = document.getElementById('createPostModal');

        const openBtn = document.getElementById('createPostBtn');

        const emptyBtn = document.getElementById('emptyCreatePostBtn');

        const closeBtn = document.getElementById('closeCreatePostModal');

        const cancelBtn = document.getElementById('cancelCreatePost');

        const forumForm = document.getElementById('forumForm');

        const formMethod = document.getElementById('formMethod');

        const modalTitle = document.getElementById('forumModalTitle');

        const submitButton = document.getElementById('forumSubmitButton');

        const titleInput = document.getElementById('forumTitle');

        const categoryInput = document.getElementById('forumCategory');

        const postType = document.getElementById('postType');

        const hiddenInput = document.getElementById('forumBody');

        const imageInput = document.getElementById('postImage');

        const imagePreview = document.getElementById('imagePreview');

        const previewImage = document.getElementById('previewImage');

        const pollContainer = document.getElementById('pollOptionsContainer');

        const pollOptions = document.getElementById('pollOptions');

        const addOptionBtn = document.getElementById('addPollOption');

        /*
        |--------------------------------------------------------------------------
        | Modal Functions
        |--------------------------------------------------------------------------
        */

        function openModal() {

            modal.classList.remove('hidden');

        }

        function closeModal() {

            modal.classList.add('hidden');

        }

        function resetForumForm() {

            forumForm.reset();

            forumForm.action = "<?php echo e(route('forums.store')); ?>";

            formMethod.value = "POST";

            modalTitle.textContent = "Create Discussion";

            submitButton.textContent = "Publish";

            if (window.quill) {

                window.quill.root.innerHTML = "";

            }

            hiddenInput.value = "";

            imagePreview.classList.add('hidden');

            pollContainer.classList.add('hidden');

            while (pollOptions.children.length > 2) {

                pollOptions.removeChild(pollOptions.lastChild);

            }

        }

        /*
        |--------------------------------------------------------------------------
        | Open / Close
        |--------------------------------------------------------------------------
        */

        if (openBtn) {

            openBtn.addEventListener('click', () => {

                resetForumForm();

                openModal();

            });

        }

        if (emptyBtn) {

            emptyBtn.addEventListener('click', () => {

                resetForumForm();

                openModal();

            });

        }

        if (closeBtn) {

            closeBtn.addEventListener('click', closeModal);

        }

        if (cancelBtn) {

            cancelBtn.addEventListener('click', closeModal);

        }

        if (modal) {

            modal.addEventListener('click', function(e) {

                if (e.target === modal) {

                    closeModal();

                }

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Quill
        |--------------------------------------------------------------------------
        */

        if (document.getElementById('forumEditor')) {

            window.quill = new Quill('#forumEditor', {

                theme: 'snow',

                placeholder: 'Share your thoughts...',

                modules: {

                    toolbar: [

                        [{
                            header: [1, 2, 3, false]
                        }],

                        ['bold', 'italic', 'underline', 'strike'],

                        [{
                            color: []
                        }, {
                            background: []
                        }],

                        [{
                            list: 'ordered'
                        }, {
                            list: 'bullet'
                        }],

                        ['blockquote', 'code-block'],

                        ['link'],

                        ['clean']

                    ]

                }

            });

            window.quill.on('text-change', function() {

                hiddenInput.value = window.quill.root.innerHTML;

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Poll
        |--------------------------------------------------------------------------
        */

        if (postType) {

            postType.addEventListener('change', function() {

                if (this.value === "poll") {

                    pollContainer.classList.remove('hidden');

                } else {

                    pollContainer.classList.add('hidden');

                }

            });

        }

        if (addOptionBtn) {

            addOptionBtn.addEventListener('click', function() {

                const total = pollOptions.querySelectorAll('input').length;

                if (total >= 10) {

                    alert("Maximum of 10 options.");

                    return;

                }

                const input = document.createElement('input');

                input.type = "text";

                input.name = "options[]";

                input.placeholder = "Option " + (total + 1);

                input.className = "w-full border rounded-lg px-3 py-2 text-sm";

                pollOptions.appendChild(input);

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Image Preview
        |--------------------------------------------------------------------------
        */

        if (imageInput) {

            imageInput.addEventListener('change', function() {

                const file = this.files[0];

                if (!file) {

                    imagePreview.classList.add('hidden');

                    return;

                }

                previewImage.src = URL.createObjectURL(file);

                imagePreview.classList.remove('hidden');

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Post Menu
        |--------------------------------------------------------------------------
        */

        document.addEventListener('click', () => {

            document.querySelectorAll('.postMenu').forEach(menu => {

                menu.classList.add('hidden');

            });

        });

        /*
        |--------------------------------------------------------------------------
        | Edit Discussion
        |--------------------------------------------------------------------------
        */

        document.querySelectorAll('.editPostBtn').forEach(button => {

            button.addEventListener('click', function() {

                resetForumForm();

                modalTitle.textContent = "Edit Discussion";

                submitButton.textContent = "Update Discussion";

                forumForm.action = "/forums/" + this.dataset.id;

                formMethod.value = "PUT";

                titleInput.value = this.dataset.title;

                categoryInput.value = this.dataset.category;

                postType.value = this.dataset.type;

                if (this.dataset.type === "poll") {

                    pollContainer.classList.remove('hidden');

                }

                window.quill.root.innerHTML = this.dataset.body;

                hiddenInput.value = this.dataset.body;

                openModal();

            });

        });

    });

    /*
|--------------------------------------------------------------------------
| Edit Comment Modal
|--------------------------------------------------------------------------
*/

    const editCommentModal = document.getElementById('editCommentModal');

    const editCommentForm = document.getElementById('editCommentForm');

    const editCommentContent = document.getElementById('editCommentContent');

    document.querySelectorAll('.editCommentBtn').forEach(button => {

        button.addEventListener('click', function() {

            editCommentForm.action = "/forums/comments/" + this.dataset.id;

            editCommentContent.value = this.dataset.content;

            editCommentModal.classList.remove('hidden');

        });

    });

    document.getElementById('closeCommentModal')?.addEventListener('click', function() {

        editCommentModal.classList.add('hidden');

    });

    document.getElementById('cancelCommentEdit')?.addEventListener('click', function() {

        editCommentModal.classList.add('hidden');

    });

    editCommentModal?.addEventListener('click', function(e) {

        if (e.target === editCommentModal) {

            editCommentModal.classList.add('hidden');

        }

    });

    /*
|--------------------------------------------------------------------------
| Report Post Modal
|--------------------------------------------------------------------------
*/

    const reportModal = document.getElementById('reportModal');

    const reportForm = document.getElementById('reportForm');


    window.openReportModal = function(postId) {

        reportForm.action = "/forums/" + postId + "/report";


        reportModal.classList.remove('hidden');

        reportModal.classList.add('flex');

    };



    window.closeReportModal = function() {

        reportModal.classList.remove('flex');

        reportModal.classList.add('hidden');

    };



    if (reportModal) {

        reportModal.addEventListener('click', function(e) {

            if (e.target === reportModal) {

                closeReportModal();

            }

        });

    }
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/forums/scripts/forum-js.blade.php ENDPATH**/ ?>