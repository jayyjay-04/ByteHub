<script>
    /*
    |--------------------------------------------------------------------------
    | Notification Dropdown
    |--------------------------------------------------------------------------
    */

    const notificationButton = document.getElementById("notificationButton");
    const notificationDropdown = document.getElementById("notificationDropdown");

    notificationButton?.addEventListener("click", function(e) {

        e.stopPropagation();

        const isHidden = notificationDropdown.classList.contains("hidden");

        closeAllHeaderDropdowns();

        if (isHidden) {

            notificationDropdown.classList.remove("hidden");

        }

    });

    notificationDropdown?.addEventListener("click", function(e) {

        e.stopPropagation();

    });

    document.addEventListener("click", function() {

        closeAllHeaderDropdowns();

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/partials/scripts/notification.blade.php ENDPATH**/ ?>