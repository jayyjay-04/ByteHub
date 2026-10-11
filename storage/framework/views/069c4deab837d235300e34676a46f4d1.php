<div id="participantsModal" class="hidden fixed inset-0 bg-black/30 flex items-center justify-center z-50 p-4">

    <div class="bg-white w-full max-w-[1000px] rounded-xl shadow-lg p-6 max-h-[90vh] overflow-y-auto">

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
                <b>Registration Deadline:</b>

                <span id="modalRegistrationDeadline">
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
                <b>Registration Fee Deadline:</b>

                <span id="modalRegistrationFeeDeadline">
                    -
                </span>
            </p>

            <p>
                <b>Total Pre-Registered:</b>

                <span id="modalPreRegisteredCount">
                    0
                </span>
            </p>

            <p>
                <b>Total Registered:</b>

                <span id="modalRegisteredCount">
                    0
                </span>
            </p>

        </div>


        <!-- SEARCH + REPORT -->

        <div class="flex items-center gap-2 mb-4">

            <input type="text" id="participantSearch" placeholder="Search members..."
                class="h-10 flex-1 min-w-0 border border-gray-300 rounded-lg px-4 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]/20">

            <button type="button" onclick="createParticipantReport()"
                class="flex h-10 items-center whitespace-nowrap rounded-lg bg-green-600 px-5 text-sm text-white transition hover:bg-green-700">
                Generate Report
            </button>

        </div>


        <!-- FILTERS -->

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2 mb-4">

            <!-- YEAR LEVEL -->

            <select id="participantYearFilter"
                class="h-10 w-full border border-gray-300 rounded-lg px-3 text-sm bg-white focus:border-[#123f5e] focus:outline-none">

                <option value="">
                    All Years
                </option>

            </select>


            <!-- SECTION -->

            <select id="participantSectionFilter"
                class="h-10 w-full border border-gray-300 rounded-lg px-3 text-sm bg-white focus:border-[#123f5e] focus:outline-none">

                <option value="">
                    All Sections
                </option>

            </select>


            <!-- REGISTRATION STATUS -->

            <select id="participantRegistrationStatusFilter"
                class="h-10 w-full border border-gray-300 rounded-lg px-3 text-sm bg-white focus:border-[#123f5e] focus:outline-none">

                <option value="">
                    All Registration Status
                </option>

                <option value="pre-registered">
                    Pre-registered
                </option>

                <option value="registered">
                    Registered
                </option>

            </select>


            <!-- ATTENDANCE STATUS -->

            <select id="participantAttendanceStatusFilter"
                class="h-10 w-full border border-gray-300 rounded-lg px-3 text-sm bg-white focus:border-[#123f5e] focus:outline-none">

                <option value="">
                    All Attendance Status
                </option>

                <option value="present">
                    Present
                </option>

                <option value="absent">
                    Absent
                </option>

            </select>


            <!-- SORT -->

            <select id="participantSortFilter"
                class="h-10 w-full border border-gray-300 rounded-lg px-3 text-sm bg-white focus:border-[#123f5e] focus:outline-none">

                <option value="newest">
                    Newest to Oldest
                </option>

                <option value="oldest">
                    Oldest to Newest
                </option>

            </select>

        </div>


        <!-- APPLY / CLEAR FILTERS -->

        <div class="flex justify-end mb-4">

            <button type="button" id="participantFilterButton"
                class="h-10 rounded-lg px-4 text-sm text-white transition" style="background-color: #133a50;">
                Apply Filters
            </button>

        </div>


        <!-- MEMBERS TABLE -->

        <div class="border rounded-lg mb-5 overflow-x-auto overflow-y-auto max-h-[350px]">

            <table class="w-full text-xs">

                <thead class="bg-gray-50 sticky top-0 z-10">

                    <tr>

                        <th class="p-3 text-left">
                            Student No.
                        </th>

                        <th class="p-3 text-left">
                            Name
                        </th>

                        <th class="p-3 text-left">
                            Year Level
                        </th>

                        <th class="p-3 text-left">
                            Section
                        </th>

                        <th class="p-3 text-left">
                            Registration Status
                        </th>

                        <th class="p-3 text-left">
                            Attendance Status
                        </th>

                        <th class="p-3 text-left">
                            Check-in Time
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

            <button type="button" onclick="closeParticipantsModal()"
                class="border px-5 py-2 rounded-lg hover:bg-gray-50">
                Cancel
            </button>

        </div>

    </div>

