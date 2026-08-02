<div class="relative">

    <!-- SIDEBAR -->
    <aside id="sidebar"
        class="w-60
   h-[calc(90dvh-1rem)]
    bg-white
        border
        border-[#cfd9e5]
        rounded-r-3xl
        shadow-sm
        m-2
        flex
        flex-col
        overflow-hidden
        transition-all
        duration-300">

        <!-- PROFILE -->
        <div class="p-5 sidebar-content">

            <div class="sidebar-text">

                <h3 class="font-semibold text-gray-800 leading-tight">

                    <?php echo e(auth()->user()->memberProfile->first_name ?? ''); ?>

                    <?php echo e(auth()->user()->memberProfile->last_name ?? ''); ?>


                </h3>

                <div class="mt-2">

                    <span class="px-3 py-1 text-[10px] bg-[#5f7489] text-white rounded">

                        <?php echo e(ucfirst(auth()->user()->role)); ?>


                    </span>

                </div>

                <div class="mt-4 text-xs text-gray-500 space-y-1">

                    <p>
                        Student Number:
                        <?php echo e(auth()->user()->memberProfile->student_number ?? 'N/A'); ?>

                    </p>

                    <p>
                        Membership ID:
                        <?php echo e(auth()->user()->memberProfile->membership_id ?? 'Not Assigned Yet'); ?>

                    </p>

                </div>

            </div>

        </div>

        <!-- MENU -->
        <nav class="flex-1 px-4 sidebar-content">

            <!-- FORUMS -->
            <a href="<?php echo e(route('forums.index')); ?>"
                class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium text-[#5f7489] hover:bg-gray-100">

                <img src="<?php echo e(request()->routeIs('forums.*')
                    ? asset('Images/sidebar-imgs/forums_selected.png')
                    : asset('Images/sidebar-imgs/forums_unselected.png')); ?>"
                    alt="Forums" class="sidebar-icon w-5 h-5 object-contain">

                <span class="sidebar-text">

                    Forums

                </span>

            </a>

            <!-- EVENTS -->
            <a href="<?php echo e(route('member.events.index')); ?>"
                class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium text-[#5f7489] hover:bg-gray-100">

                <img src="<?php echo e(request()->routeIs('member.events.*')
                    ? asset('Images/sidebar-imgs/events_selected.png')
                    : asset('Images/sidebar-imgs/events_unselected.png')); ?>"
                    alt="Events" class="sidebar-icon w-5 h-5 object-contain">

                <span class="sidebar-text">

                    Events

                </span>

            </a>

            <!-- FEES -->
            <a href="<?php echo e(route('member.fees.index')); ?>"
                class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium text-[#5f7489] hover:bg-gray-100">

                <img src="<?php echo e(request()->routeIs('member.fees.*')
                    ? asset('Images/sidebar-imgs/fees_selected.png')
                    : asset('Images/sidebar-imgs/fees_unselected.png')); ?>"
                    alt="Fees" class="sidebar-icon w-5 h-5 object-contain">

                <span class="sidebar-text">

                    Fees

                </span>

            </a>



            <?php if(auth()->user()->role !== 'member'): ?>
                <hr class="my-6 sidebar-text">

                <p class="sidebar-text text-xs uppercase tracking-[0.2em] mb-4">

                    <b>Management</b>

                </p>

                <!-- MEMBERS -->
                <a href="<?php echo e(route('admin.members.index')); ?>"
                    class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium text-[#5f7489] hover:bg-gray-100">

                    <img src="<?php echo e(request()->routeIs('admin.members.*')
                        ? asset('Images/sidebar-imgs/members_mngt_selected.png')
                        : asset('Images/sidebar-imgs/members_mngt_unselected.png')); ?>"
                        alt="Members" class="sidebar-icon w-5 h-5 object-contain">

                    <span class="sidebar-text">

                        Members

                    </span>

                </a>

                <!-- EVENTS MANAGEMENT -->
                <a href="<?php echo e(route('admin.events.index')); ?>"
                    class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium text-[#5f7489] hover:bg-gray-100">

                    <img src="<?php echo e(request()->routeIs('admin.events.*')
                        ? asset('Images/sidebar-imgs/events_mngt_selected.png')
                        : asset('Images/sidebar-imgs/events_mngt_unselected.png')); ?>"
                        alt="Events" class="sidebar-icon w-5 h-5 object-contain">

                    <span class="sidebar-text">

                        Events

                    </span>

                </a>

                <!-- FEES MANAGEMENT -->
                <a href="<?php echo e(route('admin.fees.index')); ?>"
                    class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium text-[#5f7489] hover:bg-gray-100">

                    <img src="<?php echo e(request()->routeIs('admin.fees.*')
                        ? asset('Images/sidebar-imgs/fees_mngt_selected.png')
                        : asset('Images/sidebar-imgs/fees_mngt_unselected.png')); ?>"
                        alt="Fees" class="sidebar-icon w-5 h-5 object-contain">

                    <span class="sidebar-text">

                        Fees

                    </span>

                </a>

                <!-- MEETINGS -->
                <a href="<?php echo e(route('admin.meetings.index')); ?>"
                    class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium text-[#5f7489] hover:bg-gray-100">

                    <img src="<?php echo e(request()->routeIs('admin.meetings.*')
                        ? asset('Images/sidebar-imgs/meetings_mngt_selected.png')
                        : asset('Images/sidebar-imgs/meetings_mngt_unselected.png')); ?>"
                        alt="Meetings" class="sidebar-icon w-5 h-5 object-contain">

                    <span class="sidebar-text">

                        Meetings

                    </span>

                </a>

                <!-- FORUM MODERATION -->

                <a href="<?php echo e(route('admin.forums.moderation')); ?>"
                    class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium text-[#5f7489] hover:bg-gray-100">

                    <img src="<?php echo e(request()->routeIs('admin.forums.*')
                        ? asset('Images/sidebar-imgs/forums_mngt_selected.png')
                        : asset('Images/sidebar-imgs/forums_mngt_unselected.png')); ?>"
                        alt="Forum Moderation" class="sidebar-icon w-5 h-5 object-contain">


                    <span class="sidebar-text">

                        Forum Moderation

                    </span>

                </a>
            <?php endif; ?>

        </nav>

        <!-- FOOTER -->
        <div class="sidebar-text sidebar-content p-5 text-xs text-gray-400 mt-auto">

            ByteHub System, 2026.

        </div>

    </aside>

    <!-- TOGGLE BUTTON -->
    <button id="sidebarToggle"
        class="absolute
        top-40
        -right-2
        w-8
        h-8
        rounded-full
        bg-[#123f5e]
        text-white
        shadow-lg
        flex
        items-center
        justify-center">

        <b>☰</b>

    </button>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('sidebarToggle');

        if (!sidebar || !toggle) return;

        const contents = document.querySelectorAll('.sidebar-content');

        let collapsed = false;

        toggle.addEventListener('click', () => {

            collapsed = !collapsed;

            if (collapsed) {

                sidebar.classList.remove('w-60');
                sidebar.classList.add('w-5');

                sidebar.classList.remove('bg-white', 'border', 'shadow-sm', 'm-2');
                sidebar.classList.add('overflow-visible');

                contents.forEach(item => item.classList.add('hidden'));

            } else {

                sidebar.classList.remove('w-0', 'overflow-visible');
                sidebar.classList.add('w-60');

                sidebar.classList.add('bg-white', 'border', 'shadow-sm', 'm-2');

                contents.forEach(item => item.classList.remove('hidden'));

            }

        });

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>