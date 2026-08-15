<!-- SIDEBAR -->
<aside id="sidebar"
    class="fixed left-0 top-[70px] z-40
           flex flex-col
           h-[calc(100dvh-70px)]
           w-60
           -translate-x-[223px]
           overflow-hidden
           rounded-r-3xl
           border border-[#cfd9e5]
           bg-white
           shadow-xl
           transition-transform duration-300">

    <!-- PROFILE -->
    <div class="sidebar-content p-5">

        <div>

            <h3 class="font-semibold text-gray-800 leading-tight">

                <?php echo e(auth()->user()->memberProfile->first_name ?? ''); ?>

                <?php echo e(auth()->user()->memberProfile->last_name ?? ''); ?>


            </h3>

            <div class="mt-2">

                <span class="rounded bg-[#5f7489] px-3 py-1 text-[10px] text-white">

                    <?php echo e(ucfirst(auth()->user()->role)); ?>


                </span>

            </div>

            <div class="mt-4 space-y-1 text-xs text-gray-500">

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
    <nav class="sidebar-content px-4 pb-5">

        <!-- ========================= -->
        <!-- MEMBER SIDE -->
        <!-- ========================= -->

        <!-- FORUMS -->
        <a href="<?php echo e(route('forums.index')); ?>"
            class="flex items-center gap-3 rounded-lg px-3 py-3 text-[13px] font-medium transition
        <?php echo e(request()->routeIs('forums.*') ? 'bg-[#123f5e] text-white shadow-sm' : 'text-[#5f7489] hover:bg-gray-100'); ?>">

            <img src="<?php echo e(request()->routeIs('forums.*')
                ? asset('Images/sidebar-imgs/forums_selected.png')
                : asset('Images/sidebar-imgs/forums_unselected.png')); ?>"
                alt="Forums" class="h-4 w-4 shrink-0 object-contain">

            <span>
                Forums
            </span>

        </a>


        <!-- EVENTS -->
        <a href="<?php echo e(route('member.events.index')); ?>"
            class="flex items-center gap-3 rounded-lg px-3 py-3 text-[13px] font-medium transition
        <?php echo e(request()->routeIs('member.events.*')
            ? 'bg-[#123f5e] text-white shadow-sm'
            : 'text-[#5f7489] hover:bg-gray-100'); ?>">

            <img src="<?php echo e(request()->routeIs('member.events.*')
                ? asset('Images/sidebar-imgs/events_selected.png')
                : asset('Images/sidebar-imgs/events_unselected.png')); ?>"
                alt="Events" class="h-4 w-4 shrink-0 object-contain">

            <span>
                Events
            </span>

        </a>


        <!-- FEES -->
        <a href="<?php echo e(route('member.fees.index')); ?>"
            class="flex items-center gap-3 rounded-lg px-3 py-3 text-[13px] font-medium transition
        <?php echo e(request()->routeIs('member.fees.*')
            ? 'bg-[#123f5e] text-white shadow-sm'
            : 'text-[#5f7489] hover:bg-gray-100'); ?>">

            <img src="<?php echo e(request()->routeIs('member.fees.*')
                ? asset('Images/sidebar-imgs/fees_selected.png')
                : asset('Images/sidebar-imgs/fees_unselected.png')); ?>"
                alt="Fees" class="h-4 w-4 shrink-0 object-contain">

            <span>
                Fees
            </span>

        </a>


        <?php if(auth()->user()->role !== 'member'): ?>
            <!-- ========================= -->
            <!-- MANAGEMENT -->
            <!-- ========================= -->

            <div class="my-5 border-t border-gray-200"></div>

            <p class="mb-3 px-3 text-[11px] uppercase tracking-[0.2em] text-gray-800">
                <b>Management</b>
            </p>


            <!-- MEMBERS -->
            <a href="<?php echo e(route('admin.members.index')); ?>"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-[13px] font-medium transition
            <?php echo e(request()->routeIs('admin.members.*')
                ? 'bg-[#123f5e] text-white shadow-sm'
                : 'text-[#5f7489] hover:bg-gray-100'); ?>">

                <img src="<?php echo e(request()->routeIs('admin.members.*')
                    ? asset('Images/sidebar-imgs/members_mngt_selected.png')
                    : asset('Images/sidebar-imgs/members_mngt_unselected.png')); ?>"
                    alt="Members" class="h-4 w-4 shrink-0 object-contain">

                <span>
                    Members
                </span>

            </a>


            <!-- EVENTS MANAGEMENT -->
            <a href="<?php echo e(route('admin.events.index')); ?>"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-[13px] font-medium transition
            <?php echo e(request()->routeIs('admin.events.*')
                ? 'bg-[#123f5e] text-white shadow-sm'
                : 'text-[#5f7489] hover:bg-gray-100'); ?>">

                <img src="<?php echo e(request()->routeIs('admin.events.*')
                    ? asset('Images/sidebar-imgs/events_mngt_selected.png')
                    : asset('Images/sidebar-imgs/events_mngt_unselected.png')); ?>"
                    alt="Events" class="h-4 w-4 shrink-0 object-contain">

                <span>
                    Events
                </span>

            </a>


            <!-- FEES MANAGEMENT -->
            <a href="<?php echo e(route('admin.fees.index')); ?>"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-[13px] font-medium transition
            <?php echo e(request()->routeIs('admin.fees.*')
                ? 'bg-[#123f5e] text-white shadow-sm'
                : 'text-[#5f7489] hover:bg-gray-100'); ?>">

                <img src="<?php echo e(request()->routeIs('admin.fees.*')
                    ? asset('Images/sidebar-imgs/fees_mngt_selected.png')
                    : asset('Images/sidebar-imgs/fees_mngt_unselected.png')); ?>"
                    alt="Fees" class="h-4 w-4 shrink-0 object-contain">

                <span>
                    Fees
                </span>

            </a>


            <!-- MEETINGS -->
            <a href="<?php echo e(route('admin.meetings.index')); ?>"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-[13px] font-medium transition
            <?php echo e(request()->routeIs('admin.meetings.*')
                ? 'bg-[#123f5e] text-white shadow-sm'
                : 'text-[#5f7489] hover:bg-gray-100'); ?>">

                <img src="<?php echo e(request()->routeIs('admin.meetings.*')
                    ? asset('Images/sidebar-imgs/meetings_mngt_selected.png')
                    : asset('Images/sidebar-imgs/meetings_mngt_unselected.png')); ?>"
                    alt="Meetings" class="h-4 w-4 shrink-0 object-contain">

                <span>
                    Meetings
                </span>

            </a>


            <!-- MODERATION -->
            <a href="<?php echo e(route('admin.forums.moderation')); ?>"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-[13px] font-medium transition
            <?php echo e(request()->routeIs('admin.forums.*')
                ? 'bg-[#123f5e] text-white shadow-sm'
                : 'text-[#5f7489] hover:bg-gray-100'); ?>">

                <img src="<?php echo e(request()->routeIs('admin.forums.*')
                    ? asset('Images/sidebar-imgs/moderation_mngt_selected.png')
                    : asset('Images/sidebar-imgs/moderation_mngt_unselected.png')); ?>"
                    alt="Moderation" class="h-4 w-4 shrink-0 object-contain">

                <span>
                    Moderation
                </span>

            </a>
        <?php endif; ?>


        <!-- ========================= -->
        <!-- FAQS - EVERYONE -->
        <!-- ========================= -->

        <div class="mt-3 border-t border-gray-200"></div>

        <a href="#"
            class="mt-3 flex items-center gap-3 rounded-lg px-3 py-3 text-[13px] font-medium transition
        <?php echo e(request()->routeIs('admin.faqs.*')
            ? 'bg-[#123f5e] text-white shadow-sm'
            : 'text-[#5f7489] hover:bg-gray-100'); ?>">

            <img src="<?php echo e(asset('Images/sidebar-imgs/menu.png')); ?>" alt="FAQs"
                class="h-4 w-4 shrink-0 object-contain">

            <span>
                FAQs
            </span>

        </a>

    </nav>

    <!-- FOOTER -->
    <div class="sidebar-content mt-auto shrink-0 px-5 pb-5 pt-8 text-xs text-gray-400">

        ByteHub System, 2026.

    </div>

