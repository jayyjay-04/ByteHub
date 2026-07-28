<div id="mobileSidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/50">

</div>

<aside id="mobileSidebar"
    class="fixed left-0 top-0 z-50 h-screen w-72 -translate-x-full overflow-y-auto bg-white shadow-xl transition-transform duration-300">

    <div class="flex items-center justify-between border-b px-5 py-4">

        <img src="<?php echo e(asset('Images/Logos/ByteHub Logo_Colored.png')); ?>" alt="ByteHub" class="h-8">

        <button id="closeMobileSidebar" type="button" class="text-3xl leading-none text-gray-500 hover:text-red-500">

            ×

        </button>

    </div>

    <div id="mobileSidebarContent">

    </div>

</aside>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        const menuButton = document.getElementById('mobileMenuButton');

        const sidebar = document.getElementById('mobileSidebar');

        const overlay = document.getElementById('mobileSidebarOverlay');

        const closeButton = document.getElementById('closeMobileSidebar');

        function openSidebar() {

            sidebar.classList.remove('-translate-x-full');

            overlay.classList.remove('hidden');

        }

        function closeSidebar() {

            sidebar.classList.add('-translate-x-full');

            overlay.classList.add('hidden');

        }

        menuButton?.addEventListener('click', openSidebar);

        closeButton?.addEventListener('click', closeSidebar);

        overlay?.addEventListener('click', closeSidebar);

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/mobile-sidebar.blade.php ENDPATH**/ ?>