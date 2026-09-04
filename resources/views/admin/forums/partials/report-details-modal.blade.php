<div id="reportModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4" aria-hidden="true">

    <div class="w-full max-w-2xl rounded-xl bg-white shadow-xl" onclick="event.stopPropagation()">

        <!-- HEADER -->

        <div class="flex items-center justify-between border-b px-6 py-4">

            <div>

                <h2 class="text-xl font-bold text-gray-900">
                    Report Details
                </h2>

                <p class="text-sm text-gray-500">
                    Review reported forum content.
                </p>

            </div>

            <button type="button" onclick="closeReportModal()" class="text-2xl text-gray-500 hover:text-gray-700"
                aria-label="Close">

                &times;

            </button>

        </div>


        <!-- CONTENT -->

        <div class="space-y-5 p-6">

            <!-- REPORTED CONTENT -->

            <div>

                <p class="text-xs text-gray-400">
                    Reported Content
                </p>

                <div id="reportContent"
                    class="mt-2 max-h-40 overflow-y-auto rounded-lg bg-gray-50 p-4 text-sm text-gray-800">

                    —

                </div>

            </div>


            <!-- CONTENT TYPE -->

            <div>

                <p class="text-xs text-gray-400">
                    Content Type
                </p>

                <p id="reportContentType" class="mt-1 text-sm font-semibold capitalize">

                    —

                </p>

            </div>


            <!-- REASON / STATUS -->

            <div class="grid grid-cols-2 gap-5">

                <div>

                    <p class="text-xs text-gray-400">
                        Report Reason
                    </p>

                    <p id="reportReason" class="mt-1 text-sm font-semibold capitalize">

                        —

                    </p>

                </div>


                <div>

                    <p class="text-xs text-gray-400">
                        Report Status
                    </p>

                    <span id="reportStatus"
                        class="mt-1 inline-block rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold capitalize text-gray-700">

                        —

                    </span>

                </div>

            </div>


            <!-- ACTION TAKEN -->

            <div>

                <p class="text-xs text-gray-400">
                    Action Taken
                </p>

                <span id="reportActionTaken"
                    class="mt-1 inline-block rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold capitalize text-gray-700">

                    —

                </span>

            </div>


            <!-- DESCRIPTION -->

            <div>

                <p class="text-xs text-gray-400">
                    Report Description
                </p>

                <div id="reportDescription" class="mt-2 min-h-[60px] rounded-lg bg-gray-50 p-4 text-sm text-gray-700">

                    No additional details provided.

                </div>

            </div>


            <!-- REPORTED BY -->

            <div>

                <p class="text-xs text-gray-400">
                    Reported By
                </p>

                <p id="reporterName" class="mt-1 text-sm font-semibold text-gray-800">

                    —

                </p>

            </div>


            <!-- REPORTED USER -->

            <div>

                <p class="text-xs text-gray-400">
                    Reported User
                </p>

                <p id="reportedUserName" class="mt-1 text-sm font-semibold text-gray-800">

                    —

                </p>

            </div>

        </div>


        <!-- FOOTER -->

        <div class="flex justify-end border-t px-6 py-4">

            <button type="button" onclick="closeReportModal()"
                class="rounded-lg border border-gray-300 px-5 py-2 text-sm text-gray-700 hover:bg-gray-50">

                Close

            </button>

        </div>

    </div>

</div>


<script>
    function openReportModal(data) {

        const modal = document.getElementById('reportModal');

        if (!modal) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Populate Report Details
        |--------------------------------------------------------------------------
        */

        document.getElementById('reportContent').textContent =
            data.content || 'No content available.';


        document.getElementById('reportContentType').textContent =
            data.contentType || 'Unknown';


        document.getElementById('reportReason').textContent =
            data.reason ?
            data.reason.replace(/_/g, ' ') :
            'Unknown';


        document.getElementById('reportStatus').textContent =
            data.status ?
            data.status.replace(/_/g, ' ') :
            'Unknown';


        document.getElementById('reportActionTaken').textContent =
            data.actionTaken ?
            data.actionTaken.replace(/_/g, ' ') :
            'No Action';


        document.getElementById('reportDescription').textContent =
            data.description || 'No additional details provided.';


        document.getElementById('reporterName').textContent =
            data.reporter || 'Unknown User';


        document.getElementById('reportedUserName').textContent =
            data.reportedUser || 'Unknown User';


        /*
        |--------------------------------------------------------------------------
        | Apply Status Styling
        |--------------------------------------------------------------------------
        */

        const statusElement = document.getElementById('reportStatus');

        statusElement.className =
            'mt-1 inline-block rounded-full px-3 py-1 text-xs font-semibold capitalize';


        if (data.status === 'pending') {

            statusElement.classList.add(
                'bg-yellow-100',
                'text-yellow-700'
            );

        } else if (data.status === 'resolved') {

            statusElement.classList.add(
                'bg-green-100',
                'text-green-700'
            );

        } else if (data.status === 'dismissed') {

            statusElement.classList.add(
                'bg-gray-100',
                'text-gray-700'
            );

        } else {

            statusElement.classList.add(
                'bg-gray-100',
                'text-gray-700'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Apply Action Taken Styling
        |--------------------------------------------------------------------------
        */

        const actionElement = document.getElementById('reportActionTaken');

        actionElement.className =
            'mt-1 inline-block rounded-full px-3 py-1 text-xs font-semibold capitalize';


        if (data.actionTaken === 'no_action') {

            actionElement.classList.add(
                'bg-gray-100',
                'text-gray-700'
            );

        } else if (data.actionTaken === 'post_hidden') {

            actionElement.classList.add(
                'bg-yellow-100',
                'text-yellow-700'
            );

        } else if (data.actionTaken === 'post_deleted') {

            actionElement.classList.add(
                'bg-red-100',
                'text-red-700'
            );

        } else if (data.actionTaken === 'user_suspended') {

            actionElement.classList.add(
                'bg-orange-100',
                'text-orange-700'
            );

        } else {

            actionElement.classList.add(
                'bg-gray-100',
                'text-gray-700'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Show Modal
        |--------------------------------------------------------------------------
        */

        modal.classList.remove('hidden');

        modal.classList.add('flex');

        modal.setAttribute('aria-hidden', 'false');

        document.body.classList.add('overflow-hidden');

    }


    function closeReportModal() {

        const modal = document.getElementById('reportModal');

        if (!modal) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Hide Modal
        |--------------------------------------------------------------------------
        */

        modal.classList.remove('flex');

        modal.classList.add('hidden');

        modal.setAttribute('aria-hidden', 'true');

        document.body.classList.remove('overflow-hidden');

    }


    /*
    |--------------------------------------------------------------------------
    | Close When Clicking Outside Modal
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', function(event) {

        const modal = document.getElementById('reportModal');

        if (!modal) {
            return;
        }

        if (event.target === modal) {
            closeReportModal();
        }

    });


    /*
    |--------------------------------------------------------------------------
    | Close With Escape Key
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {
            closeReportModal();
        }

    });
</script>
