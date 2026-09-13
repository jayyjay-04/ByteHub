<script>
    /*
    |--------------------------------------------------------------------------
    | Elements
    |--------------------------------------------------------------------------
    */

    const announcementButton = document.getElementById("announcementButton");
    const announcementDropdown = document.getElementById("announcementDropdown");
    const announcementList = document.getElementById("announcementList");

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
    const announcementPinned = document.getElementById("announcementPinned");
    const announcementCategory = document.getElementById("announcementCategory");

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

        const isHidden =
            announcementDropdown.classList.contains("hidden");

        closeAllHeaderDropdowns();

        if (isHidden) {

            announcementDropdown.classList.remove("hidden");

        }

    });

    announcementDropdown?.addEventListener("click", function(e) {

        e.stopPropagation();

    });

    document.addEventListener("click", function() {

        closeAllHeaderDropdowns();

    });

    /*
    |--------------------------------------------------------------------------
    | Create Modal
    |--------------------------------------------------------------------------
    */

    openCreateAnnouncement?.addEventListener("click", function(e) {

        e.preventDefault();

        e.stopPropagation();

        announcementDropdown?.classList.add("hidden");

        createAnnouncementModal?.classList.remove("hidden");

    });

    function closeCreateModal() {

        createAnnouncementModal?.classList.add("hidden");

        createAnnouncementForm?.reset();

    }

    closeCreateAnnouncement?.addEventListener(
        "click",
        closeCreateModal
    );

    cancelCreateAnnouncement?.addEventListener(
        "click",
        closeCreateModal
    );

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

    document
        .querySelectorAll(".readAnnouncementBtn")
        .forEach(function(button) {

            button.addEventListener("click", function(e) {

                e.preventDefault();

                e.stopPropagation();

                /*
                |--------------------------------------------------------------------------
                | Title
                |--------------------------------------------------------------------------
                */

                if (announcementTitle) {

                    announcementTitle.textContent =
                        this.dataset.title || "";

                }

                /*
                |--------------------------------------------------------------------------
                | Body
                |--------------------------------------------------------------------------
                */

                if (announcementBody) {

                    let body =
                        this.dataset.body || "";

                    body = body.replace(
                        /\n/g,
                        "<br>"
                    );

                    body = body.replace(
                        /(https?:\/\/[^\s<]+)/g,
                        '<a href="$1" target="_blank" class="text-blue-600 underline hover:text-blue-800">$1</a>'
                    );

                    announcementBody.innerHTML =
                        body;

                }

                /*
                |--------------------------------------------------------------------------
                | Author
                |--------------------------------------------------------------------------
                */

                if (announcementAuthor) {

                    announcementAuthor.textContent =
                        this.dataset.author || "";

                }

                /*
                |--------------------------------------------------------------------------
                | Date
                |--------------------------------------------------------------------------
                */

                if (announcementDate) {

                    announcementDate.textContent =
                        this.dataset.date || "";

                }

                /*
                |--------------------------------------------------------------------------
                | Views
                |--------------------------------------------------------------------------
                */

                if (announcementViews) {

                    announcementViews.textContent =
                        (this.dataset.views || "0") +
                        " Views";

                }

                /*
                |--------------------------------------------------------------------------
                | Pinned
                |--------------------------------------------------------------------------
                */

                if (announcementPinned) {

                    if (this.dataset.pinned === "1") {

                        announcementPinned.classList.remove(
                            "hidden"
                        );

                    } else {

                        announcementPinned.classList.add(
                            "hidden"
                        );

                    }

                }

                /*
                |--------------------------------------------------------------------------
                | Category
                |--------------------------------------------------------------------------
                */

                if (announcementCategory) {

                    const category =
                        this.dataset.category || "";

                    announcementCategory.textContent =
                        category ?
                        category.charAt(0).toUpperCase() +
                        category.slice(1) :
                        "";

                    announcementCategory.className =
                        "rounded-full px-3 py-1 text-xs font-semibold ";

                    switch (category) {

                        case "important":

                            announcementCategory.className +=
                                "bg-red-100 text-red-700";

                            break;

                        case "event":

                            announcementCategory.className +=
                                "bg-green-100 text-green-700";

                            break;

                        case "meeting":

                            announcementCategory.className +=
                                "bg-blue-100 text-blue-700";

                            break;

                        case "fees":

                            announcementCategory.className +=
                                "bg-yellow-100 text-yellow-700";

                            break;

                        default:

                            announcementCategory.className +=
                                "bg-gray-100 text-gray-700";

                            break;

                    }

                }

                /*
                |--------------------------------------------------------------------------
                | Cover Image
                |--------------------------------------------------------------------------
                */

                const imageUrl =
                    this.dataset.image || "";

                if (
                    announcementImage &&
                    announcementPlaceholder
                ) {

                    announcementImage.onerror =
                        function() {

                            console.error(
                                "Announcement image failed to load:",
                                imageUrl
                            );

                            announcementImage.classList.add(
                                "hidden"
                            );

                            announcementPlaceholder.classList.remove(
                                "hidden"
                            );

                        };

                    announcementImage.onload =
                        function() {

                            announcementImage.classList.remove(
                                "hidden"
                            );

                            announcementPlaceholder.classList.add(
                                "hidden"
                            );

                        };

                    if (imageUrl) {

                        announcementImage.src =
                            imageUrl;

                    } else {

                        announcementImage.removeAttribute(
                            "src"
                        );

                        announcementImage.classList.add(
                            "hidden"
                        );

                        announcementPlaceholder.classList.remove(
                            "hidden"
                        );

                    }

                }

                /*
                |--------------------------------------------------------------------------
                | Attachment
                |--------------------------------------------------------------------------
                */

                const attachmentUrl =
                    this.dataset.attachment || "";

                if (
                    announcementAttachment &&
                    attachmentContainer
                ) {

                    if (attachmentUrl) {

                        announcementAttachment.href =
                            attachmentUrl;

                        attachmentContainer.classList.remove(
                            "hidden"
                        );

                    } else {

                        announcementAttachment.removeAttribute(
                            "href"
                        );

                        attachmentContainer.classList.add(
                            "hidden"
                        );

                    }

                }

                /*
                |--------------------------------------------------------------------------
                | Close Announcement Dropdown
                |--------------------------------------------------------------------------
                */

                announcementDropdown?.classList.add(
                    "hidden"
                );

                /*
                |--------------------------------------------------------------------------
                | Open Announcement Modal
                |--------------------------------------------------------------------------
                */

                if (announcementModal) {

                    announcementModal.classList.remove(
                        "hidden"
                    );

                    announcementModal.classList.add(
                        "flex"
                    );

                }

            });

        });

    /*
    |--------------------------------------------------------------------------
    | Close Announcement Modal
    |--------------------------------------------------------------------------
    */

    document
        .getElementById("closeAnnouncementModal")
        ?.addEventListener(
            "click",
            function() {

                announcementModal?.classList.add(
                    "hidden"
                );

                announcementModal?.classList.remove(
                    "flex"
                );

            }
        );

    /*
    |--------------------------------------------------------------------------
    | Close Announcement Modal When Clicking Outside
    |--------------------------------------------------------------------------
    */

    announcementModal?.addEventListener(
        "click",
        function(e) {

            if (e.target === announcementModal) {

                announcementModal.classList.add(
                    "hidden"
                );

                announcementModal.classList.remove(
                    "flex"
                );

            }

        }
    );

    /*
    |--------------------------------------------------------------------------
    | Edit Announcement
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(".editAnnouncementBtn")
        .forEach(function(button) {

            button.addEventListener(
                "click",
                function() {

                    if (editAnnouncementForm) {

                        editAnnouncementForm.action =
                            "/announcements/" +
                            this.dataset.id;

                    }

                    if (editTitle) {

                        editTitle.value =
                            this.dataset.title || "";

                    }

                    if (editCategory) {

                        editCategory.value =
                            this.dataset.category || "";

                    }

                    if (editBody) {

                        editBody.value =
                            this.dataset.body || "";

                    }

                    const editPinned =
                        document.getElementById(
                            "editPinned"
                        );

                    if (editPinned) {

                        editPinned.checked =
                            this.dataset.pinned === "1";

                    }

                    announcementDropdown?.classList.add(
                        "hidden"
                    );

                    editAnnouncementModal?.classList.remove(
                        "hidden"
                    );

                    editAnnouncementModal?.classList.add(
                        "flex"
                    );

                }
            );

        });

    /*
    |--------------------------------------------------------------------------
    | Close Edit Announcement Modal
    |--------------------------------------------------------------------------
    */

    document
        .getElementById("closeEditAnnouncement")
        ?.addEventListener(
            "click",
            function() {

                editAnnouncementModal?.classList.add(
                    "hidden"
                );

                editAnnouncementModal?.classList.remove(
                    "flex"
                );

            }
        );

    document
        .getElementById("cancelEditAnnouncement")
        ?.addEventListener(
            "click",
            function() {

                editAnnouncementModal?.classList.add(
                    "hidden"
                );

                editAnnouncementModal?.classList.remove(
                    "flex"
                );

            }
        );

    /*
    |--------------------------------------------------------------------------
    | Close Edit Modal When Clicking Outside
    |--------------------------------------------------------------------------
    */

    editAnnouncementModal?.addEventListener(
        "click",
        function(e) {

            if (e.target === editAnnouncementModal) {

                editAnnouncementModal.classList.add(
                    "hidden"
                );

                editAnnouncementModal.classList.remove(
                    "flex"
                );

            }

        }
    );
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/layouts/partials/scripts/announcement.blade.php ENDPATH**/ ?>