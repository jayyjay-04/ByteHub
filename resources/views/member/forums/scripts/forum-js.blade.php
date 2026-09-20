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

        const textTab = document.getElementById('textTab');

        const pollTab = document.getElementById('pollTab');

        const contentContainer = document.getElementById('contentContainer');

        const hiddenInput = document.getElementById('forumBody');

        const imageInput = document.getElementById('postImage');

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

            forumForm.action = "{{ route('forums.store') }}";

            formMethod.value = "POST";

            modalTitle.textContent = "Create Discussion";

            submitButton.textContent = "Publish";

            if (window.quill) {

                window.quill.root.innerHTML = "";

            }

            switchToText();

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
        function switchToText() {

            postType.value = "text";

            contentContainer.classList.remove("hidden");

            pollContainer.classList.add("hidden");

            if (textTab) {

                textTab.classList.add("forum-tab-active");
                textTab.classList.remove("forum-tab-inactive");

            }

            if (pollTab) {

                pollTab.classList.remove("forum-tab-active");
                pollTab.classList.add("forum-tab-inactive");

            }

            const pollQuestion = document.getElementById("pollQuestion");

            if (pollQuestion) {

                pollQuestion.disabled = true;

            }

            hiddenInput.disabled = false;

        }

        function switchToPoll() {

            if (!pollTab) {
                return;
            }

            postType.value = "poll";

            contentContainer.classList.add("hidden");

            pollContainer.classList.remove("hidden");

            pollTab.classList.add("forum-tab-active");
            pollTab.classList.remove("forum-tab-inactive");

            if (textTab) {

                textTab.classList.remove("forum-tab-active");
                textTab.classList.add("forum-tab-inactive");

            }

            const pollQuestion = document.getElementById("pollQuestion");

            if (pollQuestion) {

                pollQuestion.disabled = false;

            }

            hiddenInput.disabled = true;

        }

        textTab?.addEventListener("click", switchToText);

        pollTab?.addEventListener("click", switchToPoll);

        switchToText();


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

                    switchToPoll();

                } else {

                    switchToText();

                }

                window.quill.root.innerHTML = this.dataset.body;

                hiddenInput.value = this.dataset.body;

                openModal();

            });

        });

    });



    /*
|--------------------------------------------------------------------------
| Inline Edit Comment
|--------------------------------------------------------------------------
*/

    document.querySelectorAll('.editCommentBtn').forEach(button => {

        button.addEventListener('click', function() {

            const commentId = this.dataset.id;
            const currentContent = this.dataset.content;

            const commentContainer =
                document.querySelector(
                    `[data-comment-id="${commentId}"]`
                );

            if (!commentContainer) {

                console.error(
                    'Edit Comment: comment container not found.',
                    commentId
                );

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | Find content
            |--------------------------------------------------------------------------
            */

            let contentContainer =
                commentContainer.querySelector('.commentContent');


            if (!contentContainer) {

                contentContainer =
                    commentContainer.querySelector('.replyContent');

            }


            if (!contentContainer) {

                console.error(
                    'Edit Comment: content container not found.'
                );

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | Prevent duplicate edit fields
            |--------------------------------------------------------------------------
            */

            if (
                contentContainer.querySelector('.editCommentForm')
            ) {

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | Save original content
            |--------------------------------------------------------------------------
            */

            const originalHTML =
                contentContainer.innerHTML;


            /*
            |--------------------------------------------------------------------------
            | Create edit field
            |--------------------------------------------------------------------------
            */

            contentContainer.innerHTML = `

            <form
                method="POST"
                action="/forums/comments/${commentId}"
                class="editCommentForm w-full">

                <input
                    type="hidden"
                    name="_token"
                    value="{{ csrf_token() }}">

                <input
                    type="hidden"
                    name="_method"
                    value="PUT">


                <textarea
                    name="content"
                    rows="3"
                    required
                    class="block w-full resize-none rounded-xl border border-gray-300 px-3 py-2.5 text-xs text-gray-700 focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/20 sm:px-4 sm:py-3 sm:text-sm"
                ></textarea>


                <div class="mt-2 flex justify-end gap-2">

                    <button
                        type="button"
                        class="cancelEditComment rounded-lg border border-gray-300 px-4 py-2 text-xs text-gray-600 transition hover:bg-gray-50 sm:text-sm">

                        Cancel

                    </button>


                    <button
                        type="submit"
                        class="rounded-lg bg-[#123f5e] px-4 py-2 text-xs font-medium text-white transition hover:bg-[#0f3650] sm:px-5 sm:text-sm">

                        Save

                    </button>

                </div>

            </form>

        `;


            /*
            |--------------------------------------------------------------------------
            | Load existing text
            |--------------------------------------------------------------------------
            */

            const textarea =
                contentContainer.querySelector('textarea');


            if (textarea) {

                textarea.value = currentContent;

                textarea.focus();

                textarea.setSelectionRange(
                    textarea.value.length,
                    textarea.value.length
                );

            }


            /*
            |--------------------------------------------------------------------------
            | Cancel
            |--------------------------------------------------------------------------
            */

            const cancelButton =
                contentContainer.querySelector(
                    '.cancelEditComment'
                );


            if (cancelButton) {

                cancelButton.addEventListener(
                    'click',
                    function() {

                        contentContainer.innerHTML =
                            originalHTML;

                    }
                );

            }

        });

    });
</script>

<script>
    function togglePostMenu(postId) {

        const menu = document.getElementById(
            'postMenu' + postId
        );


        document
            .querySelectorAll('[id^="postMenu"]')
            .forEach(function(item) {

                if (item.id !== 'postMenu' + postId) {

                    item.classList.add('hidden');

                }

            });


        menu.classList.toggle('hidden');

    }


    function openDeletePostModal(url) {

        const modal = document.getElementById(
            'deletePostModal'
        );


        const form = document.getElementById(
            'deletePostForm'
        );


        form.action = url;


        modal.classList.remove('hidden');

        modal.classList.add('flex');

    }


    function closeDeletePostModal() {

        const modal = document.getElementById(
            'deletePostModal'
        );


        modal.classList.add('hidden');

        modal.classList.remove('flex');

    }


    document.addEventListener(
        'click',
        function(event) {

            if (
                !event.target.closest('[id^="postMenu"]') &&
                !event.target.closest('button[onclick^="togglePostMenu"]')
            ) {

                document
                    .querySelectorAll('[id^="postMenu"]')
                    .forEach(function(menu) {

                        menu.classList.add('hidden');

                    });

            }

        }
    );


    document
        .getElementById('deletePostModal')
        ?.addEventListener(
            'click',
            function(event) {

                if (
                    event.target === this
                ) {

                    closeDeletePostModal();

                }

            }
        );
</script>

<style>
    .forum-tab-active {
        background-color: #123f5e;
        color: white;
    }

    .forum-tab-inactive {
        background-color: transparent;
        color: #6b7280;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        /*
        |--------------------------------------------------------------------------
        | Infinite Forum Feed
        |--------------------------------------------------------------------------
        */

        const forumFeed = document.getElementById('forumFeed');

        const loadMoreContainer =
            document.getElementById('forumLoadMore');

        if (!forumFeed || !loadMoreContainer) {
            return;
        }

        const spinner =
            document.getElementById('forumLoadingSpinner');

        let nextPage = 2;

        let loading = false;

        let hasMorePages = true;


        /*
        |--------------------------------------------------------------------------
        | Load Next Page
        |--------------------------------------------------------------------------
        */

        async function loadMorePosts() {

            if (loading || !hasMorePages) {
                return;
            }

            loading = true;

            if (spinner) {
                spinner.classList.remove('hidden');
                spinner.classList.add('flex');
            }


            try {

                const currentUrl =
                    new URL(window.location.href);

                currentUrl.searchParams.set(
                    'page',
                    nextPage
                );


                const response =
                    await fetch(currentUrl.toString(), {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'text/html'
                        }
                    });


                if (!response.ok) {
                    throw new Error(
                        'Failed to load more forum posts.'
                    );
                }


                const html =
                    await response.text();


                const parser =
                    new DOMParser();

                const documentFragment =
                    parser.parseFromString(
                        html,
                        'text/html'
                    );


                const newPosts =
                    documentFragment.querySelectorAll(
                        '#forumFeed > *'
                    );


                if (newPosts.length === 0) {

                    hasMorePages = false;

                    loadMoreContainer.remove();

                    return;

                }


                newPosts.forEach(post => {

                    forumFeed.appendChild(post);

                });


                /*
                |--------------------------------------------------------------------------
                | Determine Whether More Pages Exist
                |--------------------------------------------------------------------------
                */

                const nextLoadMore =
                    documentFragment.querySelector(
                        '#forumLoadMore'
                    );


                if (!nextLoadMore) {

                    hasMorePages = false;

                    loadMoreContainer.remove();

                } else {

                    nextPage++;

                }


            } catch (error) {

                console.error(
                    'Forum infinite scroll error:',
                    error
                );

            } finally {

                loading = false;

                if (spinner) {

                    spinner.classList.add('hidden');
                    spinner.classList.remove('flex');

                }

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Detect Bottom of Feed
        |--------------------------------------------------------------------------
        */

        const forumScrollContainer =
            document.getElementById('forumScrollContainer');


        const observer =
            new IntersectionObserver(
                entries => {

                    if (entries[0].isIntersecting) {

                        loadMorePosts();

                    }

                }, {
                    root: forumScrollContainer,
                    rootMargin: '500px',
                    threshold: 0
                }
            );


        observer.observe(loadMoreContainer);

    });
</script>
