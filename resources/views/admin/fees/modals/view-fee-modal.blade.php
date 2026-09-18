<div id="viewFeeModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">

    <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl">

        <!-- Header -->

        <div class="px-7 pt-6">

            <h2 class="text-2xl font-semibold text-gray-800">

                Created Fee Details

            </h2>

            <p class="text-sm text-gray-500 mt-1">

                View the created fees.

            </p>

            <div class="border-b border-gray-300 mt-4"></div>

        </div>


        <!-- Content -->

        <div class="p-7">

            <div class="border border-gray-500 rounded-md overflow-hidden">

                <!-- Blue Header -->

                <div class="bg-blue-100 border-b border-gray-400 px-4 py-3">

                    <span class="text-xs font-semibold text-blue-900">

                        Payment Information

                    </span>

                </div>


                <!-- Fee Title -->

                <div class="grid grid-cols-2 border-b">

                    <div class="px-4 py-3 text-sm text-gray-500">

                        Fee Title

                    </div>

                    <div id="view_title" class="px-4 py-3 text-sm font-semibold text-right">

                    </div>

                </div>


                <!-- Description -->

                <div class="grid grid-cols-2 border-b">

                    <div class="px-4 py-3 text-sm text-gray-500">

                        Description

                    </div>

                    <div id="view_description" class="px-4 py-3 text-sm font-semibold text-right">

                    </div>

                </div>


                <!-- Fee Type -->

                <div class="grid grid-cols-2 border-b">

                    <div class="px-4 py-3 text-sm text-gray-500">

                        Fee Type

                    </div>

                    <div id="view_fee_type" class="px-4 py-3 text-sm font-semibold text-right">

                    </div>

                </div>


                <!-- Amount -->

                <div class="grid grid-cols-2 border-b">

                    <div class="px-4 py-3 text-sm text-gray-500">

                        Amount

                    </div>

                    <div id="view_amount" class="px-4 py-3 text-sm font-semibold text-right">

                    </div>

                </div>


                <!-- Due Date -->

                <div class="grid grid-cols-2 border-b">

                    <div class="px-4 py-3 text-sm text-gray-500">

                        Due Date

                    </div>

                    <div id="view_due_date" class="px-4 py-3 text-sm font-semibold text-right">

                    </div>

                </div>


                <!-- Status -->

                <div class="grid grid-cols-2 border-b">

                    <div class="px-4 py-3 text-sm text-gray-500">

                        Status

                    </div>

                    <div id="view_status" class="px-4 py-3 text-sm font-semibold text-right">

                    </div>

                </div>


                <!-- Date Posted -->

                <div class="grid grid-cols-2 border-b">

                    <div class="px-4 py-3 text-sm text-gray-500">

                        Date Posted

                    </div>

                    <div id="view_created_at" class="px-4 py-3 text-sm font-semibold text-right">

                    </div>

                </div>


                <!-- COR -->

                <div id="view_cor_row" class="hidden grid grid-cols-2 border-b">

                    <div class="px-4 py-3 text-sm text-gray-500">

                        Certificate of Registration (COR)

                    </div>

                    <div class="px-4 py-3 text-right">

                        <a id="view_cor" href="#" target="_blank"
                            class="text-sm font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                            View COR
                        </a>

                    </div>

                </div>


                <!-- Posted By -->

                <div class="grid grid-cols-2">

                    <div class="px-4 py-3 text-sm text-gray-500">

                        Posted By

                    </div>

                    <div class="px-4 py-3 text-right">

                        <div id="view_created_by" class="text-sm font-semibold">

                        </div>

                        <div id="view_creator_role" class="text-xs text-gray-500">

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Footer -->

        <div class="px-7 pb-6 flex justify-end">

            <button type="button" onclick="closeViewFeeModal()" class="px-8 py-2 border rounded-md hover:bg-gray-100">

                Close

            </button>

        </div>

    </div>

</div>


<script>
    function openViewFeeModal(
        title,
        description,
        feeType,
        amount,
        dueDate,
        status,
        createdAt,
        createdBy,
        creatorRole,
        corUrl = null
    ) {

        /*
        |--------------------------------------------------------------------------
        | Payment Information
        |--------------------------------------------------------------------------
        */

        document.getElementById('view_title').textContent =
            title;

        document.getElementById('view_description').textContent =
            description;

        document.getElementById('view_fee_type').textContent =
            feeType;

        document.getElementById('view_amount').textContent =
            amount;

        document.getElementById('view_due_date').textContent =
            dueDate;

        document.getElementById('view_status').textContent =
            status;

        document.getElementById('view_created_at').textContent =
            createdAt;

        document.getElementById('view_created_by').textContent =
            createdBy;

        document.getElementById('view_creator_role').textContent =
            creatorRole;


        /*
        |--------------------------------------------------------------------------
        | COR
        |--------------------------------------------------------------------------
        | COR is ONLY applicable to Membership Fees.
        |
        | Membership Fee + COR URL = Show
        | Merchandise Fee = Hide
        | Event Fee = Hide
        |--------------------------------------------------------------------------
        */

        const corRow =
            document.getElementById('view_cor_row');

        const corLink =
            document.getElementById('view_cor');


        const isMembershipFee =
            feeType &&
            feeType.toLowerCase().includes('membership');


        if (isMembershipFee && corUrl) {

            corLink.href = corUrl;

            corRow.classList.remove('hidden');

            corRow.classList.add('grid');

        } else {

            corLink.href = '#';

            corRow.classList.remove('grid');

            corRow.classList.add('hidden');

        }


        /*
        |--------------------------------------------------------------------------
        | Open Modal
        |--------------------------------------------------------------------------
        */

        const modal =
            document.getElementById('viewFeeModal');

        modal.classList.remove('hidden');

        modal.classList.add('flex');

    }


    function closeViewFeeModal() {

        const modal =
            document.getElementById('viewFeeModal');

        modal.classList.remove('flex');

        modal.classList.add('hidden');

    }


    /*
    |--------------------------------------------------------------------------
    | Close When Clicking Outside
    |--------------------------------------------------------------------------
    */

    window.addEventListener('click', function(e) {

        const modal =
            document.getElementById('viewFeeModal');

        if (e.target === modal) {

            closeViewFeeModal();

        }

    });


    /*
    |--------------------------------------------------------------------------
    | Close With Escape
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function(e) {

        if (e.key === 'Escape') {

            closeViewFeeModal();

        }

    });
</script>
