<div id="eventDetailsModal" class="hidden fixed inset-0 bg-black/30 flex items-center justify-center z-50">

    <div class="bg-white w-[920px] rounded-xl shadow-xl p-5">

        <!-- HEADER -->

        <div class="flex justify-between items-center mb-4">

            <h2 class="text-xl font-bold text-gray-800">

                Event Details

            </h2>

            <button onclick="closeEventDetailsModal()" class="text-red-500 text-2xl font-bold">

                ×

            </button>

        </div>

        <hr class="mb-5">

        <!-- MAIN CONTENT -->

        <div class="grid grid-cols-[240px_1fr] gap-4">

            <!-- LEFT POSTER -->

            <div id="detailsPosterContainer"
                class="w-full h-[300px] border rounded-lg flex items-center justify-center bg-gray-50 overflow-hidden">

                <img id="detailsPoster" class="hidden w-full h-full object-cover">

                <span id="detailsNoPoster" class="text-gray-400 text-sm font-medium">

                    No Poster

                </span>

            </div>

            <!-- RIGHT DETAILS -->

            <div>

                <!-- STATUS -->

                <div class="mb-2">

                    <span id="detailsEventStatusBadge" class="px-3 py-1 text-[10px] rounded bg-blue-100 text-blue-700">

                        Upcoming

                    </span>

                </div>

                <!-- TITLE -->

                <h2 id="detailsTitle" class="text-3xl font-bold text-gray-800 mb-1">

                    Event Title

                </h2>

                <!-- SHORT DESCRIPTION -->

                <p id="detailsSubtitle" class="text-sm text-gray-500 mb-4">

                    Event subtitle

                </p>

                <!-- TOP INFO GRID -->

                <div class="grid grid-cols-3 gap-3 mb-3">

                    <!-- DATE -->

                    <div class="border rounded-lg p-3">

                        <div class="flex gap-2">

                            <img src="<?php echo e(asset('Images/event-mngt-imgs/calendar_.png')); ?>"
                                class="w-7 h-7 object-contain">

                            <div>

                                <p class="text-xs font-semibold">

                                    Date

                                </p>

                                <p id="detailsDate" class="text-xs text-gray-500">

                                    -

                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- TIME -->

                    <div class="border rounded-lg p-3">

                        <div class="flex gap-2">

                            <img src="<?php echo e(asset('Images/event-mngt-imgs/clock.png')); ?>" class="w-7 h-7 object-contain">

                            <div>

                                <p class="text-xs font-semibold">

                                    Time

                                </p>

                                <p id="detailsTime" class="text-xs text-gray-500">

                                    -

                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- LOCATION -->

                    <div class="border rounded-lg p-3">

                        <div class="flex gap-2">

                            <img src="<?php echo e(asset('Images/event-mngt-imgs/location (1).png')); ?>"
                                class="w-7 h-7 object-contain">

                            <div>

                                <p class="text-xs font-semibold">

                                    Location

                                </p>

                                <p id="detailsVenue" class="text-xs text-gray-500">

                                    -

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- BOTTOM INFO GRID -->

                <div class="grid grid-cols-3 gap-3 mb-4">

                    <!-- REGISTRATION -->

                    <div class="border rounded-lg p-3">

                        <div class="flex gap-2">

                            <img src="<?php echo e(asset('Images/event-mngt-imgs/ticket.png')); ?>" class="w-7 h-7 object-contain">

                            <div>

                                <p class="text-xs font-semibold">

                                    Registration

                                </p>

                                <p id="detailsRegistrationStatus" class="text-xs text-gray-500">

                                    -

                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- PARTICIPANTS -->

                    <div class="border rounded-lg p-3">

                        <div class="flex gap-2">

                            <img src="<?php echo e(asset('Images/event-mngt-imgs/group_filled.png')); ?>"
                                class="w-7 h-7 object-contain">

                            <div>

                                <p class="text-xs font-semibold">

                                    Participants

                                </p>

                                <p id="detailsParticipants" class="text-xs text-gray-500">

                                    -

                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- STATUS -->

                    <div class="border rounded-lg p-3">

                        <div class="flex gap-2">

                            <img src="<?php echo e(asset('Images/event-mngt-imgs/save_filled.png')); ?>"
                                class="w-7 h-7 object-contain">

                            <div>

                                <p class="text-xs font-semibold">

                                    Status

                                </p>

                                <p id="detailsStatus" class="text-xs text-gray-500">

                                    -

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- DESCRIPTION -->

        <div class="mt-4">

            <p class="font-semibold text-sm mb-2">

                Description

            </p>

            <p id="detailsDescription" class="text-xs text-gray-600 leading-relaxed">

                -

            </p>

        </div>

    </div>

</div>


<script>
    function openEventDetailsModal(

        title,
        description,
        poster,
        date,
        time,
        venue,
        participants,
        registrationStatus,
        eventStatus

    ) {

        document.getElementById('detailsTitle').innerText = title;

        document.getElementById('detailsSubtitle').innerText =
            description.substring(0, 60);

        document.getElementById('detailsDate').innerText = date;

        document.getElementById('detailsTime').innerText = time;

        document.getElementById('detailsVenue').innerText = venue;

        document.getElementById('detailsParticipants').innerText = participants;

        let registrationBadge = '';

        if (registrationStatus === 'Open') {

            registrationBadge =
                '<span class="px-2 py-1 rounded bg-green-100 text-green-700 text-[11px]">Open</span>';

        } else if (registrationStatus === 'Closed') {

            registrationBadge =
                '<span class="px-2 py-1 rounded bg-red-100 text-red-700 text-[11px]">Closed</span>';

        } else {

            registrationBadge =
                '<span class="px-2 py-1 rounded bg-blue-100 text-blue-700 text-[11px]">' +
                registrationStatus +
                '</span>';

        }

        document.getElementById('detailsRegistrationStatus').innerHTML =
            registrationBadge;

        document.getElementById('detailsStatus').innerText =
            eventStatus;

        document.getElementById('detailsDescription').innerText =
            description;

        const posterImage = document.getElementById('detailsPoster');

        const noPoster = document.getElementById('detailsNoPoster');

        if (poster && poster !== '') {

            posterImage.src = poster;

            posterImage.classList.remove('hidden');

            noPoster.classList.add('hidden');

        } else {

            posterImage.removeAttribute('src');

            posterImage.classList.add('hidden');

            noPoster.classList.remove('hidden');

        }

        document.getElementById('detailsEventStatusBadge')
            .innerText = eventStatus;

        document.getElementById('eventDetailsModal')
            .classList.remove('hidden');

    }


    function closeEventDetailsModal() {

        document.getElementById('eventDetailsModal')
            .classList.add('hidden');

    }
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/events/partials/event-details-modal.blade.php ENDPATH**/ ?>