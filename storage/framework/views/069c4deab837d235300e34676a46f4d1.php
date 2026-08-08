<div id="participantsModal" class="hidden fixed inset-0 bg-black/30 flex items-center justify-center z-50">

    <div class="bg-white w-[850px] rounded-xl shadow-lg p-6">

        <!-- HEADER -->

        <h2 class="text-xl font-bold text-gray-800">
            Event Participants
        </h2>

        <p class="text-sm text-gray-500 mb-4">

            View registered members to the event.

        </p>

        <hr class="mb-4">

        <!-- EVENT DETAILS -->

        <div class="text-sm space-y-1 mb-5">

            <p>

                <b>Event:</b>

                <span id="modalEventTitle">

                    -

                </span>

            </p>

            <p>

                <b>Date:</b>

                <span id="modalEventDate">

                    -

                </span>

            </p>

            <p>

                <b>Fee:</b>

                <span id="modalEventFee">

                    -

                </span>

            </p>

            <p>

                <b>Total Participants:</b>

                <span id="modalRegisteredCount">

                    -

                </span>

            </p>

        </div>

        <!-- SEARCH + EXPORT -->

        <div class="flex justify-between mb-4">

            <input type="text" placeholder="Search members..." class="border rounded-lg px-4 py-2 w-72">

            <button type="button" onclick="openReportModal()" class="border px-4 py-2 rounded-lg hover:bg-gray-50">

                Create Report

            </button>

        </div>

        <!-- MEMBERS TABLE -->

        <div class="border rounded-lg overflow-hidden mb-5">

            <table class="w-full text-xs">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="p-3">

                            #

                        </th>

                        <th class="p-3">

                            Name

                        </th>

                        <th class="p-3">

                            Student Number

                        </th>

                        <th class="p-3">

                            Membership ID

                        </th>

                        <th class="p-3">

                            Registered Date

                        </th>

                        <th class="p-3">

                            Recorded Time

                        </th>

                        <th class="p-3">

                            Status

                        </th>

                    </tr>

                </thead>

                <tbody id="participantsTableBody">

                    <tr>

                        <td colspan="7" class="text-center py-6 text-gray-400">

                            Loading...

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

        <!-- FOOTER -->

        <div class="flex justify-end">

            <button onclick="closeParticipantsModal()" class="border px-5 py-2 rounded-lg">

                Cancel

            </button>

        </div>

    </div>

</div>


<script>
    let currentEventId = null;

    function openParticipantsModal(

        eventId,

        title,

        date,

        fee,

        registered

    ) {

        currentEventId = eventId;

        document
            .getElementById("modalEventTitle")
            .innerText = title;

        document
            .getElementById("modalEventDate")
            .innerText = date;

        document
            .getElementById("modalEventFee")
            .innerText = fee;

        document
            .getElementById("modalRegisteredCount")
            .innerText = registered;

        document
            .getElementById("participantsModal")
            .classList.remove("hidden");

        loadParticipants(eventId);

    }

    function loadParticipants(

        eventId

    ) {

        fetch(

                "/admin/events/" +

                eventId +

                "/participants-data"

            )

            .then(

                response => response.json()

            )

            .then(

                data => {

                    let tbody = document.getElementById(

                        "participantsTableBody"

                    );

                    tbody.innerHTML = "";

                    if (

                        data.participants.length === 0

                    ) {

                        tbody.innerHTML = `

                        <tr>

                            <td colspan="6"
                                class="text-center py-6 text-gray-400">

                                No participants found.

                            </td>

                        </tr>

                    `;

                        return;

                    }

                    data.participants.forEach(

                        (participant, index) => {

                            let statusColor = "text-blue-600";

                            if (participant.status === "attended") {

                                statusColor = "text-green-600";

                            } else if (participant.status === "absent") {

                                statusColor = "text-red-600";

                            } else if (participant.status === "registered") {

                                statusColor = "text-blue-600";

                            } else if (participant.status === "present") {

                                statusColor = "text-purple-600";

                            } else if (participant.status === "cancelled") {

                                statusColor = "text-gray-600";

                            }

                            tbody.innerHTML += `

                            <tr class="border-t">

                                <td class="p-3">

                                    ${index + 1}

                                </td>

                                <td class="p-3">

                                    ${participant.name}

                                </td>

                                <td class="p-3">

                                    ${participant.student_number}

                                </td>

                                <td class="p-3">

                                    ${participant.membership_id ?? "-"}

                                </td>

                                <td class="p-3">

    ${participant.date}

</td>

<td class="p-3">

    ${participant.recorded_time ?? "-"}

</td>

<td class="p-3 ${statusColor}">

    ${participant.status}

</td>

                            </tr>

                        `;
                        }

                    );

                }

            );

    }

    function closeParticipantsModal() {

        document
            .getElementById("participantsModal")
            .classList.add("hidden");

    }

    function openReportModal() {

        document
            .getElementById("reportEventId")
            .value = currentEventId;

        document
            .getElementById("reportForm")
            .action = "/admin/events/" + currentEventId + "/report";

        document
            .getElementById("reportModal")
            .classList.remove("hidden");

    }

    function closeReportModal() {

        document
            .getElementById("reportModal")
            .classList.add("hidden");

    }
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/events/partials/participants-modal.blade.php ENDPATH**/ ?>