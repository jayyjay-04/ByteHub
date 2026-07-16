<div id="paymentModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">

    <div class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl overflow-hidden">

        <form id="paymentForm" method="POST" enctype="multipart/form-data">

            <?php echo csrf_field(); ?>

            <div class="p-5">

                <!-- Header -->

                <div class="flex items-center justify-between">

                    <div class="flex items-center gap-3">

                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-600">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5.121 17.804A9 9 0 1118.88 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />

                            </svg>

                        </div>

                        <div>

                            <h2 id="feeTitleHeading" class="text-lg font-bold text-gray-900">

                                Fee Payment

                            </h2>

                            <p class="text-xs text-gray-500">

                                Upload proof of payment.

                            </p>

                        </div>

                    </div>

                    <button type="button" onclick="closePaymentModal()"
                        class="text-2xl text-gray-400 hover:text-red-500 transition">

                        ×

                    </button>

                </div>

                <!-- Payment Details -->

                <div class="mt-5 rounded-xl border border-gray-200 p-4">

                    <h3 class="mb-4 text-base font-semibold text-gray-900">

                        Payment Details

                    </h3>

                    <div class="grid grid-cols-3 gap-4">

                        <div>

                            <p class="text-[11px] text-gray-400">

                                Fee

                            </p>

                            <p id="feeTitle" class="mt-1 text-sm font-semibold text-gray-900">

                            </p>

                        </div>

                        <div>

                            <p class="text-[11px] text-gray-400">

                                Type

                            </p>

                            <p id="feeType" class="mt-1 text-sm capitalize text-gray-700">

                            </p>

                        </div>

                        <div>

                            <p class="text-[11px] text-gray-400">

                                Amount

                            </p>

                            <p id="feeAmount" class="mt-1 text-base font-bold text-[#123f5e]">

                            </p>

                        </div>

                        <div class="col-span-3">

                            <p class="text-[11px] text-gray-400">

                                Description

                            </p>

                            <p id="feeDescription" class="mt-1 text-sm leading-6 text-gray-700">

                            </p>

                        </div>

                        <div class="col-span-3">

                            <p class="text-[11px] text-gray-400">

                                Due Date

                            </p>

                            <p id="feeDueDate" class="mt-1 text-sm font-medium text-gray-800">

                            </p>

                        </div>

                    </div>

                </div>
                <!-- Remarks + Upload -->

                <div class="grid grid-cols-2 gap-5 mt-5">

                    <!-- Remarks -->

                    <div>

                        <h3 class="mb-3 text-base font-semibold text-gray-900">

                            Remarks

                        </h3>

                        <textarea name="remarks" rows="7" placeholder="Add remarks (optional)..."
                            class="w-full h-[180px] resize-none rounded-xl border border-gray-300 bg-gray-50 px-3 py-3 text-sm focus:border-[#123f5e] focus:ring-2 focus:ring-[#123f5e]/20"></textarea>

                    </div>

                    <!-- Upload -->

                    <div>

                        <h3 class="mb-3 text-base font-semibold text-gray-900">

                            Proof of Payment

                        </h3>

                        <label for="proofInput"
                            class="flex h-[180px] cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-[#bfd3e5] bg-[#edf4fa] transition hover:bg-[#e5eff8]">

                            <input id="proofInput" type="file" name="proof_of_payment" accept=".jpg,.jpeg,.png"
                                class="hidden">

                            <div
                                class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-600">

                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />

                                </svg>

                            </div>

                            <p id="selectedFileName" class="mt-4 text-sm font-semibold text-gray-900 text-center px-4">

                                Click to choose a receipt

                            </p>

                            <p class="mt-2 text-xs text-gray-500">

                                JPG, JPEG or PNG

                            </p>

                            <p class="text-xs text-gray-500">

                                Maximum file size: 2MB

                            </p>

                            <p id="uploadTime" class="mt-3 text-xs text-green-600">

                            </p>

                        </label>

                    </div>

                </div>

                <!-- Footer -->

                <div class="mt-6 flex items-center justify-between">

                    <p class="text-xs text-gray-500">

                        Please make sure the uploaded receipt is clear and readable.

                    </p>

                    <div class="flex gap-2">

                        <button type="button" onclick="closePaymentModal()"
                            class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">

                            Cancel

                        </button>

                        <button type="submit"
                            class="rounded-lg bg-[#123f5e] px-5 py-2 text-sm font-semibold text-white hover:bg-[#0f3650] transition">

                            Submit Payment

                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/fees/partials/payment-modal.blade.php ENDPATH**/ ?>