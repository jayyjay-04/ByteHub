<div id="reportModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">

    <div class="w-full max-w-sm rounded-2xl bg-white shadow-xl">

        <!-- HEADER -->

        <div class="px-4 pt-4">

            <h2 class="text-lg font-bold text-gray-900">

                <span id="reportModalTitle">
                    Report Content
                </span>

            </h2>

            <p id="reportModalDescription" class="mt-1 text-xs text-gray-400">

                Help us keep the forum safe and respectful by reporting this content.

            </p>

            <hr class="mt-3">

        </div>


        <!-- FORM -->

        <form id="reportForm" method="POST">

            <?php echo csrf_field(); ?>

            <div class="px-4 py-3">

                <p class="mb-2 text-xs font-semibold text-gray-800">

                    Select a reason<span class="text-red-500">*</span>

                </p>


                <div class="space-y-1.5">

                    <?php

                        $reasons = [
                            [
                                'value' => 'spam',
                                'title' => 'Spam',
                                'description' => 'Irrelevant or promotional content',
                                'icon' => 'spam_ic.png',
                            ],

                            [
                                'value' => 'inappropriate',
                                'title' => 'Inappropriate Content',
                                'description' => 'Contains offensive, harmful, or explicit content',
                                'icon' => 'inappropriate_ic.png',
                            ],

                            [
                                'value' => 'harassment',
                                'title' => 'Harassment or Bullying',
                                'description' => 'Targets someone with abusive or harmful behavior',
                                'icon' => 'bully_ic.png',
                            ],

                            [
                                'value' => 'hate_speech',
                                'title' => 'Hate Speech',
                                'description' => 'Contains hate speech or attacks on identity',
                                'icon' => 'hate_ic.png',
                            ],

                            [
                                'value' => 'false_information',
                                'title' => 'False Information',
                                'description' => 'Contains misleading or false information',
                                'icon' => 'info_ic.png',
                            ],

                            [
                                'value' => 'other',
                                'title' => 'Other',
                                'description' => 'Something else or not listed above',
                                'icon' => 'others_ic.png',
                            ],
                        ];

                    ?>


                    <?php $__currentLoopData = $reasons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reason): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label
                            class="flex cursor-pointer items-center justify-between rounded-lg border border-gray-200 p-2.5 hover:bg-gray-50">

                            <div class="flex items-center gap-2.5">

                                <div class="flex h-7 w-7 items-center justify-center">

                                    <img src="<?php echo e(asset('Images/Member-Side/Forums/' . $reason['icon'])); ?>"
                                        alt="<?php echo e($reason['title']); ?>" class="h-6 w-6 object-contain">

                                </div>


                                <div>

                                    <p class="text-xs font-semibold text-gray-900">

                                        <?php echo e($reason['title']); ?>


                                    </p>

                                    <p class="text-[10px] text-gray-400">

                                        <?php echo e($reason['description']); ?>


                                    </p>

                                </div>

                            </div>


                            <input type="radio" name="reason" value="<?php echo e($reason['value']); ?>"
                                class="h-4 w-4 accent-[#123f5e]" required>

                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>


                <!-- ADDITIONAL DETAILS -->

                <div class="mt-3">

                    <label class="text-xs font-semibold text-gray-800">

                        Additional details

                        <span class="font-normal text-gray-400">
                            (optional)
                        </span>

                    </label>


                    <textarea id="reportDetails" name="details" maxlength="300" rows="3" placeholder="Please provide more details..."
                        class="mt-1 w-full resize-none rounded-lg border border-gray-200 p-2.5 text-xs focus:border-[#123f5e] focus:ring-[#123f5e]"></textarea>


                    <p id="reportDetailsCount" class="text-right text-[10px] text-gray-400">

                        0/300

                    </p>

                </div>

            </div>


            <!-- FOOTER -->

            <div class="flex justify-center gap-2 border-t px-4 py-3">

                <button type="button" onclick="closeReportModal()"
                    class="rounded-md border border-gray-300 px-5 py-1.5 text-xs font-semibold text-gray-700">

                    Cancel

                </button>


                <button type="submit" class="rounded-md bg-[#123f5e] px-5 py-1.5 text-xs font-semibold text-white">

                    Submit Report

                </button>

            </div>


            <p class="pb-3 text-center text-[10px] text-gray-400">

                All reports are reviewed by moderators. Thank you!

            </p>

        </form>

    </div>