</div>


<script>
    let currentEventId = null;

    let allParticipants = [];

    let displayedParticipants = [];

    let appliedParticipantFilters = {
        search: "",
        year: "",
        section: "",
        registration_status: "",
        attendance_status: "",
        sort: "newest"
    };


    /*
    |--------------------------------------------------------------------------
    | OPEN PARTICIPANTS MODAL
    |--------------------------------------------------------------------------
    */

    function openParticipantsModal(eventId) {

        currentEventId = eventId;


        document.getElementById(
            "modalEventTitle"
        ).innerText = "-";


        document.getElementById(
            "modalEventDate"
        ).innerText = "-";


        document.getElementById(
            "modalRegistrationDeadline"
        ).innerText = "-";


        document.getElementById(
            "modalEventFee"
        ).innerText = "-";


        document.getElementById(
            "modalRegistrationFeeDeadline"
        ).innerText = "-";


        document.getElementById(
            "modalPreRegisteredCount"
        ).innerText = "0";


        document.getElementById(
            "modalRegisteredCount"
        ).innerText = "0";


        document.getElementById(
            "participantsModal"
        ).classList.remove("hidden");


        resetParticipantFilters();

        loadParticipants(eventId);

    }


    /*
    |--------------------------------------------------------------------------
    | LOAD PARTICIPANTS
    |--------------------------------------------------------------------------
    */

    function loadParticipants(eventId) {

        const tbody =
            document.getElementById(
                "participantsTableBody"
            );


        tbody.innerHTML = `

            <tr>

                <td
                    colspan="7"
                    class="text-center py-6 text-gray-400"
                >
                    Loading...
                </td>

            </tr>

        `;


        fetch(
                "/admin/events/" +
                eventId +
                "/participants-data"
            )

            .then(response => {

                if (!response.ok) {

                    throw new Error(
                        "Failed to load participants."
                    );

                }

                return response.json();

            })

            .then(data => {

                const event = data.event || {};


                /*
                |--------------------------------------------------------------------------
                | EVENT DETAILS
                |--------------------------------------------------------------------------
                */

                document.getElementById(
                        "modalEventTitle"
                    ).innerText =
                    event.title || "-";


                document.getElementById(
                        "modalEventDate"
                    ).innerText =
                    event.event_date ?
                    new Date(
                        event.event_date
                    ).toLocaleDateString(
                        "en-US", {
                            year: "numeric",
                            month: "long",
                            day: "numeric"
                        }
                    ) :
                    "-";


                document.getElementById(
                        "modalRegistrationDeadline"
                    ).innerText =
                    event.registration_deadline ?
                    new Date(
                        event.registration_deadline
                    ).toLocaleDateString(
                        "en-US", {
                            year: "numeric",
                            month: "long",
                            day: "numeric"
                        }
                    ) :
                    "-";


                document.getElementById(
                        "modalEventFee"
                    ).innerText =
                    event.event_fee !== null &&
                    event.event_fee !== undefined &&
                    event.event_fee !== "" ?
                    "₱" +
                    Number(
                        event.event_fee
                    ).toLocaleString(
                        "en-PH", {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }
                    ) :
                    "Free";


                document.getElementById(
                        "modalRegistrationFeeDeadline"
                    ).innerText =
                    event.registration_fee_deadline ?
                    new Date(
                        event.registration_fee_deadline
                    ).toLocaleDateString(
                        "en-US", {
                            year: "numeric",
                            month: "long",
                            day: "numeric"
                        }
                    ) :
                    "-";


                /*
                |--------------------------------------------------------------------------
                | PARTICIPANTS
                |--------------------------------------------------------------------------
                */

                allParticipants =
                    Array.isArray(
                        data.participants
                    ) ?
                    data.participants :
                    [];


                /*
                |--------------------------------------------------------------------------
                | PARTICIPANT COUNTS
                |--------------------------------------------------------------------------
                */

                const preRegisteredCount =
                    allParticipants.filter(
                        participant =>
                        participant.registration_status ===
                        "Pre-registered"
                    ).length;


                const registeredCount =
                    allParticipants.filter(
                        participant =>
                        participant.registration_status ===
                        "Registered"
                    ).length;


                document.getElementById(
                        "modalPreRegisteredCount"
                    ).innerText =
                    preRegisteredCount;


                document.getElementById(
                        "modalRegisteredCount"
                    ).innerText =
                    registeredCount;


                /*
                |--------------------------------------------------------------------------
                | INITIAL DISPLAY
                |--------------------------------------------------------------------------
                */

                displayedParticipants = [...allParticipants];


                populateParticipantFilters();

                applyDefaultParticipantSort();

                renderParticipants(
                    displayedParticipants
                );

            })

            .catch(error => {

                console.error(error);


                tbody.innerHTML = `

                <tr>

                    <td
                        colspan="7"
                        class="text-center py-6 text-red-500"
                    >
                        Failed to load participants.
                    </td>

                </tr>

            `;

            });

    }


    /*
    |--------------------------------------------------------------------------
    | POPULATE FILTER OPTIONS
    |--------------------------------------------------------------------------
    */

    function populateParticipantFilters() {

        const yearFilter =
            document.getElementById(
                "participantYearFilter"
            );


        const sectionFilter =
            document.getElementById(
                "participantSectionFilter"
            );


        /*
        |--------------------------------------------------------------------------
        | YEAR LEVEL
        |--------------------------------------------------------------------------
        */

        const years = [
            ...new Set(
                allParticipants
                .map(
                    participant =>
                    participant.year_level
                )
                .filter(Boolean)
            )
        ];


        years.sort(
            (a, b) => {

                const order = {
                    "1st Year": 1,
                    "2nd Year": 2,
                    "3rd Year": 3,
                    "4th Year": 4
                };


                return (
                    (order[a] || 99) -
                    (order[b] || 99)
                );

            }
        );


        yearFilter.innerHTML = `
            <option value="">
                All Years
            </option>
        `;


        years.forEach(year => {

            const option =
                document.createElement(
                    "option"
                );


            option.value = year;

            option.textContent = year;


            yearFilter.appendChild(
                option
            );

        });


        /*
        |--------------------------------------------------------------------------
        | SECTION
        |--------------------------------------------------------------------------
        */

        const sections = [
            ...new Set(
                allParticipants
                .map(
                    participant =>
                    participant.section
                )
                .filter(Boolean)
            )
        ];


        sections.sort(
            (a, b) =>
            String(a).localeCompare(
                String(b)
            )
        );


        sectionFilter.innerHTML = `
            <option value="">
                All Sections
            </option>
        `;


        sections.forEach(section => {

            const option =
                document.createElement(
                    "option"
                );


            option.value = section;

            option.textContent = section;


            sectionFilter.appendChild(
                option
            );

        });

    }


    /*
    |--------------------------------------------------------------------------
    | APPLY PARTICIPANT FILTERS
    |--------------------------------------------------------------------------
    */

    function applyParticipantFilters() {

        const search =
            document
            .getElementById(
                "participantSearch"
            )
            .value
            .trim()
            .toLowerCase();


        const year =
            document.getElementById(
                "participantYearFilter"
            ).value;


        const section =
            document.getElementById(
                "participantSectionFilter"
            ).value;


        const registrationStatus =
            document.getElementById(
                "participantRegistrationStatusFilter"
            ).value;


        const attendanceStatus =
            document.getElementById(
                "participantAttendanceStatusFilter"
            ).value;


        const sort =
            document.getElementById(
                "participantSortFilter"
            ).value;


        /*
        |--------------------------------------------------------------------------
        | SAVE APPLIED FILTERS
        |--------------------------------------------------------------------------
        */

        appliedParticipantFilters = {

            search: search,

            year: year,

            section: section,

            registration_status: registrationStatus,

            attendance_status: attendanceStatus,

            sort: sort

        };


        /*
        |--------------------------------------------------------------------------
        | FILTER
        |--------------------------------------------------------------------------
        */

        displayedParticipants =
            allParticipants.filter(
                participant => {

                    const participantName =
                        String(
                            participant.name || ""
                        ).toLowerCase();


                    const studentNumber =
                        String(
                            participant.student_number || ""
                        ).toLowerCase();


                    const participantRegistrationStatus =
                        String(
                            participant.registration_status || ""
                        )
                        .toLowerCase()
                        .replace(
                            /\s+/g,
                            "-"
                        );


                    const participantAttendanceStatus =
                        String(
                            participant.attendance_status || ""
                        ).toLowerCase();


                    const matchesSearch = !search ||
                        participantName.includes(
                            search
                        ) ||
                        studentNumber.includes(
                            search
                        );


                    const matchesYear = !year ||
                        participant.year_level ===
                        year;


                    const matchesSection = !section ||
                        participant.section ===
                        section;


                    const matchesRegistrationStatus = !registrationStatus ||
                        participantRegistrationStatus ===
                        registrationStatus;


                    const matchesAttendanceStatus = !attendanceStatus ||
                        participantAttendanceStatus ===
                        attendanceStatus;


                    return (
                        matchesSearch &&
                        matchesYear &&
                        matchesSection &&
                        matchesRegistrationStatus &&
                        matchesAttendanceStatus
                    );

                }
            );


        /*
        |--------------------------------------------------------------------------
        | SORT
        |--------------------------------------------------------------------------
        */

        sortParticipants(
            displayedParticipants,
            sort
        );


        /*
        |--------------------------------------------------------------------------
        | RENDER
        |--------------------------------------------------------------------------
        */

        renderParticipants(
            displayedParticipants
        );


        /*
        |--------------------------------------------------------------------------
        | CHANGE BUTTON TO CLEAR FILTERS
        |--------------------------------------------------------------------------
        */

        const filterButton =
            document.getElementById(
                "participantFilterButton"
            );


        filterButton.innerText =
            "Clear Filters";


        filterButton.classList.remove(
            "text-white"
        );


        filterButton.classList.remove(
            "border"
        );


        filterButton.style.backgroundColor =
            "";


        filterButton.classList.add(
            "bg-gray-100",
            "text-gray-700",
            "border",
            "border-gray-300",
            "hover:bg-gray-200"
        );

    }


    /*
    |--------------------------------------------------------------------------
    | SORT PARTICIPANTS
    |--------------------------------------------------------------------------
    */

    function sortParticipants(
        participants,
        sort
    ) {

        participants.sort(
            (a, b) => {

                const timestampA =
                    getParticipantSortTimestamp(
                        a
                    );


                const timestampB =
                    getParticipantSortTimestamp(
                        b
                    );


                if (
                    timestampA === null &&
                    timestampB === null
                ) {

                    return 0;

                }


                if (
                    timestampA === null
                ) {

                    return 1;

                }


                if (
                    timestampB === null
                ) {

                    return -1;

                }


                if (
                    sort === "oldest"
                ) {

                    return (
                        timestampA -
                        timestampB
                    );

                }


                return (
                    timestampB -
                    timestampA
                );

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | GET SORT TIMESTAMP
    |--------------------------------------------------------------------------
    */

    function getParticipantSortTimestamp(
        participant
    ) {

        if (
            !participant.sort_date
        ) {

            return null;

        }


        const timestamp =
            new Date(
                participant.sort_date
            ).getTime();


        return Number.isNaN(
                timestamp
            ) ?
            null :
            timestamp;

    }


    /*
    |--------------------------------------------------------------------------
    | DEFAULT SORT
    |--------------------------------------------------------------------------
    */

    function applyDefaultParticipantSort() {

        sortParticipants(
            displayedParticipants,
            "newest"
        );

    }


    /*
    |--------------------------------------------------------------------------
    | CLEAR FILTERS
    |--------------------------------------------------------------------------
    */

    function clearParticipantFilters() {

        document.getElementById(
            "participantSearch"
        ).value = "";


        document.getElementById(
            "participantYearFilter"
        ).value = "";


        document.getElementById(
            "participantSectionFilter"
        ).value = "";


        document.getElementById(
            "participantRegistrationStatusFilter"
        ).value = "";


        document.getElementById(
            "participantAttendanceStatusFilter"
        ).value = "";


        document.getElementById(
            "participantSortFilter"
        ).value = "newest";


        /*
        |--------------------------------------------------------------------------
        | RESET APPLIED FILTERS
        |--------------------------------------------------------------------------
        */

        appliedParticipantFilters = {

            search: "",

            year: "",

            section: "",

            registration_status: "",

            attendance_status: "",

            sort: "newest"

        };


        /*
        |--------------------------------------------------------------------------
        | RESET DISPLAY
        |--------------------------------------------------------------------------
        */

        displayedParticipants = [...allParticipants];


        applyDefaultParticipantSort();


        renderParticipants(
            displayedParticipants
        );


        /*
        |--------------------------------------------------------------------------
        | CHANGE BUTTON BACK TO APPLY FILTERS
        |--------------------------------------------------------------------------
        */

        const filterButton =
            document.getElementById(
                "participantFilterButton"
            );


        filterButton.innerText =
            "Apply Filters";


        filterButton.classList.remove(
            "bg-gray-100",
            "text-gray-700",
            "border",
            "border-gray-300",
            "hover:bg-gray-200"
        );


        filterButton.classList.add(
            "text-white"
        );


        filterButton.style.backgroundColor =
            "#133a50";

    }


    /*
    |--------------------------------------------------------------------------
    | APPLY / CLEAR BUTTON
    |--------------------------------------------------------------------------
    */

    function handleParticipantFilterButton() {

        const button =
            document.getElementById(
                "participantFilterButton"
            );


        if (
            button.innerText.trim() ===
            "Clear Filters"
        ) {

            clearParticipantFilters();

            return;

        }


        applyParticipantFilters();

    }


    /*
    |--------------------------------------------------------------------------
    | RESET FILTER CONTROLS
    |--------------------------------------------------------------------------
    */

    function resetParticipantFilters() {

        document.getElementById(
            "participantSearch"
        ).value = "";


        document.getElementById(
            "participantYearFilter"
        ).value = "";


        document.getElementById(
            "participantSectionFilter"
        ).value = "";


        document.getElementById(
            "participantRegistrationStatusFilter"
        ).value = "";


        document.getElementById(
            "participantAttendanceStatusFilter"
        ).value = "";


        document.getElementById(
            "participantSortFilter"
        ).value = "newest";


        appliedParticipantFilters = {

            search: "",

            year: "",

            section: "",

            registration_status: "",

            attendance_status: "",

            sort: "newest"

        };


        /*
        |--------------------------------------------------------------------------
        | RESET BUTTON TO APPLY FILTERS
        |--------------------------------------------------------------------------
        */

        const filterButton =
            document.getElementById(
                "participantFilterButton"
            );


        filterButton.innerText =
            "Apply Filters";


        filterButton.classList.remove(
            "bg-gray-100",
            "text-gray-700",
            "border",
            "border-gray-300",
            "hover:bg-gray-200"
        );


        filterButton.classList.add(
            "text-white"
        );


        filterButton.style.backgroundColor =
            "#133a50";

    }


    /*
    |--------------------------------------------------------------------------
    | RENDER PARTICIPANTS
    |--------------------------------------------------------------------------
    */

    function renderParticipants(
        participants
    ) {

        const tbody =
            document.getElementById(
                "participantsTableBody"
            );


        tbody.innerHTML = "";


        if (
            participants.length === 0
        ) {

            tbody.innerHTML = `

                <tr>

                    <td
                        colspan="7"
                        class="text-center py-6 text-gray-400"
                    >
                        No participants found.
                    </td>

                </tr>

            `;

            return;

        }


        participants.forEach(
            participant => {

                const registrationStatus =
                    participant.registration_status ||
                    "-";


                const attendanceStatus =
                    participant.attendance_status ||
                    "-";


                const registrationStatusClass =
                    getRegistrationStatusClass(
                        registrationStatus
                    );


                const attendanceStatusClass =
                    getAttendanceStatusClass(
                        attendanceStatus
                    );


                tbody.innerHTML += `

                    <tr class="border-t">

                        <td class="p-3">
                            ${escapeHtml(
                                participant.student_number ||
                                "-"
                            )}
                        </td>

                        <td class="p-3">
                            ${escapeHtml(
                                participant.name ||
                                "-"
                            )}
                        </td>

                        <td class="p-3">
                            ${escapeHtml(
                                participant.year_level ||
                                "-"
                            )}
                        </td>

                        <td class="p-3">
                            ${escapeHtml(
                                participant.section ||
                                "-"
                            )}
                        </td>

                        <td class="p-3 ${registrationStatusClass}">
                            ${escapeHtml(
                                registrationStatus
                            )}
                        </td>

                        <td class="p-3 ${attendanceStatusClass}">
                            ${escapeHtml(
                                attendanceStatus
                            )}
                        </td>

                        <td class="p-3">
                            ${escapeHtml(
                                participant.check_in_time ||
                                "-"
                            )}
                        </td>

                    </tr>

                `;

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | REGISTRATION STATUS COLOR
    |--------------------------------------------------------------------------
    */

    function getRegistrationStatusClass(
        status
    ) {

        const normalized =
            String(status)
            .toLowerCase()
            .replace(
                /\s+/g,
                "-"
            );


        if (
            normalized ===
            "registered"
        ) {

            return "text-blue-600";

        }


        if (
            normalized ===
            "pre-registered"
        ) {

            return "text-yellow-600";

        }


        return "text-gray-600";

    }


    /*
    |--------------------------------------------------------------------------
    | ATTENDANCE STATUS COLOR
    |--------------------------------------------------------------------------
    */

    function getAttendanceStatusClass(
        status
    ) {

        const normalized =
            String(status)
            .toLowerCase();


        if (
            normalized ===
            "present"
        ) {

            return "text-green-600";

        }


        if (
            normalized ===
            "absent"
        ) {

            return "text-red-600";

        }


        return "text-gray-600";

    }


    /*
    |--------------------------------------------------------------------------
    | ESCAPE HTML
    |--------------------------------------------------------------------------
    */

    function escapeHtml(
        value
    ) {

        return String(value)
            .replace(
                /&/g,
                "&amp;"
            )
            .replace(
                /</g,
                "&lt;"
            )
            .replace(
                />/g,
                "&gt;"
            )
            .replace(
                /"/g,
                "&quot;"
            )
            .replace(
                /'/g,
                "&#039;"
            );

    }


    /*
    |--------------------------------------------------------------------------
    | FILTER BUTTON
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        "DOMContentLoaded",
        function() {

            const button =
                document.getElementById(
                    "participantFilterButton"
                );


            if (button) {

                button.onclick =
                    handleParticipantFilterButton;

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | CLOSE PARTICIPANTS MODAL
    |--------------------------------------------------------------------------
    */

    function closeParticipantsModal() {

        document.getElementById(
            "participantsModal"
        ).classList.add(
            "hidden"
        );


        currentEventId = null;

    }


    /*
    |--------------------------------------------------------------------------
    | CREATE PARTICIPANT REPORT
    |--------------------------------------------------------------------------
    |
    | Only the APPLIED filters are sent to the report.
    | Unapplied changes in the filter controls are ignored.
    |
    */

    function createParticipantReport() {

        /*
        |--------------------------------------------------------------------------
        | CHECK EVENT
        |--------------------------------------------------------------------------
        */

        if (!currentEventId) {

            console.error(
                "No event selected for report."
            );

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | BUILD PARAMETERS
        |--------------------------------------------------------------------------
        */

        const params =
            new URLSearchParams();


        /*
        |--------------------------------------------------------------------------
        | YEAR LEVEL
        |--------------------------------------------------------------------------
        */

        if (
            appliedParticipantFilters.year
        ) {

            params.set(
                "year_level",
                appliedParticipantFilters.year
            );

        }


        /*
        |--------------------------------------------------------------------------
        | SECTION
        |--------------------------------------------------------------------------
        */

        if (
            appliedParticipantFilters.section
        ) {

            params.set(
                "section",
                appliedParticipantFilters.section
            );

        }


        /*
        |--------------------------------------------------------------------------
        | REGISTRATION STATUS
        |--------------------------------------------------------------------------
        */

        if (
            appliedParticipantFilters.registration_status
        ) {

            params.set(
                "registration_status",
                appliedParticipantFilters.registration_status
            );

        }


        /*
        |--------------------------------------------------------------------------
        | ATTENDANCE STATUS
        |--------------------------------------------------------------------------
        */

        if (
            appliedParticipantFilters.attendance_status
        ) {

            params.set(
                "attendance_status",
                appliedParticipantFilters.attendance_status
            );

        }


        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if (
            appliedParticipantFilters.search
        ) {

            params.set(
                "search",
                appliedParticipantFilters.search
            );

        }


        /*
        |--------------------------------------------------------------------------
        | SORT
        |--------------------------------------------------------------------------
        */

        params.set(
            "sort",
            appliedParticipantFilters.sort ||
            "newest"
        );


        /*
        |--------------------------------------------------------------------------
        | OPEN PDF
        |--------------------------------------------------------------------------
        */

        const queryString =
            params.toString();


        const reportUrl =
            "/admin/events/" +
            currentEventId +
            "/report" +
            (
                queryString ?
                "?" + queryString :
                ""
            );


        window.open(
            reportUrl,
            "_blank"
        );

    }
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/events/partials/participants-modal.blade.php ENDPATH**/ ?>