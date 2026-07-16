<script>
    /*
|--------------------------------------------------------------------------
| Elements
|--------------------------------------------------------------------------
*/

    const announcementButton = document.getElementById("announcementButton");
    const announcementDropdown = document.getElementById("announcementDropdown");
    const announcementList = document.getElementById("announcementList");

    const notificationDropdown = document.getElementById("notificationDropdown");

    /*
    |--------------------------------------------------------------------------
    | View Announcement Modal
    |--------------------------------------------------------------------------
    */

    const announcementModal = document.getElementById("announcementModal");

    const announcementTitle = document.getElementById("announcementModalTitle");
    const announcementBody = document.getElementById("announcementModalBody");
    const announcementAuthor = document.getElementById("announcementModalAuthor");
    const announcementDate = document.getElementById("announcementModalDate");
    const announcementViews = document.getElementById("announcementModalViews");

    const announcementImage = document.getElementById("announcementModalImage");
    const announcementPlaceholder = document.getElementById("announcementPlaceholder");

    const announcementAttachment = document.getElementById("announcementAttachment");
    const attachmentContainer = document.getElementById("attachmentContainer");

    /*
    |--------------------------------------------------------------------------
    | Create Announcement Modal
    |--------------------------------------------------------------------------
    */

    const createAnnouncementModal = document.getElementById("createAnnouncementModal");
    const createAnnouncementForm = document.getElementById("createAnnouncementForm");

    const openCreateAnnouncement = document.getElementById("openCreateAnnouncement");
    const closeCreateAnnouncement = document.getElementById("closeCreateAnnouncement");
    const cancelCreateAnnouncement = document.getElementById("cancelCreateAnnouncement");

    /*
    |--------------------------------------------------------------------------
    | Edit Announcement Modal
    |--------------------------------------------------------------------------
    */

    const editAnnouncementModal = document.getElementById("editAnnouncementModal");
    const editAnnouncementForm = document.getElementById("editAnnouncementForm");

    const editTitle = document.getElementById("editTitle");
    const editCategory = document.getElementById("editCategory");
    const editBody = document.getElementById("editBody");

    /*
    |--------------------------------------------------------------------------
    | Dropdown
    |--------------------------------------------------------------------------
    */

    announcementButton?.addEventListener("click", function(e) {

        e.stopPropagation();

        notificationDropdown?.classList.add("hidden");

        announcementDropdown.classList.toggle("hidden");

    });

    announcementDropdown?.addEventListener("click", function(e) {

        e.stopPropagation();

    });

    document.addEventListener("click", function() {

        announcementDropdown?.classList.add("hidden");

    });

    /*
    |--------------------------------------------------------------------------
    | Create Modal
    |--------------------------------------------------------------------------
    */

    openCreateAnnouncement?.addEventListener("click", function(e) {

        e.preventDefault();

        e.stopPropagation();

        announcementDropdown.classList.add("hidden");

        createAnnouncementModal.classList.remove("hidden");

    });

    function closeCreateModal() {

        createAnnouncementModal.classList.add("hidden");

        createAnnouncementForm?.reset();

    }

    closeCreateAnnouncement?.addEventListener("click", closeCreateModal);

    cancelCreateAnnouncement?.addEventListener("click", closeCreateModal);

    createAnnouncementModal?.addEventListener("click", function(e) {

        if (e.target === createAnnouncementModal) {

            closeCreateModal();

        }

    });

    /*
    |--------------------------------------------------------------------------
    | Read Announcement
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll(".readAnnouncementBtn").forEach(function(button) {

        button.addEventListener("click", function() {

            announcementTitle.textContent = this.dataset.title;
            announcementBody.textContent = this.dataset.body;
            announcementAuthor.textContent = this.dataset.author;
            announcementDate.textContent = this.dataset.date;
            announcementViews.textContent = this.dataset.views + " Views";

            if (this.dataset.image) {

                announcementImage.src = this.dataset.image;

                announcementImage.classList.remove("hidden");

                announcementPlaceholder.classList.add("hidden");

            } else {

                announcementImage.classList.add("hidden");

                announcementPlaceholder.classList.remove("hidden");

            }

            if (this.dataset.attachment) {

                announcementAttachment.href = this.dataset.attachment;

                attachmentContainer.classList.remove("hidden");

            } else {

                attachmentContainer.classList.add("hidden");

            }

            announcementDropdown.classList.add("hidden");

            announcementModal.classList.remove("hidden");

        });

    });

    document.getElementById("closeAnnouncementModal")?.addEventListener("click", function() {

        announcementModal.classList.add("hidden");

    });

    announcementModal?.addEventListener("click", function(e) {

        if (e.target === announcementModal) {

            announcementModal.classList.add("hidden");

        }

    });

    /*
    |--------------------------------------------------------------------------
    | Edit Announcement
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll(".editAnnouncementBtn").forEach(function(button) {

        button.addEventListener("click", function() {

            editAnnouncementForm.action = "/announcements/" + this.dataset.id;

            editTitle.value = this.dataset.title;
            editCategory.value = this.dataset.category;
            editBody.value = this.dataset.body;

            announcementDropdown.classList.add("hidden");

            editAnnouncementModal.classList.remove("hidden");

        });

    });

    document.getElementById("closeEditAnnouncement")?.addEventListener("click", function() {

        editAnnouncementModal.classList.add("hidden");

    });

    document.getElementById("cancelEditAnnouncement")?.addEventListener("click", function() {

        editAnnouncementModal.classList.add("hidden");

    });

    editAnnouncementModal?.addEventListener("click", function(e) {

        if (e.target === editAnnouncementModal) {

            editAnnouncementModal.classList.add("hidden");

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/partials/scripts/announcement.blade.php ENDPATH**/ ?>