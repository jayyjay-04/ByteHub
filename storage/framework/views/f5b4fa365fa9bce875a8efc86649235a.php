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

    function openEditMeetingModal(id, title, link, description) {
        document.getElementById('editMeetingTitle').value = title;

        document.getElementById('editMeetingLink').value = link;

        document.getElementById('editMeetingDescription').value = description ?? '';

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