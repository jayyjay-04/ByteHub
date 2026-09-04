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


        <!-- SEARCH + REPORT -->

        <div class="flex items-center gap-2 mb-4">

            <input type="text" id="participantSearch" placeholder="Search members..."
                class="h-10 flex-1 min-w-0 border border-gray-300 rounded-lg px-4 text-sm focus:border-[#123f5e] focus:outline-none focus:ring-1 focus:ring-[#123f5e]/20">

            <button type="button" onclick="createParticipantReport()"
                class="h-10 shrink-0 border border-gray-300 px-4 rounded-lg text-sm hover:bg-gray-50">

                Create Report

            </button>

        </div>


        <!-- FILTERS -->

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2 mb-4">

            <!-- YEAR -->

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


            <!-- REGISTERED DATE -->

            <select id="participantDateFilter"
                class="h-10 w-full border border-gray-300 rounded-lg px-3 text-sm bg-white focus:border-[#123f5e] focus:outline-none">

                <option value="">
                    All Dates
                </option>

            </select>


            <!-- STATUS -->

            <select id="participantStatusFilter"
                class="h-10 w-full border border-gray-300 rounded-lg px-3 text-sm bg-white focus:border-[#123f5e] focus:outline-none">

                <option value="">
                    All Status
                </option>

                <option value="registered">
                    Registered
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

                <option value="az">
                    A-Z
                </option>

                <option value="za">
                    Z-A
                </option>

            </select>


            <!-- APPLY / CLEAR -->

            <button type="button" id="participantFilterButton" onclick="handleParticipantFilterButton()"
                class="h-10 w-full rounded-lg bg-[#123f5e] px-4 text-sm font-medium text-white hover:bg-[#0f3650] transition whitespace-nowrap">

                Apply Filters

            </button>

        </div>


        <!-- MEMBERS TABLE -->

        <div class="border rounded-lg mb-5 overflow-x-auto overflow-y-auto max-h-[350px]">

            <table class="w-full text-xs">

                <thead class="bg-gray-50 sticky top-0 z-10">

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
        date: "",
        status: "",
        sort: "az"
    };


    /*
    |--------------------------------------------------------------------------
    | OPEN PARTICIPANTS MODAL
    |--------------------------------------------------------------------------
    */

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
            .classList
            .remove("hidden");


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
                    class="text-center py-6 text-gray-400">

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

                allParticipants =
                    Array.isArray(data.participants) ?
                    data.participants : [];

                displayedParticipants = [...allParticipants];


                populateParticipantFilters();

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
                        class="text-center py-6 text-red-500">

                        Failed to load participants.

                    </td>

                </tr>

            `;

            });

    }


    /*
    |--------------------------------------------------------------------------
    | POPULATE DYNAMIC FILTER OPTIONS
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

        const dateFilter =
            document.getElementById(
                "participantDateFilter"
            );


        /*
        |--------------------------------------------------------------------------
        | YEAR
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

            yearFilter.innerHTML += `

                <option value="${escapeHtml(year)}">
                    ${escapeHtml(year)}
                </option>

            `;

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


        sections.sort();


        sectionFilter.innerHTML = `
            <option value="">
                All Sections
            </option>
        `;


        sections.forEach(section => {

            sectionFilter.innerHTML += `

                <option value="${escapeHtml(section)}">
                    ${escapeHtml(section)}
                </option>

            `;

        });


        /*
        |--------------------------------------------------------------------------
        | REGISTERED DATE
        |--------------------------------------------------------------------------
        */

        const dates = [
            ...new Set(
                allParticipants
                .map(
                    participant =>
                    participant.date
                )
                .filter(Boolean)
            )
        ];


        dates.sort(
            (a, b) =>
            new Date(b) -
            new Date(a)
        );


        dateFilter.innerHTML = `
            <option value="">
                All Dates
            </option>
        `;


        dates.forEach(date => {

            const participant =
                allParticipants.find(
                    item =>
                    item.date === date
                );


            const displayDate =
                participant &&
                participant.display_date ?
                participant.display_date :
                date;


            dateFilter.innerHTML += `

                <option value="${escapeHtml(date)}">
                    ${escapeHtml(displayDate)}
                </option>

            `;

        });

    }


    /*
    |--------------------------------------------------------------------------
    | APPLY FILTERS
    |--------------------------------------------------------------------------
    */

    function applyParticipantFilters() {

        const search =
            document
            .getElementById("participantSearch")
            .value
            .trim()
            .toLowerCase();

        const year =
            document
            .getElementById("participantYearFilter")
            .value;

        const section =
            document
            .getElementById("participantSectionFilter")
            .value;

        const date =
            document
            .getElementById("participantDateFilter")
            .value;

        const status =
            document
            .getElementById("participantStatusFilter")
            .value;

        const sort =
            document
            .getElementById("participantSortFilter")
            .value;


        /*
        |--------------------------------------------------------------------------
        | SAVE APPLIED FILTERS
        |--------------------------------------------------------------------------
        */

        appliedParticipantFilters = {
            search: search,
            year: year,
            section: section,
            date: date,
            status: status,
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

                    const matchesSearch = !search ||
                        (
                            participant.name &&
                            participant.name
                            .toLowerCase()
                            .includes(search)
                        ) ||
                        (
                            participant.student_number &&
                            participant.student_number
                            .toLowerCase()
                            .includes(search)
                        );


                    const matchesYear = !year ||
                        participant.year_level === year;


                    const matchesSection = !section ||
                        participant.section === section;


                    const matchesDate = !date ||
                        participant.date === date;


                    const matchesStatus = !status ||
                        participant.status === status;


                    return (
                        matchesSearch &&
                        matchesYear &&
                        matchesSection &&
                        matchesDate &&
                        matchesStatus
                    );

                }
            );


        /*
        |--------------------------------------------------------------------------
        | SORT
        |--------------------------------------------------------------------------
        */

        displayedParticipants.sort(
            (a, b) => {

                const nameA =
                    (a.name || "").toLowerCase();

                const nameB =
                    (b.name || "").toLowerCase();


                if (sort === "za") {

                    return nameB.localeCompare(
                        nameA
                    );

                }


                return nameA.localeCompare(
                    nameB
                );

            }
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
        | UPDATE BUTTON
        |--------------------------------------------------------------------------
        */

        document
            .getElementById(
                "participantFilterButton"
            )
            .innerText = "Clear Filters";
    }


    /*
    |--------------------------------------------------------------------------
    | CLEAR FILTERS
    |--------------------------------------------------------------------------
    */

    function clearParticipantFilters() {

        document
            .getElementById("participantSearch")
            .value = "";

        document
            .getElementById("participantYearFilter")
            .value = "";

        document
            .getElementById("participantSectionFilter")
            .value = "";

        document
            .getElementById("participantDateFilter")
            .value = "";

        document
            .getElementById("participantStatusFilter")
            .value = "";

        document
            .getElementById("participantSortFilter")
            .value = "az";


        /*
        |--------------------------------------------------------------------------
        | RESET APPLIED FILTERS
        |--------------------------------------------------------------------------
        */

        appliedParticipantFilters = {
            search: "",
            year: "",
            section: "",
            date: "",
            status: "",
            sort: "az"
        };


        /*
        |--------------------------------------------------------------------------
        | RESET DISPLAY
        |--------------------------------------------------------------------------
        */

        displayedParticipants = [...allParticipants];


        displayedParticipants.sort(
            (a, b) => {

                const nameA =
                    (a.name || "").toLowerCase();

                const nameB =
                    (b.name || "").toLowerCase();

                return nameA.localeCompare(
                    nameB
                );

            }
        );


        renderParticipants(
            displayedParticipants
        );


        document
            .getElementById(
                "participantFilterButton"
            )
            .innerText = "Apply Filters";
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
    | RESET
    |--------------------------------------------------------------------------
    */

    function resetParticipantFilters() {

        document
            .getElementById(
                "participantSearch"
            )
            .value = "";


        document
            .getElementById(
                "participantYearFilter"
            )
            .value = "";


        document
            .getElementById(
                "participantSectionFilter"
            )
            .value = "";


        document
            .getElementById(
                "participantDateFilter"
            )
            .value = "";


        document
            .getElementById(
                "participantStatusFilter"
            )
            .value = "";


        document
            .getElementById(
                "participantSortFilter"
            )
            .value = "az";


        document
            .getElementById(
                "participantFilterButton"
            )
            .innerText = "Apply Filters";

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
                        class="text-center py-6 text-gray-400">

                        No participants found.

                    </td>

                </tr>

            `;

            return;

        }


        participants.forEach(
            (participant, index) => {

                let statusColor =
                    "text-blue-600";


                if (
                    participant.status ===
                    "present"
                ) {

                    statusColor =
                        "text-green-600";

                } else if (
                    participant.status ===
                    "absent"
                ) {

                    statusColor =
                        "text-red-600";

                } else if (
                    participant.status ===
                    "registered"
                ) {

                    statusColor =
                        "text-blue-600";

                } else if (
                    participant.status ===
                    "cancelled"
                ) {

                    statusColor =
                        "text-gray-600";

                }


                const displayDate =
                    participant.display_date ||
                    participant.date ||
                    "-";


                tbody.innerHTML += `

                    <tr class="border-t">

                        <td class="p-3">
                            ${index + 1}
                        </td>

                        <td class="p-3">
                            ${escapeHtml(
                                participant.name || "-"
                            )}
                        </td>

                        <td class="p-3">
                            ${escapeHtml(
                                participant.student_number || "-"
                            )}
                        </td>

                        <td class="p-3">
                            ${escapeHtml(
                                participant.membership_id || "-"
                            )}
                        </td>

                        <td class="p-3">
                            ${escapeHtml(
                                displayDate
                            )}
                        </td>

                        <td class="p-3">
                            ${escapeHtml(
                                participant.recorded_time || "-"
                            )}
                        </td>

                        <td class="p-3 ${statusColor}">
                            ${formatParticipantStatus(
                                participant.status
                            )}
                        </td>

                    </tr>

                `;

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | FORMAT STATUS
    |--------------------------------------------------------------------------
    */

    function formatParticipantStatus(
        status
    ) {

        if (status === "present") {
            return "Present";
        }

        if (status === "registered") {
            return "Registered";
        }

        if (status === "absent") {
            return "Absent";
        }

        if (status === "cancelled") {
            return "Cancelled";
        }

        return status || "-";

    }


    /*
    |--------------------------------------------------------------------------
    | ESCAPE HTML
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {

        return String(value)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");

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

        document
            .getElementById("participantsModal")
            .classList.add("hidden");

        currentEventId = null;

    }

    /*
|--------------------------------------------------------------------------
| CREATE PARTICIPANT REPORT
|--------------------------------------------------------------------------
|
| Opens the generated PDF directly in a new browser tab.
|
| IMPORTANT:
| Only the APPLIED filters are sent to the report.
| Unapplied changes in the filter controls are ignored.
|
*/

    function createParticipantReport() {

        /*
        |--------------------------------------------------------------------------
        | Check Event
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
        | Check Applied Filters
        |--------------------------------------------------------------------------
        */

        if (
            typeof appliedParticipantFilters ===
            "undefined"
        ) {

            console.error(
                "Applied participant filters are not available."
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Build Report URL
        |--------------------------------------------------------------------------
        */

        const params =
            new URLSearchParams();


        /*
        |--------------------------------------------------------------------------
        | Applied Year Level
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
        | Applied Section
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
        | Applied Registered Date
        |--------------------------------------------------------------------------
        */

        if (
            appliedParticipantFilters.date
        ) {

            params.set(
                "registered_date",
                appliedParticipantFilters.date
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Applied Status
        |--------------------------------------------------------------------------
        */

        if (
            appliedParticipantFilters.status
        ) {

            params.set(
                "status",
                appliedParticipantFilters.status
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Applied Search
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
        | Applied Sort
        |--------------------------------------------------------------------------
        */

        params.set(
            "sort",
            appliedParticipantFilters.sort || "az"
        );


        /*
        |--------------------------------------------------------------------------
        | Open PDF In New Tab
        |--------------------------------------------------------------------------
        */

        const reportUrl =
            "/admin/events/" +
            currentEventId +
            "/report?" +
            params.toString();


        window.open(
            reportUrl,
            "_blank"
        );
    }
</script>