</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {

        const reportModal =
            document.getElementById('reportModal');

        const reportForm =
            document.getElementById('reportForm');

        const reportDetails =
            document.getElementById('reportDetails');

        const reportDetailsCount =
            document.getElementById('reportDetailsCount');


        /*
        |--------------------------------------------------------------------------
        | Character Counter
        |--------------------------------------------------------------------------
        */

        if (reportDetails && reportDetailsCount) {

            reportDetails.addEventListener('input', function() {

                reportDetailsCount.textContent =
                    `${this.value.length}/300`;

            });

        }


        /*
        |--------------------------------------------------------------------------
        | Reset Report Form
        |--------------------------------------------------------------------------
        */

        window.resetReportForm = function() {

            if (!reportForm) {
                return;
            }

            reportForm.reset();

            if (reportDetailsCount) {

                reportDetailsCount.textContent =
                    '0/300';

            }

        };


        /*
        |--------------------------------------------------------------------------
        | Close Modal
        |--------------------------------------------------------------------------
        */

        window.closeReportModal = function() {

            if (!reportModal) {
                return;
            }

            reportModal.classList.remove('flex');

            reportModal.classList.add('hidden');

            reportModal.setAttribute(
                'aria-hidden',
                'true'
            );

            document.body.classList.remove(
                'overflow-hidden'
            );

        };


        /*
        |--------------------------------------------------------------------------
        | Open Report Modal
        |--------------------------------------------------------------------------
        */

        window.openReportModal = function(type, id) {

            if (!reportModal || !reportForm) {

                console.error(
                    'Report modal or report form not found.'
                );

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | Reset Previous Report Data
            |--------------------------------------------------------------------------
            */

            resetReportForm();


            /*
            |--------------------------------------------------------------------------
            | Set Report Route
            |--------------------------------------------------------------------------
            */

            if (type === 'post') {

                reportForm.action =
                    "/forums/" + id + "/report";

            } else if (type === 'comment') {

                reportForm.action =
                    "/forums/comments/" + id + "/report";

            } else {

                console.error(
                    'Invalid report type:',
                    type
                );

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | Set Modal Text
            |--------------------------------------------------------------------------
            */

            const reportModalTitle =
                document.getElementById(
                    'reportModalTitle'
                );

            const reportModalDescription =
                document.getElementById(
                    'reportModalDescription'
                );


            if (type === 'post') {

                if (reportModalTitle) {

                    reportModalTitle.textContent =
                        'Report Post';

                }

                if (reportModalDescription) {

                    reportModalDescription.textContent =
                        'Help us keep the forum safe and respectful by reporting this post.';

                }

            } else {

                if (reportModalTitle) {

                    reportModalTitle.textContent =
                        'Report Comment';

                }

                if (reportModalDescription) {

                    reportModalDescription.textContent =
                        'Help us keep the forum safe and respectful by reporting this comment.';

                }

            }


            /*
            |--------------------------------------------------------------------------
            | Show Modal
            |--------------------------------------------------------------------------
            */

            reportModal.classList.remove(
                'hidden'
            );

            reportModal.classList.add(
                'flex'
            );

            reportModal.setAttribute(
                'aria-hidden',
                'false'
            );

            document.body.classList.add(
                'overflow-hidden'
            );

        };


        /*
        |--------------------------------------------------------------------------
        | Close When Clicking Outside
        |--------------------------------------------------------------------------
        */

        if (reportModal) {

            reportModal.addEventListener(
                'click',
                function(event) {

                    if (event.target === reportModal) {

                        closeReportModal();

                    }

                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Close With Escape
        |--------------------------------------------------------------------------
        */

        document.addEventListener(
            'keydown',
            function(event) {

                if (
                    event.key === 'Escape' &&
                    reportModal &&
                    !reportModal.classList.contains('hidden')
                ) {

                    closeReportModal();

                }

            }
        );

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/forums/partials/report-modal.blade.php ENDPATH**/ ?>