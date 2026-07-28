

<?php
    use Illuminate\Support\Facades\Storage;
?>

<?php $__env->startSection('title', 'Events'); ?>

<?php $__env->startSection('content'); ?>

    <div class="h-[calc(100vh-120px)] overflow-y-auto overflow-x-hidden pr-2 max-w-7xl mx-auto">

        <!-- Banner -->

        <div class="relative overflow-hidden rounded-2xl bg-[#123f5e] text-white mb-7 shadow-lg">

            <div class="absolute inset-0">

                <img src="<?php echo e(asset('Images/Member-Side/Events/events_headerBG.png')); ?>" class="w-full h-full object-cover">

            </div>

            <div class="relative px-7 py-5 flex justify-between items-center">

                <!-- LEFT -->

                <div>

                    <div class="inline-flex items-center gap-2 bg-white/20 rounded-lg px-4 py-2 mb-5">

                        <img src="<?php echo e(asset('Images/Member-Side/Events/date.png')); ?>" alt="Date"
                            class="h-5 w-5 object-contain">

                        <?php echo e(now()->format('F d, Y')); ?>


                    </div>

                    <h1 class="text-[28px] font-bold">

                        Good Day,

                        <?php echo e($memberProfile->fullName()); ?>


                    </h1>

                    <p class="mt-2 text-blue-100">

                        Your gateway to upcoming activities, programs, and opportunities.

                    </p>

                </div>

                <!-- QR -->

                <div>

                    <div id="qrPreview" class="bg-white rounded-xl p-3 shadow-lg cursor-pointer hover:scale-105 transition">

                        <?php if($memberProfile->qr_code_path): ?>
                            <img src="<?php echo e(Storage::disk(config('filesystems.default'))->url($memberProfile->qr_code_path)); ?>"
                                class="w-32 h-32 object-contain">
                        <?php else: ?>
                            <div class="w-32 h-32 flex items-center justify-center text-gray-400">

                                No QR

                            </div>
                        <?php endif; ?>

                        <p class="text-xs text-gray-700 text-center mt-2">

                            QR Code for attendance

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

                <?php if($memberProfile->qr_code_path): ?>
                    <img src="<?php echo e(Storage::disk(config('filesystems.default'))->url($memberProfile->qr_code_path)); ?>"
                        class="w-96 h-96 object-contain">
                <?php endif; ?>

                <p class="mt-4 text-center font-semibold text-lg">

                    <?php echo e($memberProfile->fullName()); ?>


                </p>

                <p class="text-center text-gray-500">

                    Membership ID:
                    <?php echo e($memberProfile->membership_id); ?>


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
        <?php echo $__env->make('member.events.scripts.event-js', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/member/events/index.blade.php ENDPATH**/ ?>