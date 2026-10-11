<div id="announcementModal" class="hidden fixed inset-0 z-50 bg-black/60 p-4 sm:p-6 items-center justify-center">

    <div class="relative flex flex-col bg-white rounded-3xl w-full max-w-4xl max-h-[90vh] overflow-hidden shadow-xl">

        <!-- Close -->

        <button id="closeAnnouncementModal" type="button"
            class="absolute top-5 right-6 text-3xl text-red-500 z-20 hover:text-red-700">

            ×

        </button>


        <!-- Cover -->

        <div id="announcementCoverContainer" class="hidden">

            <img id="announcementModalImage" class="w-full h-72 object-cover" alt="Announcement cover photo">

            <div id="announcementPlaceholder"
                class="hidden w-full h-72 bg-[#597892] items-center justify-center shrink-0">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-24 h-24 text-white" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14-4H5m14 8H5" />

                </svg>

            </div>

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


            <!-- Meeting Details -->

            <div id="meetingDetailsContainer" class="hidden mt-8 rounded-2xl border border-blue-200 bg-blue-50 p-5">

                <div class="flex items-center gap-3 mb-4">

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-700" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                        </svg>

                    </div>

                    <div>

                        <h3 class="font-semibold text-gray-900">
                            Meeting Details
                        </h3>

                        <p class="text-xs text-gray-500">
                            Date and time for this meeting
                        </p>

                    </div>

                </div>


                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                    <!-- Date -->

                    <div class="rounded-xl bg-white border border-blue-100 p-4">

                        <p class="text-xs font-medium text-gray-500">
                            Date
                        </p>

                        <p id="meetingDate" class="mt-1 font-semibold text-gray-900">

                        </p>

                    </div>


                    <!-- Start Time -->

                    <div class="rounded-xl bg-white border border-blue-100 p-4">

                        <p class="text-xs font-medium text-gray-500">
                            Start Time
                        </p>

                        <p id="meetingStartTime" class="mt-1 font-semibold text-gray-900">

                        </p>

                    </div>


                    <!-- End Time -->

                    <div class="rounded-xl bg-white border border-blue-100 p-4">

                        <p class="text-xs font-medium text-gray-500">
                            End Time
                        </p>

                        <p id="meetingEndTime" class="mt-1 font-semibold text-gray-900">

                        </p>

                    </div>

                </div>


                <!-- Meeting Link -->

                <div class="mt-4">

                    <a id="meetingLink" href="#" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#123f5e] px-5 py-3 text-sm font-semibold text-white hover:bg-[#0e324b] transition">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.828 10.172a4 4 0 010 5.656l-1.172 1.172a4 4 0 01-5.656-5.656l1.172-1.172m3-3l1.172-1.172a4 4 0 015.656 5.656l-1.172 1.172M8.5 15.5l7-7" />

                        </svg>

                        Join Meeting

                    </a>

                </div>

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

        const modal =
            document.getElementById('announcementModal');

        const closeModal =
            document.getElementById('closeAnnouncementModal');

        const coverContainer =
            document.getElementById('announcementCoverContainer');

        const modalImage =
            document.getElementById('announcementModalImage');

        const placeholder =
            document.getElementById('announcementPlaceholder');

        const modalTitle =
            document.getElementById('announcementModalTitle');

        const modalPinned =
            document.getElementById('announcementPinned');

        const modalCategory =
            document.getElementById('announcementCategory');

        const modalAuthor =
            document.getElementById('announcementModalAuthor');

        const modalDate =
            document.getElementById('announcementModalDate');

        const modalBody =
            document.getElementById('announcementModalBody');

        const attachmentContainer =
            document.getElementById('attachmentContainer');

        const announcementAttachment =
            document.getElementById('announcementAttachment');

        const meetingDetailsContainer =
            document.getElementById('meetingDetailsContainer');

        const meetingDate =
            document.getElementById('meetingDate');

        const meetingStartTime =
            document.getElementById('meetingStartTime');

        const meetingEndTime =
            document.getElementById('meetingEndTime');

        const meetingLink =
            document.getElementById('meetingLink');


        /*
        |--------------------------------------------------------------------------
        | Open Announcement Modal
        |--------------------------------------------------------------------------
        */

        document
            .querySelectorAll('.readAnnouncementBtn')
            .forEach(function(button) {

                button.addEventListener('click', function() {

                    const title =
                        this.dataset.title || '';

                    const body =
                        this.dataset.body || '';

                    const category =
                        this.dataset.category || '';

                    const pinned =
                        this.dataset.pinned === '1';

                    const author =
                        this.dataset.author || 'Unknown';

                    const date =
                        this.dataset.date || '';

                    const image =
                        this.dataset.image || '';

                    const attachment =
                        this.dataset.attachment || '';


                    /*
                    |--------------------------------------------------------------------------
                    | Meeting Information
                    |--------------------------------------------------------------------------
                    */

                    const isMeeting =
                        category === 'meeting';

                    const meetingDateValue =
                        this.dataset.meetingDate || '';

                    const startTime =
                        this.dataset.startTime || '';

                    const endTime =
                        this.dataset.endTime || '';

                    const meetingLinkValue =
                        this.dataset.meetingLink || '';


                    /*
                    |--------------------------------------------------------------------------
                    | Basic Information
                    |--------------------------------------------------------------------------
                    */

                    modalTitle.textContent =
                        title;

                    modalBody.textContent =
                        body;

                    modalAuthor.textContent =
                        'By ' + author;

                    modalDate.textContent =
                        date;


                    /*
                    |--------------------------------------------------------------------------
                    | Pinned
                    |--------------------------------------------------------------------------
                    */

                    if (pinned) {

                        modalPinned.classList.remove(
                            'hidden'
                        );

                    } else {

                        modalPinned.classList.add(
                            'hidden'
                        );

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Category
                    |--------------------------------------------------------------------------
                    */

                    modalCategory.textContent =
                        category.charAt(0).toUpperCase() +
                        category.slice(1);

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
                    |
                    | Meeting announcements have:
                    |
                    | - No cover photo
                    | - No placeholder
                    | - No empty cover space
                    |
                    */

                    if (isMeeting) {

                        coverContainer.classList.add(
                            'hidden'
                        );

                        modalImage.src = '';

                        modalImage.classList.add(
                            'hidden'
                        );

                        placeholder.classList.add(
                            'hidden'
                        );

                        placeholder.classList.remove(
                            'flex'
                        );

                    } else {

                        coverContainer.classList.remove(
                            'hidden'
                        );

                        if (image) {

                            modalImage.src =
                                image;

                            modalImage.classList.remove(
                                'hidden'
                            );

                            placeholder.classList.add(
                                'hidden'
                            );

                            placeholder.classList.remove(
                                'flex'
                            );

                        } else {

                            modalImage.src = '';

                            modalImage.classList.add(
                                'hidden'
                            );

                            placeholder.classList.remove(
                                'hidden'
                            );

                            placeholder.classList.add(
                                'flex'
                            );

                        }

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Attachment
                    |--------------------------------------------------------------------------
                    */

                    if (attachment) {

                        announcementAttachment.href =
                            attachment;

                        attachmentContainer.classList.remove(
                            'hidden'
                        );

                    } else {

                        announcementAttachment
                            .removeAttribute('href');

                        attachmentContainer.classList.add(
                            'hidden'
                        );

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Meeting Details
                    |--------------------------------------------------------------------------
                    */

                    if (
                        isMeeting &&
                        meetingDateValue &&
                        startTime &&
                        endTime &&
                        meetingLinkValue
                    ) {

                        meetingDate.textContent =
                            meetingDateValue;

                        meetingStartTime.textContent =
                            startTime;

                        meetingEndTime.textContent =
                            endTime;

                        meetingLink.href =
                            meetingLinkValue;

                        meetingDetailsContainer.classList.remove(
                            'hidden'
                        );

                    } else {

                        meetingDate.textContent =
                            '';

                        meetingStartTime.textContent =
                            '';

                        meetingEndTime.textContent =
                            '';

                        meetingLink.removeAttribute(
                            'href'
                        );

                        meetingDetailsContainer.classList.add(
                            'hidden'
                        );

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Show Modal
                    |--------------------------------------------------------------------------
                    */

                    modal.classList.remove(
                        'hidden'
                    );

                    modal.classList.add(
                        'flex'
                    );

                    document.body.classList.add(
                        'overflow-hidden'
                    );

                });

            });


        /*
        |--------------------------------------------------------------------------
        | Close Modal
        |--------------------------------------------------------------------------
        */

        function closeAnnouncementModal() {

            modal.classList.add(
                'hidden'
            );

            modal.classList.remove(
                'flex'
            );

            document.body.classList.remove(
                'overflow-hidden'
            );

        }


        closeModal.addEventListener(
            'click',
            function() {

                closeAnnouncementModal();

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Close When Clicking Outside
        |--------------------------------------------------------------------------
        */

        modal.addEventListener(
            'click',
            function(event) {

                if (event.target === modal) {

                    closeAnnouncementModal();

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Close With ESC
        |--------------------------------------------------------------------------
        */

        document.addEventListener(
            'keydown',
            function(event) {

                if (
                    event.key === 'Escape' &&
                    !modal.classList.contains('hidden')
                ) {

                    closeAnnouncementModal();

                }

            }
        );

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/partials/announcement-modal.blade.php ENDPATH**/ ?>