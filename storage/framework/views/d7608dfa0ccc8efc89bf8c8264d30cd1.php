

<?php $__env->startSection('page-title', 'Events Management'); ?>

<?php $__env->startSection('content'); ?>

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

    <!-- MAIN PAGE CONTAINER -->

    <div class="h-[calc(100vh-120px)] flex flex-col gap-3 sm:gap-4 overflow-y-auto overflow-x-hidden pr-1 sm:pr-2">

        <!-- HEADER -->

        <div class="flex-shrink-0">

            <h1 class="text-2xl sm:text-4xl font-bold text-gray-900">

                Events Management

            </h1>

            <p class="text-[11px] sm:text-base text-gray-500 mt-1">

                Create, edit, manage, and post organizational events.

            </p>

        </div>


        <!-- STATS -->

        <div class="flex-shrink-0">

            <?php echo $__env->make('admin.events.partials.stats-cards', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        </div>


        <!-- FILTER BAR -->

        <div class="bg-white border rounded-xl p-3 sm:p-3 shadow-sm flex-shrink-0">

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center">

                <!-- FILTER LINKS -->

                <div
                    class="flex gap-4 sm:gap-6 text-[11px] sm:text-sm overflow-x-auto whitespace-nowrap pb-1 sm:pb-0 scrollbar-hide">

                    <a href="<?php echo e(route('admin.events.index')); ?>"
                        class="shrink-0 <?php echo e(!request('filter') ? 'font-semibold border-b-2 border-[#123f5e] pb-1 sm:pb-2 text-[#123f5e]' : 'text-gray-500'); ?>">

                        All Events

                    </a>


                    <a href="<?php echo e(route('admin.events.index', ['filter' => 'upcoming'])); ?>"
                        class="shrink-0 <?php echo e(request('filter') == 'upcoming'
                            ? 'font-semibold border-b-2 border-[#123f5e] pb-1 sm:pb-2 text-[#123f5e]'
                            : 'text-gray-500'); ?>">

                        Upcoming

                    </a>


                    <a href="<?php echo e(route('admin.events.index', ['filter' => 'present'])); ?>"
                        class="shrink-0 <?php echo e(request('filter') == 'present'
                            ? 'font-semibold border-b-2 border-[#123f5e] pb-1 sm:pb-2 text-[#123f5e]'
                            : 'text-gray-500'); ?>">

                        Present

                    </a>


                    <a href="<?php echo e(route('admin.events.index', ['filter' => 'finished'])); ?>"
                        class="shrink-0 <?php echo e(request('filter') == 'finished'
                            ? 'font-semibold border-b-2 border-[#123f5e] pb-1 sm:pb-2 text-[#123f5e]'
                            : 'text-gray-500'); ?>">

                        Finished

                    </a>

                </div>


                <!-- SEARCH + BUTTONS -->

                <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 w-full sm:w-auto">

                    <!-- SEARCH -->

                    <form method="GET" class="w-full sm:w-auto">

                        <?php if(request('filter')): ?>
                            <input type="hidden" name="filter" value="<?php echo e(request('filter')); ?>">
                        <?php endif; ?>


                        <div class="relative w-full">

                            <img src="<?php echo e(asset('Images/event-mngt-imgs/search (1).png')); ?>" alt="Search"
                                class="absolute left-3 top-1/2 h-4 w-4 sm:h-5 sm:w-5 -translate-y-1/2 object-contain">

                            <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                                placeholder="Search events..."
                                class="h-9 sm:h-10
                                       w-full sm:w-64
                                       rounded-lg
                                       border
                                       pl-9 sm:pl-11
                                       pr-4
                                       text-[11px] sm:text-sm
                                       focus:outline-none
                                       focus:ring-2
                                       focus:ring-[#123f5e]/20">

                        </div>

                    </form>


                    <!-- MOBILE BUTTON ROW -->

                    <div class="flex items-center gap-2 w-full sm:w-auto">

                        <!-- CREATE EVENT -->

                        <button onclick="openCreateModal()"
                            class="flex flex-1 sm:flex-none
                                   h-9 sm:h-10
                                   items-center justify-center
                                   gap-1.5 sm:gap-2
                                   rounded-lg
                                   bg-[#123f5e]
                                   px-3 sm:px-4
                                   text-[10px] sm:text-sm
                                   text-white
                                   transition
                                   hover:bg-[#0f3650]
                                   whitespace-nowrap">

                            <img src="<?php echo e(asset('Images/event-mngt-imgs/plus.png')); ?>" alt="Create"
                                class="h-3.5 w-3.5 sm:h-4 sm:w-4 object-contain">

                            Create Event

                        </button>


                        <!-- ARCHIVED -->

                        <button type="button" onclick="openArchivedEventsModal()"
                            class="flex-1 sm:flex-none
                                   h-9 sm:h-10
                                   px-3 sm:px-5
                                   bg-[#9EB4C5]
                                   hover:bg-[#4D6E88]
                                   text-white
                                   rounded-lg
                                   text-[10px] sm:text-sm
                                   transition
                                   whitespace-nowrap">

                            Archived

                        </button>

                    </div>

                </div>

            </div>

        </div>


        <!-- TABLE SECTION -->

        <div class="flex-shrink-0 min-w-0">

            <?php echo $__env->make('admin.events.partials.events-table', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        </div>

        <?php if($events->hasPages()): ?>
            <div class="px-4 pb-4">
                <?php echo e($events->onEachSide(1)->links()); ?>

            </div>
        <?php endif; ?>


        <!-- MODALS -->

        <?php echo $__env->make('admin.events.partials.create-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->make('admin.events.partials.edit-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->make('admin.events.partials.participants-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->make('admin.events.partials.scan-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->make('admin.events.partials.event-details-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->make('admin.events.partials.report-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->make('admin.events.partials.archived-events-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


        <!-- SUCCESS ALERT -->

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const successAlert =
                    document.getElementById('successAlert');

                if (successAlert) {

                    setTimeout(() => {

                        successAlert.style.transition =
                            'opacity 0.5s ease';

                        successAlert.style.opacity = '0';

                        setTimeout(() => {

                            successAlert.remove();

                        }, 500);

                    }, 5000);

                }

            });
        </script>

    </div>


    <script>
        function openArchivedEventsModal() {

            fetch("<?php echo e(route('admin.events.archived')); ?>")

                .then(response => response.text())

                .then(html => {

                    document
                        .getElementById("archivedEventsContent")
                        .innerHTML = html;

                    document
                        .getElementById("archivedEventsModal")
                        .classList
                        .remove("hidden");

                });

        }


        function closeArchivedEventsModal() {

            document
                .getElementById("archivedEventsModal")
                .classList
                .add("hidden");

        }
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/events/index.blade.php ENDPATH**/ ?>