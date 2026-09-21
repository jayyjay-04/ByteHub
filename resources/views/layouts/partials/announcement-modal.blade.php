<div id="announcementModal" class="hidden fixed inset-0 z-50 bg-black/60 p-4 sm:p-6 items-center justify-center">

    <div class="relative flex flex-col bg-white rounded-3xl w-full max-w-4xl max-h-[90vh] overflow-hidden shadow-xl">

        <!-- Close -->

        <button id="closeAnnouncementModal" type="button"
            class="absolute top-5 right-6 text-3xl text-red-500 z-20 hover:text-red-700">

            ×

        </button>


        <!-- Cover -->

        <img id="announcementModalImage" class="w-full h-72 object-cover hidden shrink-0" alt="Announcement cover photo">

        <div id="announcementPlaceholder" class="w-full h-72 bg-[#597892] flex items-center justify-center shrink-0">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-24 h-24 text-white" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">

                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14-4H5m14 8H5" />

            </svg>

        </div>


        <!-- Body -->

        <div class="p-8 overflow-y-auto">

            <div class="flex justify-between items-start">

                <div class="min-w-0">

                    <h1 id="announcementModalTitle" class="text-4xl font-bold text-gray-900 break-words">

                    </h1>


                    <div class="mt-3 flex items-center gap-3 flex-wrap">

                        <span id="announcementPinned"
                            class="hidden rounded-full bg-[#123f5e] px-3 py-1 text-xs font-semibold text-white">

                            Pinned

                        </span>


                        <span id="announcementCategory"
                            class="rounded-full px-3 py-1 text-xs font-semibold bg-gray-100 text-gray-700">

                        </span>


                        <span id="announcementModalAuthor" class="text-sm text-gray-500">

                        </span>


                        <span id="announcementModalDate" class="text-sm text-gray-500">

                        </span>

                    </div>

                </div>

            </div>


            <!-- Announcement Body -->

            <div id="announcementModalBody" class="mt-8 whitespace-pre-line leading-8 text-gray-700">

            </div>


            <!-- Attachment -->

            <div id="attachmentContainer" class="hidden mt-10">

                <a id="announcementAttachment" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-3 rounded-xl border border-gray-300 px-5 py-3 hover:bg-gray-50">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#123f5e]" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828L18 9.828A4 4 0 0012.343 4.17L5.757 10.757a6 6 0 108.486 8.486L20.5 13" />

                    </svg>

                    Download Attachment

                </a>

            </div>

        </div>

    </div>

</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {

        const modal = document.getElementById('announcementModal');
        const closeModal = document.getElementById('closeAnnouncementModal');

        const modalImage = document.getElementById('announcementModalImage');
        const placeholder = document.getElementById('announcementPlaceholder');

        const modalTitle = document.getElementById('announcementModalTitle');
        const modalPinned = document.getElementById('announcementPinned');
        const modalCategory = document.getElementById('announcementCategory');
        const modalAuthor = document.getElementById('announcementModalAuthor');
        const modalDate = document.getElementById('announcementModalDate');
        const modalBody = document.getElementById('announcementModalBody');

        const attachmentContainer =
            document.getElementById('attachmentContainer');

        const announcementAttachment =
            document.getElementById('announcementAttachment');


        /*
        |--------------------------------------------------------------------------
        | Open Announcement Modal
        |--------------------------------------------------------------------------
        */

        document.querySelectorAll('.readAnnouncementBtn').forEach(function(button) {

            button.addEventListener('click', function() {

                const title = this.dataset.title || '';
                const body = this.dataset.body || '';
                const category = this.dataset.category || '';
                const pinned = this.dataset.pinned === '1';
                const author = this.dataset.author || 'Unknown';
                const date = this.dataset.date || '';
                const image = this.dataset.image || '';
                const attachment = this.dataset.attachment || '';


                /*
                |--------------------------------------------------------------------------
                | Basic Information
                |--------------------------------------------------------------------------
                */

                modalTitle.textContent = title;

                modalBody.textContent = body;

                modalAuthor.textContent = 'By ' + author;

                modalDate.textContent = date;


                /*
                |--------------------------------------------------------------------------
                | Pinned
                |--------------------------------------------------------------------------
                */

                if (pinned) {

                    modalPinned.classList.remove('hidden');

                } else {

                    modalPinned.classList.add('hidden');

                }


                /*
                |--------------------------------------------------------------------------
                | Category
                |--------------------------------------------------------------------------
                */

                modalCategory.textContent =
                    category.charAt(0).toUpperCase() + category.slice(1);

                modalCategory.className =
                    'rounded-full px-3 py-1 text-xs font-semibold';


                if (category === 'important') {

                    modalCategory.classList.add(
                        'bg-red-100',
                        'text-red-700'
                    );

                } else if (category === 'event') {

                    modalCategory.classList.add(
                        'bg-green-100',
                        'text-green-700'
                    );

                } else if (category === 'meeting') {

                    modalCategory.classList.add(
                        'bg-blue-100',
                        'text-blue-700'
                    );

                } else if (category === 'fees') {

                    modalCategory.classList.add(
                        'bg-yellow-100',
                        'text-yellow-700'
                    );

                } else {

                    modalCategory.classList.add(
                        'bg-gray-100',
                        'text-gray-700'
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | Cover Image
                |--------------------------------------------------------------------------
                */

                if (image) {

                    modalImage.src = image;

                    modalImage.classList.remove('hidden');

                    placeholder.classList.add('hidden');

                } else {

                    modalImage.src = '';

                    modalImage.classList.add('hidden');

                    placeholder.classList.remove('hidden');

                }


                /*
                |--------------------------------------------------------------------------
                | Attachment
                |--------------------------------------------------------------------------
                */

                if (attachment) {

                    announcementAttachment.href = attachment;

                    attachmentContainer.classList.remove('hidden');

                } else {

                    announcementAttachment.removeAttribute('href');

                    attachmentContainer.classList.add('hidden');

                }


                /*
                |--------------------------------------------------------------------------
                | Show Modal
                |--------------------------------------------------------------------------
                */

                modal.classList.remove('hidden');

                modal.classList.add('flex');

                document.body.classList.add('overflow-hidden');

            });

        });


        /*
        |--------------------------------------------------------------------------
        | Close Modal
        |--------------------------------------------------------------------------
        */

        function closeAnnouncementModal() {

            modal.classList.add('hidden');

            modal.classList.remove('flex');

            document.body.classList.remove('overflow-hidden');

        }


        closeModal.addEventListener('click', function() {

            closeAnnouncementModal();

        });


        /*
        |--------------------------------------------------------------------------
        | Close When Clicking Outside
        |--------------------------------------------------------------------------
        */

        modal.addEventListener('click', function(event) {

            if (event.target === modal) {

                closeAnnouncementModal();

            }

        });


        /*
        |--------------------------------------------------------------------------
        | Close With ESC
        |--------------------------------------------------------------------------
        */

        document.addEventListener('keydown', function(event) {

            if (
                event.key === 'Escape' &&
                !modal.classList.contains('hidden')
            ) {

                closeAnnouncementModal();

            }

        });

    });
</script>
