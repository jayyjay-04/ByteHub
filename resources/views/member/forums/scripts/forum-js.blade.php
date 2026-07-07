<script>
    document.addEventListener('DOMContentLoaded', () => {

        const modal = document.getElementById('createPostModal');

        const openBtn = document.getElementById('createPostBtn');

        const emptyBtn = document.getElementById('emptyCreatePostBtn');

        const closeBtn = document.getElementById('closeCreatePostModal');

        const cancelBtn = document.getElementById('cancelCreatePost');

        function openModal() {

            modal.classList.remove('hidden');

        }

        function closeModal() {

            modal.classList.add('hidden');

        }

        if (openBtn) {

            openBtn.addEventListener('click', openModal);

        }

        if (emptyBtn) {

            emptyBtn.addEventListener('click', openModal);

        }

        if (closeBtn) {

            closeBtn.addEventListener('click', closeModal);

        }

        if (cancelBtn) {

            cancelBtn.addEventListener('click', closeModal);

        }

        modal.addEventListener('click', function(e) {

            if (e.target === modal) {

                closeModal();

            }

        });

        /*
        |--------------------------------------------------------------------------
        | Quill Editor
        |--------------------------------------------------------------------------
        */

        const editor = document.getElementById('forumEditor');

        if (editor) {

            const quill = new Quill('#forumEditor', {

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

            const hiddenInput = document.getElementById('forumBody');

            quill.on('text-change', () => {

                hiddenInput.value = quill.root.innerHTML;

            });

        }

        /*
|--------------------------------------------------------------------------
| Poll Options
|--------------------------------------------------------------------------
*/

        const postType = document.getElementById('postType');

        const pollContainer = document.getElementById('pollOptionsContainer');

        const addOptionBtn = document.getElementById('addPollOption');

        const pollOptions = document.getElementById('pollOptions');

        if (postType) {

            postType.addEventListener('change', function() {

                if (this.value === 'poll') {

                    pollContainer.classList.remove('hidden');

                } else {

                    pollContainer.classList.add('hidden');

                }

            });

        }

        if (addOptionBtn) {

            addOptionBtn.addEventListener('click', () => {

                const totalOptions = pollOptions.querySelectorAll('input').length;

                if (totalOptions >= 10) {

                    alert('Maximum of 10 poll options.');

                    return;

                }

                const input = document.createElement('input');

                input.type = 'text';

                input.name = 'options[]';

                input.placeholder = 'Option ' + (totalOptions + 1);

                input.className =
                    'w-full border rounded-lg px-4 py-2 text-sm mt-3';

                pollOptions.appendChild(input);

            });

        }

    });
</script>
