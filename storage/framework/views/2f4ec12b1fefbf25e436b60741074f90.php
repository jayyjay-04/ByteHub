

<?php $__env->startSection('page-title', 'Members Management'); ?>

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

    <div class="h-[calc(100vh-120px)] flex flex-col gap-4 overflow-hidden">

        <!-- HEADER -->

        <div>

            <h1 class="text-4xl font-bold text-gray-900">
                Members Management
            </h1>

            <p class="text-gray-500 mt-1">
                View, search, and manage all users.
            </p>

        </div>


        <div class="flex-shrink-0 rounded-xl border bg-white p-3 shadow-sm">

            <!-- FILTERS -->

            <div class="flex-shrink-0 rounded-xl border bg-white p-4 shadow-sm">

                <form method="GET" id="memberFiltersForm" class="space-y-3">

                    <!-- FILTER INPUTS -->

                    <div
                        class="grid grid-cols-1 gap-3
                   sm:grid-cols-2
                   lg:grid-cols-3
                   xl:grid-cols-[minmax(260px,1.5fr)_160px_150px_140px_150px_170px]">

                        <!-- SEARCH -->

                        <div class="w-full">

                            <div class="relative">

                                <img src="<?php echo e(asset('Images/event-mngt-imgs/search (1).png')); ?>" alt="Search"
                                    class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 object-contain">

                                <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                                    placeholder="Search name, email, or student ID..."
                                    class="h-10 w-full rounded-lg border border-gray-300 bg-white pl-11 pr-4 text-sm text-gray-700
                               focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/10">

                            </div>

                        </div>


                        <!-- YEAR LEVEL -->

                        <select name="year_level" id="yearLevelFilter"
                            class="h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-700
                       focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/10">

                            <option value="">
                                All Year Levels
                            </option>

                            <option value="1st Year" <?php echo e(request('year_level') === '1st Year' ? 'selected' : ''); ?>>
                                1st Year
                            </option>

                            <option value="2nd Year" <?php echo e(request('year_level') === '2nd Year' ? 'selected' : ''); ?>>
                                2nd Year
                            </option>

                            <option value="3rd Year" <?php echo e(request('year_level') === '3rd Year' ? 'selected' : ''); ?>>
                                3rd Year
                            </option>

                            <option value="4th Year" <?php echo e(request('year_level') === '4th Year' ? 'selected' : ''); ?>>
                                4th Year
                            </option>

                        </select>


                        <!-- SECTION -->

                        <select name="section" id="sectionFilter"
                            class="h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-700
                       focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/10">

                            <option value="">
                                All Sections
                            </option>

                            <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($section); ?>" <?php echo e(request('section') === $section ? 'selected' : ''); ?>>

                                    <?php echo e($section); ?>


                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </select>


                        <!-- ROLE -->

                        <select name="role" id="roleFilter"
                            class="h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-700
                       focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/10">

                            <option value="" <?php echo e(request('role') === '' ? 'selected' : ''); ?>>
                                All Roles
                            </option>

                            <option value="admin" <?php echo e(request('role') === 'admin' ? 'selected' : ''); ?>>
                                Admin
                            </option>

                            <option value="officer" <?php echo e(request('role') === 'officer' ? 'selected' : ''); ?>>
                                Officer
                            </option>

                            <option value="member" <?php echo e(request('role') === 'member' ? 'selected' : ''); ?>>
                                Member
                            </option>

                            <option value="applicant" <?php echo e(request('role') === 'applicant' ? 'selected' : ''); ?>>
                                Applicant
                            </option>

                        </select>


                        <!-- STATUS -->

                        <select name="status" id="statusFilter"
                            class="h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-700
                       focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/10">

                            <option value="" <?php echo e(request('status') === '' ? 'selected' : ''); ?>>
                                All Statuses
                            </option>

                            <option value="active" <?php echo e(request('status') === 'active' ? 'selected' : ''); ?>>
                                Active
                            </option>

                            <option value="pending" <?php echo e(request('status') === 'pending' ? 'selected' : ''); ?>>
                                Pending
                            </option>

                            <option value="suspended" <?php echo e(request('status') === 'suspended' ? 'selected' : ''); ?>>
                                Suspended
                            </option>

                            <option value="inactive" <?php echo e(request('status') === 'inactive' ? 'selected' : ''); ?>>
                                Inactive
                            </option>

                        </select>


                        <!-- SORT -->

                        <select name="sort" id="sortFilter"
                            class="h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-700
                       focus:border-[#123f5e] focus:outline-none focus:ring-2 focus:ring-[#123f5e]/10">

                            <option value="az" <?php echo e(request('sort', 'az') === 'az' ? 'selected' : ''); ?>>
                                A-Z
                            </option>

                            <option value="za" <?php echo e(request('sort', 'az') === 'za' ? 'selected' : ''); ?>>
                                Z-A
                            </option>

                            <option value="oldest" <?php echo e(request('sort', 'az') === 'oldest' ? 'selected' : ''); ?>>
                                Oldest to Newest
                            </option>

                            <option value="newest" <?php echo e(request('sort', 'az') === 'newest' ? 'selected' : ''); ?>>
                                Newest to Oldest
                            </option>

                        </select>

                    </div>


                    <!-- ACTION BUTTONS -->

                    <div
                        class="flex flex-col gap-2 border-t border-gray-100 pt-3
                   sm:flex-row sm:flex-wrap sm:items-center sm:justify-end">

                        <!-- APPLY / CLEAR FILTERS -->

                        <button type="button" id="filterButton"
                            class="inline-flex h-10 items-center justify-center whitespace-nowrap rounded-lg bg-[#123f5e]
                       px-5 text-sm font-medium text-white transition hover:bg-[#0f3650]">

                            Apply Filters

                        </button>


                        <!-- CREATE REPORT -->

                        <a href="<?php echo e(route('admin.members.reports.generate', request()->except('page'))); ?>" target="_blank"
                            class="inline-flex h-10 items-center justify-center whitespace-nowrap rounded-lg bg-green-600
                       px-5 text-sm font-medium text-white transition hover:bg-green-700">

                            Create Report

                        </a>


                        <!-- MEMBERSHIP ARCHIVE -->

                        <a href="<?php echo e(route('admin.members.membership-archive')); ?>"
                            class="inline-flex h-10 items-center justify-center whitespace-nowrap rounded-lg bg-[#123f5e]
                       px-5 text-sm font-medium text-white transition hover:bg-[#0f3650]">

                            Membership Archive

                        </a>


                        <!-- ARCHIVED -->

                        <button type="button" onclick="openArchivedModal()"
                            class="inline-flex h-10 items-center justify-center whitespace-nowrap rounded-lg bg-[#9EB4C5]
                       px-5 text-sm font-medium text-white transition hover:bg-[#4D6E88]">

                            Archived

                        </button>

                    </div>

                </form>

            </div>

            <!-- TABLE AREA -->

            <div class="flex-1 overflow-hidden">

                <?php echo $__env->make('admin.members.partials.members-table', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            </div>


            <!-- PAGINATION -->

            <div class="flex justify-end flex-shrink-0">

                <?php echo e($members->links()); ?>


            </div>


            <!-- EDIT MODAL -->

            <?php echo $__env->make('admin.members.partials.edit-member-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


            <!-- VIEW MODAL -->

            <?php echo $__env->make('admin.members.partials.view-member-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


            <!-- ARCHIVED MODAL -->

            <?php echo $__env->make('admin.members.partials.archived-members-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        </div>


        <script>
            /*
                            |--------------------------------------------------------------------------
                            | Archived Members Modal
                            |--------------------------------------------------------------------------
                            */

            function openArchivedModal() {

                fetch("<?php echo e(route('admin.members.archived')); ?>")

                    .then(response => response.text())

                    .then(html => {

                        document
                            .getElementById('archivedMembersContent')
                            .innerHTML = html;

                        document
                            .getElementById('archivedMembersModal')
                            .classList
                            .remove('hidden');

                    });

            }


            function closeArchivedModal() {

                document
                    .getElementById('archivedMembersModal')
                    .classList
                    .add('hidden');

            }


            /*
            |--------------------------------------------------------------------------
            | Filter Elements
            |--------------------------------------------------------------------------
            */

            const memberFiltersForm =
                document.getElementById('memberFiltersForm');

            const yearLevelFilter =
                document.getElementById('yearLevelFilter');

            const sectionFilter =
                document.getElementById('sectionFilter');

            const sortFilter =
                document.getElementById('sortFilter');

            const filterButton =
                document.getElementById('filterButton');


            /*
            |--------------------------------------------------------------------------
            | Determine Active Filters
            |--------------------------------------------------------------------------
            |
            | A-Z is the default sort, so sort=az does NOT count as an
            | active filter.
            |
            */

            const params =
                new URLSearchParams(window.location.search);

            const hasActiveFilters =
                params.has('search') ||
                params.has('year_level') ||
                params.has('section') ||
                params.has('role') ||
                params.has('status') ||
                params.get('sort') === 'za' ||
                params.get('sort') === 'oldest' ||
                params.get('sort') === 'newest';


            /*
            |--------------------------------------------------------------------------
            | Initial Button State
            |--------------------------------------------------------------------------
            */

            if (hasActiveFilters) {

                filterButton.textContent = 'Clear Filters';

            } else {

                filterButton.textContent = 'Apply Filters';

            }


            /*
            |--------------------------------------------------------------------------
            | Detect Filter Changes
            |--------------------------------------------------------------------------
            |
            | If Clear Filters is currently displayed and the user changes
            | any filter, change the button back to Apply Filters.
            |
            */

            const filterInputs =
                memberFiltersForm.querySelectorAll(
                    'input, select'
                );

            filterInputs.forEach(input => {

                input.addEventListener(
                    'change',
                    function() {

                        filterButton.textContent =
                            'Apply Filters';

                    }
                );

                input.addEventListener(
                    'input',
                    function() {

                        filterButton.textContent =
                            'Apply Filters';

                    }
                );

            });


            /*
            |--------------------------------------------------------------------------
            | Year Level → Section
            |--------------------------------------------------------------------------
            |
            | Changing Year Level clears the Section selection because the
            | available sections depend on the selected Year Level.
            |
            */

            yearLevelFilter.addEventListener(
                'change',
                function() {

                    sectionFilter.value = '';

                    filterButton.textContent =
                        'Apply Filters';

                }
            );


            /*
            |--------------------------------------------------------------------------
            | Apply / Clear Filters
            |--------------------------------------------------------------------------
            */

            filterButton.addEventListener(
                'click',
                function() {

                    /*
                    |--------------------------------------------------------------------------
                    | Clear Filters
                    |--------------------------------------------------------------------------
                    */

                    if (
                        this.textContent.trim() ===
                        'Clear Filters'
                    ) {

                        window.location.href =
                            "<?php echo e(route('admin.members.index')); ?>?sort=az";

                        return;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Apply Filters
                    |--------------------------------------------------------------------------
                    */

                    memberFiltersForm.submit();

                }
            );
        </script>

    <?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/members/index.blade.php ENDPATH**/ ?>