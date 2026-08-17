<script>
    /*
    |--------------------------------------------------------------------------
    | Create Meeting Modal
    |--------------------------------------------------------------------------
    */

    const createMeetingModal = document.getElementById('createMeetingModal');

    function openCreateMeetingModal() {
        createMeetingModal.classList.remove('hidden');
        createMeetingModal.classList.add('flex');
    }

    function closeCreateMeetingModal() {
        createMeetingModal.classList.add('hidden');
        createMeetingModal.classList.remove('flex');
    }

    createMeetingModal?.addEventListener('click', function(e) {

        if (e.target === createMeetingModal) {

            closeCreateMeetingModal();

        }

    });

    /*
    |--------------------------------------------------------------------------
    | Edit Meeting Modal
    |--------------------------------------------------------------------------
    */

    const editMeetingModal = document.getElementById('editMeetingModal');

    const editMeetingForm = document.getElementById('editMeetingForm');

    function openEditMeetingModal(
        id,
        title,
        link,
        description,
        postFor,
        meetingDate,
        meetingTime,
        endTime
    ) {

        document.getElementById('editMeetingTitle').value = title ?? '';

        document.getElementById('editMeetingLink').value = link ?? '';

        document.getElementById('editMeetingDescription').value = description ?? '';

        document.getElementById('editPostFor').value = postFor ?? 'officer';

        document.getElementById('editMeetingDate').value = meetingDate ?? '';

        document.getElementById('editMeetingTime').value = meetingTime ?
            meetingTime.substring(0, 5) :
            '';

        document.getElementById('editEndTime').value = endTime ?
            endTime.substring(0, 5) :
            '';

        editMeetingForm.action = `/admin/meetings/${id}`;

        editMeetingModal.classList.remove('hidden');

        editMeetingModal.classList.add('flex');

    }

    function closeEditMeetingModal() {

        editMeetingModal.classList.add('hidden');

        editMeetingModal.classList.remove('flex');

    }

    editMeetingModal?.addEventListener('click', function(e) {

        if (e.target === editMeetingModal) {

            closeEditMeetingModal();

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/meetings/partials/scripts.blade.php ENDPATH**/ ?>