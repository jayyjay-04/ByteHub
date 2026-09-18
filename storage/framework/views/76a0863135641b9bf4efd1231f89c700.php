

<?php
    use Illuminate\Support\Facades\Storage;

    $memberProfile = auth()->user()->memberProfile;
?>

<?php $__env->startSection('title', 'Events'); ?>

<?php $__env->startSection('content'); ?>

    <div class="h-[calc(100vh-120px)] overflow-y-auto overflow-x-hidden pr-2 max-w-7xl mx-auto">

        <!-- BANNER -->

        <div class="relative mb-5 overflow-hidden rounded-2xl bg-[#123f5e] text-white shadow-lg sm:mb-7">

            <!-- BACKGROUND -->

            <div class="absolute inset-0">

                <img src="<?php echo e(asset('Images/Member-Side/Events/events_headerBG.png')); ?>" alt="Events Header"
                    class="h-full w-full object-cover">

            </div>


            <!-- CONTENT -->

            <div class="relative flex items-center justify-between gap-3 px-4 py-4 sm:gap-5 sm:px-6 sm:py-5 lg:px-7">

                <!-- LEFT -->

                <div class="min-w-0 flex-1">

                    <!-- DATE -->

                    <div
                        class="mb-3 inline-flex items-center gap-1.5 rounded-lg bg-white/20 px-2.5 py-1.5 text-[10px] sm:mb-5 sm:gap-2 sm:px-4 sm:py-2 sm:text-sm">

                        <img src="<?php echo e(asset('Images/Member-Side/Events/date.png')); ?>" alt="Date"
                            class="h-3.5 w-3.5 object-contain sm:h-5 sm:w-5">

                        <span class="whitespace-nowrap">
                            <?php echo e(now()->format('F d, Y')); ?>

                        </span>

                    </div>


                    <!-- GREETING -->

                    <h1 class="break-words text-[18px] font-bold leading-tight sm:text-[24px] lg:text-[28px]">

                        Good Day,

                        <span class="block sm:inline">
                            <?php echo e($memberProfile?->fullName() ?? auth()->user()->username); ?>

                        </span>

                    </h1>


                    <!-- DESCRIPTION -->

                    <p class="mt-1.5 max-w-[420px] text-[9px] leading-4 text-blue-100 sm:mt-2 sm:text-xs lg:text-sm">

                        Your gateway to upcoming activities, programs, and opportunities.

                    </p>

                </div>


                <!-- QR -->

                <div class="flex shrink-0 justify-center">

                    <div id="qrPreview"
                        class="flex w-[110px] flex-col items-center rounded-lg bg-white p-1.5 shadow-lg cursor-pointer transition hover:scale-105 sm:w-[130px] sm:rounded-xl sm:p-2 lg:w-[160px] lg:p-3">

                        <?php if($memberProfile?->qr_code_path): ?>
                            <img src="<?php echo e(Storage::disk(config('filesystems.default'))->url($memberProfile->qr_code_path)); ?>"
                                alt="QR Code" class="h-[70px] w-[70px] object-contain sm:h-24 sm:w-24 lg:h-32 lg:w-32">
                        <?php else: ?>
                            <div
                                class="flex h-[70px] w-[70px] items-center justify-center text-[9px] text-gray-400 sm:h-24 sm:w-24 sm:text-xs lg:h-32 lg:w-32">

                                No QR

                            </div>
                        <?php endif; ?>

                        <p
                            class="mt-1 w-full text-center text-[7px] leading-tight text-gray-700 sm:mt-2 sm:text-[9px] lg:text-xs">

                            View Qr

                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- QR Modal -->

        <div id="qrModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center">

            <div class="relative bg-white rounded-2xl p-6">

                <button id="closeQrModal" class="absolute top-3 right-4 text-3xl text-red-500">

                    ×

                </button>

                <?php if($memberProfile?->qr_code_path): ?>
                    <img src="<?php echo e(Storage::disk(config('filesystems.default'))->url($memberProfile->qr_code_path)); ?>"
                        class="w-96 h-96 object-contain">
                <?php endif; ?>

                <p class="mt-4 text-center font-semibold text-lg">

                    <?php echo e($memberProfile?->fullName() ?? auth()->user()->username); ?>


                </p>

                <p class="text-center text-gray-500">

                    Membership ID:
                    <?php echo e($memberProfile?->membership_id ?? 'Not Assigned Yet'); ?>


                </p>

            </div>

        </div>

        <!-- STATUS TABS -->

        <div class="flex justify-center mb-8">

            <div class="bg-white rounded-full shadow-md p-1 flex w-[460px]">

                <a href="<?php echo e(route('member.events.index', ['status' => 'upcoming'])); ?>"
                    class="flex-1 text-center py-2 rounded-full text-sm font-medium transition

                <?php echo e(request('status', 'upcoming') == 'upcoming'
                    ? 'text-[#123f5e] border-b-[3px] border-[#123f5e]'
                    : 'text-gray-400'); ?>">

                    Upcoming

                </a>

                <a href="<?php echo e(route('member.events.index', ['status' => 'present'])); ?>"
                    class="flex-1 text-center py-2 rounded-full text-sm font-medium transition

                <?php echo e(request('status') == 'present' ? 'text-[#123f5e] border-b-[3px] border-[#123f5e]' : 'text-gray-400'); ?>">

                    Present

                </a>

                <a href="<?php echo e(route('member.events.index', ['status' => 'finished'])); ?>"
                    class="flex-1 text-center py-2 rounded-full text-sm font-medium transition

                <?php echo e(request('status') == 'finished' ? 'text-[#123f5e] border-b-[3px] border-[#123f5e]' : 'text-gray-400'); ?>">

                    Finished

                </a>

            </div>

        </div>

        <!-- EVENTS -->

        <?php if($events->count()): ?>
            <?php echo $__env->make('member.events.partials.event-carousel', [
                'posts' => $events,
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php else: ?>
            <div class="bg-white rounded-2xl border border-[#d9e2ec] p-20 text-center">

                <h2 class="text-2xl font-semibold text-gray-700">

                    No Events Available

                </h2>

                <p class="mt-3 text-gray-500">

                    There are currently no events available.

                </p>

            </div>
        <?php endif; ?>

    </div>

    <?php echo $__env->make('member.events.partials.event-details-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->make('member.events.partials.pre-register-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php $__env->startPush('scripts'); ?>
        <script>
            window.calendarOpenEventId = <?php echo json_encode(request('openEvent'), 15, 512) ?>;
        </script>

        <?php echo $__env->make('member.events.scripts.event-js', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/member/events/index.blade.php ENDPATH**/ ?>