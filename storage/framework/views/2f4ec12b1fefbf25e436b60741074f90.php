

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

        <!-- FILTERS -->

        <div class="flex-shrink-0 rounded-xl border bg-white p-3 shadow-sm">

            <form method="GET">

                <div class="flex flex-wrap items-center gap-3">

                    <!-- SEARCH -->

                    <div class="w-full min-w-[230px] lg:w-[350px]">

                        <div class="relative">

                            <img src="<?php echo e(asset('Images/event-mngt-imgs/search (1).png')); ?>" alt="Search"
                                class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 object-contain">

                            <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                                placeholder="Search name, email, or student ID..."
                                class="h-10 w-full rounded-lg border pl-11 pr-4 text-sm">

                        </div>

                    </div>


                    <!-- YEAR -->

                    <select name="year_level" class="h-10 w-full rounded-lg border px-3 text-sm sm:w-[150px]">

                        <option value="" <?php echo e(request('year_level') == '' ? 'selected' : ''); ?>>

                            All Year Levels

                        </option>

                        <option value="1st Year" <?php echo e(request('year_level') == '1st Year' ? 'selected' : ''); ?>>

                            1st Year

                        </option>

                        <option value="2nd Year" <?php echo e(request('year_level') == '2nd Year' ? 'selected' : ''); ?>>

                            2nd Year

                        </option>

                        <option value="3rd Year" <?php echo e(request('year_level') == '3rd Year' ? 'selected' : ''); ?>>

                            3rd Year

                        </option>

                        <option value="4th Year" <?php echo e(request('year_level') == '4th Year' ? 'selected' : ''); ?>>

                            4th Year

                        </option>

                    </select>


                    <!-- SECTION -->

                    <select name="section" class="h-10 w-full rounded-lg border px-3 text-sm sm:w-[135px]">

                        <option value="" <?php echo e(request('section') == '' ? 'selected' : ''); ?>>

                            All Sections

                        </option>

                        <option value="A" <?php echo e(request('section') == 'A' ? 'selected' : ''); ?>>

                            A

                        </option>

                        <option value="B" <?php echo e(request('section') == 'B' ? 'selected' : ''); ?>>

                            B

                        </option>

                        <option value="C" <?php echo e(request('section') == 'C' ? 'selected' : ''); ?>>

                            C

                        </option>

                        <option value="D" <?php echo e(request('section') == 'D' ? 'selected' : ''); ?>>

                            D

                        </option>

                    </select>


                    <!-- ROLE -->

                    <select name="role" class="h-10 w-full rounded-lg border px-3 text-sm sm:w-[130px]">

                        <option value="" <?php echo e(request('role') == '' ? 'selected' : ''); ?>>

                            All Roles

                        </option>

                        <option value="admin" <?php echo e(request('role') == 'admin' ? 'selected' : ''); ?>>

                            Admin

                        </option>

                        <option value="officer" <?php echo e(request('role') == 'officer' ? 'selected' : ''); ?>>

                            Officer

                        </option>

                        <option value="member" <?php echo e(request('role') == 'member' ? 'selected' : ''); ?>>

                            Member

                        </option>

                        <option value="applicant" <?php echo e(request('role') == 'applicant' ? 'selected' : ''); ?>>

                            Applicant

                        </option>

                    </select>


                    <!-- STATUS -->

                    <select name="status" class="h-10 w-full rounded-lg border px-3 text-sm sm:w-[140px]">

                        <option value="" <?php echo e(request('status') == '' ? 'selected' : ''); ?>>

                            All Statuses

                        </option>

                        <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>

                            Active

                        </option>

                        <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>

                            Pending

                        </option>

                        <option value="suspended" <?php echo e(request('status') == 'suspended' ? 'selected' : ''); ?>>

                            Suspended

                        </option>

                        <option value="expired" <?php echo e(request('status') == 'expired' ? 'selected' : ''); ?>>

                            Expired

                        </option>

                    </select>


                    <!-- ACTION BUTTONS -->

                    <div class="ml-auto flex flex-wrap items-center gap-3">

                        <button type="submit"
                            class="h-10 whitespace-nowrap rounded-lg bg-[#123f5e] px-5 text-sm text-white transition hover:bg-[#0f3650]">

                            Apply Filters

                        </button>

                        <button type="button" onclick="openArchivedModal()"
                            class="h-10 whitespace-nowrap rounded-lg bg-[#9EB4C5] px-5 text-sm text-white transition hover:bg-[#4D6E88]">

                            Archived

                        </button>

                        <button type="button" onclick="openReportModal()"
                            class="h-10 whitespace-nowrap rounded-lg bg-green-600 px-5 text-sm text-white transition hover:bg-green-700">

                            Create Report

                        </button>

                    </div>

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

        <!-- Report Modal -->

        <?php echo $__env->make('admin.members.partials.report-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Archived Modal -->

        <?php echo $__env->make('admin.members.partials.archived-members-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    </div>

    <script>
        function openReportModal() {

            document.getElementById('reportModal').classList.remove('hidden');

        }

        function closeReportModal() {

            document.getElementById('reportModal').classList.add('hidden');

        }

        document.addEventListener('DOMContentLoaded', () => {

            const reportType = document.getElementById('reportType');
            const registrationFilter = document.getElementById('registrationFilter');

            if (!reportType) return;

            function toggleFilter() {

                if (reportType.value === 'registration') {

                    registrationFilter.classList.remove('hidden');

                } else {

                    registrationFilter.classList.add('hidden');

                }

            }

            toggleFilter();

            reportType.addEventListener('change', toggleFilter);

        });
    </script>

    <script>
        function openArchivedModal() {

            fetch("<?php echo e(route('admin.members.archived')); ?>")
                .then(response => response.text())
                .then(html => {

                    document.getElementById('archivedMembersContent').innerHTML = html;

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
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/members/index.blade.php ENDPATH**/ ?>