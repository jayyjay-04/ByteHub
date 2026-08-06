<div class="bg-white rounded-2xl border border-gray-200 shadow-sm flex-1 flex flex-col">

    <div class="px-6 py-5 border-b border-gray-200">

        <h2 class="text-xl font-bold text-gray-900">

            Member QR Code

        </h2>

        <p class="text-sm text-gray-500 mt-1">

            Present this QR code during attendance verification.

        </p>

    </div>

    <div class="flex-1 flex flex-col items-center justify-center p-6">

        <?php if($profile->qr_code_path): ?>
            <img src="<?php echo e(Storage::disk(config('filesystems.default'))->url($profile->qr_code_path)); ?>"
                class="w-56 h-56 object-contain border border-gray-200 rounded-xl">

            <a href="<?php echo e(Storage::disk(config('filesystems.default'))->url($profile->qr_code_path)); ?>"
                download="Member_QR_Code_<?php echo e($profile->student_number); ?>.png"
                class="mt-6 inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-gray-300 hover:bg-gray-50 transition">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />

                </svg>

                Download QR Code

            </a>
        <?php else: ?>
            <div
                class="w-56 h-56 border-2 border-dashed border-gray-300 rounded-xl flex items-center justify-center text-gray-400">

                No QR Code Available

            </div>
        <?php endif; ?>

    </div>

</div>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/profile/partials/qr-code.blade.php ENDPATH**/ ?>