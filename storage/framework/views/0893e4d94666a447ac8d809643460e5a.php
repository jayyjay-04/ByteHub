<script>
    /*
    |--------------------------------------------------------------------------
    | Profile Menu
    |--------------------------------------------------------------------------
    */

    const profileButton =
        document.getElementById("profileButton");

    const profileMenu =
        document.getElementById("profileMenu");

    function toggleProfileMenu(event) {

        event.stopPropagation();

        profileMenu?.classList.toggle("hidden");

    }

    profileMenu?.addEventListener("click", function(e) {

        e.stopPropagation();

    });

    document.addEventListener("click", function(e) {

        if (
            profileButton &&
            profileMenu &&
            !profileButton.contains(e.target) &&
            !profileMenu.contains(e.target)
        ) {

            profileMenu.classList.add("hidden");

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/partials/scripts/profile.blade.php ENDPATH**/ ?>