</aside>

<!-- SIDEBAR OVERLAY -->
<div id="sidebarOverlay" class="fixed inset-0 z-30 hidden bg-black/30 backdrop-blur-[1px]">
</div>

<!-- TOGGLE BUTTON -->
<button id="sidebarToggle" type="button" aria-controls="sidebar" aria-expanded="false"
    class="fixed left-[1px] top-[132px] z-50
           flex h-8 w-8
           items-center justify-center
           rounded-full
           bg-[#123f5e]
           text-white
           shadow-lg
           transition-all duration-300
           hover:bg-[#0f3650]">

    <b class="text-sm">
        ☰
    </b>

</button>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        if (!sidebar || !sidebarToggle || !sidebarOverlay) {
            return;
        }

        const sidebarContents = sidebar.querySelectorAll('.sidebar-content');


        function openSidebar() {

            sidebar.classList.remove('-translate-x-[223px]');
            sidebar.classList.remove('opacity-25');

            sidebar.classList.add('translate-x-0');
            sidebar.classList.add('opacity-100');

            sidebarContents.forEach(function(element) {

                element.classList.remove('opacity-0');
                element.classList.remove('pointer-events-none');

            });

            sidebarToggle.classList.remove('left-[1px]');
            sidebarToggle.classList.add('left-[224px]');

            sidebarToggle.setAttribute('aria-expanded', 'true');

            /*
            |--------------------------------------------------------------------------
            | Show Overlay
            |--------------------------------------------------------------------------
            */

            sidebarOverlay.classList.remove('hidden');

            /*
            |--------------------------------------------------------------------------
            | Stop Main Page From Scrolling
            |--------------------------------------------------------------------------
            */

            document.body.classList.add('overflow-hidden');
        }


        function closeSidebar() {

            sidebar.classList.remove('translate-x-0');
            sidebar.classList.remove('opacity-100');

            sidebar.classList.add('-translate-x-[223px]');
            sidebar.classList.add('opacity-25');

            sidebarContents.forEach(function(element) {

                element.classList.add('opacity-0');
                element.classList.add('pointer-events-none');

            });

            sidebarToggle.classList.remove('left-[224px]');
            sidebarToggle.classList.add('left-[1px]');

            sidebarToggle.setAttribute('aria-expanded', 'false');

            /*
            |--------------------------------------------------------------------------
            | Hide Overlay
            |--------------------------------------------------------------------------
            */

            sidebarOverlay.classList.add('hidden');

            /*
            |--------------------------------------------------------------------------
            | Allow Main Page To Scroll Again
            |--------------------------------------------------------------------------
            */

            document.body.classList.remove('overflow-hidden');
        }


        /*
        |--------------------------------------------------------------------------
        | Toggle Button
        |--------------------------------------------------------------------------
        */

        sidebarToggle.addEventListener('click', function(event) {

            event.stopPropagation();

            if (sidebar.classList.contains('translate-x-0')) {

                closeSidebar();

            } else {

                openSidebar();

            }

        });


        /*
        |--------------------------------------------------------------------------
        | Clicking Outside Sidebar
        |--------------------------------------------------------------------------
        */

        sidebarOverlay.addEventListener('click', function() {

            closeSidebar();

        });


        /*
        |--------------------------------------------------------------------------
        | Escape Key
        |--------------------------------------------------------------------------
        */

        document.addEventListener('keydown', function(event) {

            if (
                event.key === 'Escape' &&
                sidebar.classList.contains('translate-x-0')
            ) {

                closeSidebar();

            }

        });


        /*
        |--------------------------------------------------------------------------
        | Start Closed
        |--------------------------------------------------------------------------
        */

        closeSidebar();

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>