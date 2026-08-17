

<?php $__env->startSection('page-title', 'Meeting Management'); ?>

<?php $__env->startSection('content'); ?>

    <?php if (isset($component)) { $__componentOriginal9d684e94d8294933a712f81f8101e557 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d684e94d8294933a712f81f8101e557 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-success','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-success'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9d684e94d8294933a712f81f8101e557)): ?>
<?php $attributes = $__attributesOriginal9d684e94d8294933a712f81f8101e557; ?>
<?php unset($__attributesOriginal9d684e94d8294933a712f81f8101e557); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9d684e94d8294933a712f81f8101e557)): ?>
<?php $component = $__componentOriginal9d684e94d8294933a712f81f8101e557; ?>
<?php unset($__componentOriginal9d684e94d8294933a712f81f8101e557); ?>
<?php endif; ?>

    <?php if (isset($component)) { $__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-error','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3)): ?>
<?php $attributes = $__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3; ?>
<?php unset($__attributesOriginal9f8e81b29df95f108aa662b57c2bb9b3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3)): ?>
<?php $component = $__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3; ?>
<?php unset($__componentOriginal9f8e81b29df95f108aa662b57c2bb9b3); ?>
<?php endif; ?>

    <div class="h-[calc(100vh-120px)] flex flex-col gap-5 overflow-y-auto overflow-x-hidden pr-2">

        <!-- HEADER -->

        <div class="flex items-center justify-between">

            <div>

                <h1 class="text-3xl font-bold text-gray-800">

                    Meetings

                </h1>

                <p class="mt-2 text-gray-500">

                    Post and manage virtual meeting links for scheduled discussions.

                </p>

            </div>

            <button onclick="openCreateMeetingModal()"
                class="rounded-xl bg-[#123f5e] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0f3650]">

                + Create Meeting Link

            </button>

        </div>

        <!-- FILTERS -->

        <form method="GET" class="rounded-2xl border border-gray-200 bg-white px-6 py-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div class="flex items-center gap-12">

                    <button type="submit" name="status" value="all"
                        class="pb-3 text-sm transition

                    <?php echo e(request('status', 'all') == 'all'
                        ? 'border-b-2 border-[#123f5e] font-semibold text-[#123f5e]'
                        : 'text-gray-500'); ?>">

                        All Links

                    </button>

                    <button type="submit" name="status" value="upcoming"
                        class="pb-3 text-sm transition

                    <?php echo e(request('status') == 'upcoming'
                        ? 'border-b-2 border-[#123f5e] font-semibold text-[#123f5e]'
                        : 'text-gray-500'); ?>">

                        Upcoming

                    </button>

                    <button type="submit" name="status" value="ongoing"
                        class="pb-3 text-sm transition

                    <?php echo e(request('status') == 'ongoing'
                        ? 'border-b-2 border-[#123f5e] font-semibold text-[#123f5e]'
                        : 'text-gray-500'); ?>">

                        On-going

                    </button>

                    <button type="submit" name="status" value="finished"
                        class="pb-3 text-sm transition

                    <?php echo e(request('status') == 'finished'
                        ? 'border-b-2 border-[#123f5e] font-semibold text-[#123f5e]'
                        : 'text-gray-500'); ?>">

                        Finished

                    </button>

                </div>

                <div class="relative">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />

                    </svg>

                    <div class="relative">

                        <img src="<?php echo e(asset('Images/event-mngt-imgs/search (1).png')); ?>" alt="Search"
                            class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 object-contain">

                        <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                            placeholder="Search meeting title..." onchange="this.form.submit()"
                            class="h-11 w-72 rounded-lg border border-gray-300 pl-11 pr-4 text-sm focus:border-[#123f5e] focus:outline-none">

                    </div>

                </div>

            </div>

        </form>

        <!-- MEETINGS -->

        <div class="space-y-4">

            <?php $__empty_1 = true; $__currentLoopData = $meetings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $meeting): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php echo $__env->make('admin.meetings.partials.meeting-card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <div class="rounded-2xl border border-dashed border-gray-300 bg-white py-20 text-center">

                    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-16 w-16 text-gray-300" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                    </svg>

                    <h2 class="mt-5 text-xl font-semibold text-gray-700">

                        No Meeting Links

                    </h2>

                    <p class="mt-2 text-gray-500">

                        Create your first meeting link.

                    </p>

                </div>
            <?php endif; ?>

        </div>

    </div>

    <?php echo $__env->make('admin.meetings.partials.create-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->make('admin.meetings.partials.edit-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->make('admin.meetings.partials.scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/meetings/index.blade.php ENDPATH**/ ?>