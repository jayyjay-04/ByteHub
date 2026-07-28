<div id="reportModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">


    <div class="w-full max-w-2xl rounded-xl bg-white shadow-xl">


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



            <button onclick="closeReportModal()" class="text-2xl text-gray-500">

                &times;

            </button>


        </div>




        <!-- CONTENT -->

        <div class="space-y-5 p-6">


            <div>


                <p class="text-xs text-gray-400">

                    Reported Content

                </p>


                <p id="reportContent" class="mt-2 text-sm text-gray-800">

                </p>


            </div>




            <div class="grid grid-cols-2 gap-5">


                <div>


                    <p class="text-xs text-gray-400">

                        Report Reason

                    </p>


                    <p id="reportReason" class="mt-1 text-sm font-semibold capitalize">

                    </p>


                </div>




                <div>


                    <p class="text-xs text-gray-400">

                        Report Status

                    </p>


                    <p id="reportStatus" class="mt-1 text-sm capitalize">

                    </p>


                </div>


            </div>




            <div>


                <p class="text-xs text-gray-400">

                    Reported By

                </p>


                <p id="reporterName" class="mt-1 text-sm">

                </p>


            </div>



        </div>




        <!-- FOOTER -->

        <div class="flex justify-end border-t px-6 py-4">


            <button onclick="closeReportModal()" class="rounded-lg border px-5 py-2 text-sm">

                Close

            </button>


        </div>



    </div>


</div>



<script>
    function openReportModal(id) {

        /*
        Temporary placeholder.
        We will replace this with AJAX data loading
        once the moderation controller is connected.
        */


        document.getElementById('reportModal')
            .classList.remove('hidden');


        document.getElementById('reportModal')
            .classList.add('flex');

    }



    function closeReportModal() {

        document.getElementById('reportModal')
            .classList.remove('flex');


        document.getElementById('reportModal')
            .classList.add('hidden');

    }



    document.addEventListener('click', function(event) {

        const modal = document.getElementById('reportModal');


        if (event.target === modal) {

            closeReportModal();

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/forums/partials/report-details-modal.blade.php ENDPATH**/ ?>