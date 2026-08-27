<script>
    const profileButton = document.getElementById("profileButton");
    const profileMenu = document.getElementById("profileMenu");

    profileButton?.addEventListener("click", function(e) {
        e.stopPropagation();
        const isHidden = profileMenu.classList.contains('hidden');
        closeAllHeaderDropdowns(); // close announcement, calendar, notif
        if (isHidden) {
            profileMenu.classList.remove("hidden");
        }
    });

    profileMenu?.addEventListener("click", function(e) {
        e.stopPropagation();
    });

    document.addEventListener("click", function() {
        profileMenu?.classList.add("hidden");
    });

    // keep your old function for compatibility if header uses onclick
    function toggleProfileMenu(event) {
        event.stopPropagation();
        const isHidden = profileMenu.classList.contains('hidden');
        closeAllHeaderDropdowns();
        if (isHidden) profileMenu.classList.remove("hidden");
        else profileMenu.classList.add("hidden");
    }
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/partials/scripts/profile.blade.php ENDPATH**/ ?>