<script>
    /*
|--------------------------------------------------------------------------
| Notification Dropdown
|--------------------------------------------------------------------------
*/

    const notificationButton =
        document.getElementById("notificationButton");

    notificationButton?.addEventListener("click", function(e) {

        e.stopPropagation();

        announcementDropdown?.classList.add("hidden");

        notificationDropdown?.classList.toggle("hidden");

    });

    notificationDropdown?.addEventListener("click", function(e) {

        e.stopPropagation();

    });

    document.addEventListener("click", function() {

        notificationDropdown?.classList.add("hidden");

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/partials/scripts/notification.blade.php ENDPATH**/ ?>