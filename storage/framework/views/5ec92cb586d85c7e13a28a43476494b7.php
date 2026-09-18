<div id="paymentModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">

    <div class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl overflow-hidden">

        <form id="paymentForm" method="POST" enctype="multipart/form-data">

            <?php echo csrf_field(); ?>

            <div class="p-5">

                <!-- Header -->

                <div class="flex items-center justify-between">

                    <div class="flex items-center gap-3">

                        <div class="flex h-10 w-10 items-center justify-center">

                            <img src="<?php echo e(asset('Images/Member-Side/Fees/dues.png')); ?>" alt="Payment"
                                class="h-10 w-10 object-contain">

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
                        class="text-3xl leading-none text-gray-500 transition hover:text-red-500">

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

                            <div class="flex h-12 w-12 items-center justify-center">

                                <img src="<?php echo e(asset('Images/Member-Side/Fees/upload.png')); ?>" alt="Upload"
                                    class="h-12 w-12 object-contain">

                            </div>

                            <p id="selectedFileName" class="mt-4 px-4 text-center text-sm font-semibold text-gray-900">

                                Click to choose a receipt

                            </p>

                            <div id="attachmentStatus"
                                class="hidden mt-2 items-center gap-2 rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">

                                <span class="h-2 w-2 rounded-full bg-green-500"></span>

                                Attachment selected

                            </div>

                            <p class="mt-2 text-xs text-gray-500">

                                JPG, JPEG or PNG

                            </p>

                            <p class="text-xs text-gray-500">

                                Maximum file size: 2MB

                            </p>

                        </label>

                        <div id="existingAttachmentIndicator"
                            class="hidden mt-3 rounded-lg border border-yellow-200 bg-yellow-50 px-3 py-2">

                            <p class="text-xs font-medium text-yellow-800">

                                Previous payment submission found.

                            </p>

                            <a id="existingAttachmentLink" href="#" target="_blank"
                                class="mt-1 inline-block text-xs font-semibold text-[#123f5e] hover:underline">

                                View previous receipt

                            </a>

                        </div>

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