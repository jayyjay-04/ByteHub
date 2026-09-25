<script>
    (function() {

        /*
        |--------------------------------------------------------------------------
        | Management Tabs
        |--------------------------------------------------------------------------
        */

        window.switchManagementTab = function(tab) {

            const meetingsTab =
                document.getElementById('meetingsManagementTab');

            const announcementsTab =
                document.getElementById('announcementsManagementTab');

            const meetingsButton =
                document.getElementById('meetingsTabButton');

            const announcementsButton =
                document.getElementById('announcementsTabButton');

            if (
                !meetingsTab ||
                !announcementsTab ||
                !meetingsButton ||
                !announcementsButton
            ) {
                console.error('Management tab elements were not found.');
                return;
            }

            if (tab === 'meetings') {

                meetingsTab.classList.remove('hidden');
                announcementsTab.classList.add('hidden');

                meetingsButton.classList.add(
                    'bg-[#123f5e]',
                    'text-white'
                );

                meetingsButton.classList.remove(
                    'text-gray-500'
                );

                announcementsButton.classList.remove(
                    'bg-[#123f5e]',
                    'text-white'
                );

                announcementsButton.classList.add(
                    'text-gray-500'
                );

            } else if (tab === 'announcements') {

                meetingsTab.classList.add('hidden');
                announcementsTab.classList.remove('hidden');

                announcementsButton.classList.add(
                    'bg-[#123f5e]',
                    'text-white'
                );

                announcementsButton.classList.remove(
                    'text-gray-500'
                );

                meetingsButton.classList.remove(
                    'bg-[#123f5e]',
                    'text-white'
                );

                meetingsButton.classList.add(
                    'text-gray-500'
                );

            }
        };


        /*
        |--------------------------------------------------------------------------
        | Create Meeting Modal
        |--------------------------------------------------------------------------
        */

        const createMeetingModal =
            document.getElementById('createMeetingModal');


        window.openCreateMeetingModal = function() {

            const modal =
                document.getElementById('createMeetingModal');

            console.log(
                'Create Meeting button clicked.'
            );

            console.log(
                'Modal:',
                modal
            );

            if (!modal) {

                console.error(
                    'ERROR: #createMeetingModal does not exist on this page.'
                );

                return;
            }

            modal.classList.remove('hidden');

            modal.classList.add('flex');

        };


        window.closeCreateMeetingModal = function() {

            if (!createMeetingModal) {
                return;
            }

            createMeetingModal.classList.add('hidden');

            createMeetingModal.classList.remove('flex');
        };


        createMeetingModal?.addEventListener(
            'click',
            function(e) {

                if (e.target === createMeetingModal) {

                    window.closeCreateMeetingModal();

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Edit Meeting Modal
        |--------------------------------------------------------------------------
        */

        const editMeetingModal =
            document.getElementById('editMeetingModal');

        const editMeetingForm =
            document.getElementById('editMeetingForm');


        window.openEditMeetingModal = function(
            id,
            title,
            link,
            description,
            postFor,
            meetingDate,
            meetingTime,
            endTime
        ) {

            const titleInput =
                document.getElementById('editMeetingTitle');

            const linkInput =
                document.getElementById('editMeetingLink');

            const descriptionInput =
                document.getElementById('editMeetingDescription');

            const postForInput =
                document.getElementById('editPostFor');

            const dateInput =
                document.getElementById('editMeetingDate');

            const timeInput =
                document.getElementById('editMeetingTime');

            const endTimeInput =
                document.getElementById('editEndTime');


            if (titleInput) {

                titleInput.value =
                    title ?? '';

            }

            if (linkInput) {

                linkInput.value =
                    link ?? '';

            }

            if (descriptionInput) {

                descriptionInput.value =
                    description ?? '';

            }

            if (postForInput) {

                postForInput.value =
                    postFor ?? 'officer';

            }

            if (dateInput) {

                dateInput.value =
                    meetingDate ?? '';

            }

            if (timeInput) {

                timeInput.value =
                    meetingTime ?
                    meetingTime.substring(0, 5) :
                    '';

            }

            if (endTimeInput) {

                endTimeInput.value =
                    endTime ?
                    endTime.substring(0, 5) :
                    '';

            }

            if (editMeetingForm) {

                editMeetingForm.action =
                    `/admin/meetings/${id}`;

            }

            if (editMeetingModal) {

                editMeetingModal.classList.remove(
                    'hidden'
                );

                editMeetingModal.classList.add(
                    'flex'
                );

            }

        };


        window.closeEditMeetingModal = function() {

            if (!editMeetingModal) {
                return;
            }

            editMeetingModal.classList.add(
                'hidden'
            );

            editMeetingModal.classList.remove(
                'flex'
            );

        };


        editMeetingModal?.addEventListener(
            'click',
            function(e) {

                if (e.target === editMeetingModal) {

                    window.closeEditMeetingModal();

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Create Announcement Modal
        |--------------------------------------------------------------------------
        */

        const managementCreateAnnouncementModal =
            document.getElementById(
                'createAnnouncementModal'
            );

        const managementCreateAnnouncementForm =
            document.getElementById(
                'createAnnouncementForm'
            );


        window.openCreateAnnouncementModal = function() {

            const modal =
                document.getElementById('createAnnouncementModal');

            console.log(
                'Create Announcement button clicked.'
            );

            console.log(
                'Modal:',
                modal
            );

            if (!modal) {

                console.error(
                    'ERROR: #createAnnouncementModal does not exist on this page.'
                );

                return;
            }

            modal.classList.remove('hidden');

            modal.classList.add('flex');

        };


        window.closeCreateAnnouncementModal = function() {

            if (!managementCreateAnnouncementModal) {
                return;
            }

            managementCreateAnnouncementModal.classList.add(
                'hidden'
            );

            managementCreateAnnouncementModal.classList.remove(
                'flex'
            );

            managementCreateAnnouncementForm?.reset();

        };


        document
            .getElementById('closeCreateAnnouncement')
            ?.addEventListener(
                'click',
                function() {

                    window.closeCreateAnnouncementModal();

                }
            );


        document
            .getElementById('cancelCreateAnnouncement')
            ?.addEventListener(
                'click',
                function() {

                    window.closeCreateAnnouncementModal();

                }
            );


        managementCreateAnnouncementModal?.addEventListener(
            'click',
            function(e) {

                if (
                    e.target ===
                    managementCreateAnnouncementModal
                ) {

                    window.closeCreateAnnouncementModal();

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Edit Announcement Modal
        |--------------------------------------------------------------------------
        */

        const managementEditAnnouncementModal =
            document.getElementById(
                'editAnnouncementModal'
            );

        const managementEditAnnouncementForm =
            document.getElementById(
                'editAnnouncementForm'
            );

        const managementEditTitle =
            document.getElementById(
                'editTitle'
            );

        const managementEditCategory =
            document.getElementById(
                'editCategory'
            );

        const managementEditBody =
            document.getElementById(
                'editBody'
            );

        const managementEditPinned =
            document.getElementById(
                'editPinned'
            );


        document
            .querySelectorAll('.editAnnouncementBtn')
            .forEach(function(button) {

                button.addEventListener(
                    'click',
                    function() {

                        if (managementEditAnnouncementForm) {

                            managementEditAnnouncementForm.action =
                                `/announcements/${this.dataset.id}`;

                        }

                        if (managementEditTitle) {

                            managementEditTitle.value =
                                this.dataset.title ?? '';

                        }

                        if (managementEditCategory) {

                            managementEditCategory.value =
                                this.dataset.category ?? '';

                        }

                        if (managementEditBody) {

                            managementEditBody.value =
                                this.dataset.body ?? '';

                        }

                        if (managementEditPinned) {

                            managementEditPinned.checked =
                                this.dataset.pinned === '1';

                        }

                        if (managementEditAnnouncementModal) {

                            managementEditAnnouncementModal.classList.remove(
                                'hidden'
                            );

                            managementEditAnnouncementModal.classList.add(
                                'flex'
                            );

                        }

                    }
                );

            });


        document
            .getElementById('closeEditAnnouncement')
            ?.addEventListener(
                'click',
                function() {

                    if (managementEditAnnouncementModal) {

                        managementEditAnnouncementModal.classList.add(
                            'hidden'
                        );

                        managementEditAnnouncementModal.classList.remove(
                            'flex'
                        );

                    }

                }
            );


        document
            .getElementById('cancelEditAnnouncement')
            ?.addEventListener(
                'click',
                function() {

                    if (managementEditAnnouncementModal) {

                        managementEditAnnouncementModal.classList.add(
                            'hidden'
                        );

                        managementEditAnnouncementModal.classList.remove(
                            'flex'
                        );

                    }

                }
            );


        managementEditAnnouncementModal?.addEventListener(
            'click',
            function(e) {

                if (
                    e.target ===
                    managementEditAnnouncementModal
                ) {

                    managementEditAnnouncementModal.classList.add(
                        'hidden'
                    );

                    managementEditAnnouncementModal.classList.remove(
                        'flex'
                    );

                }

            }
        );

    })();
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/meetings/partials/scripts.blade.php ENDPATH**/ ?>