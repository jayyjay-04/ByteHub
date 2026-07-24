<script>
    let formToSubmit = null;

    function openSaveModal(formId) {
        formToSubmit = document.getElementById(formId);

        document
            .getElementById('saveModal')
            .classList
            .remove('hidden');
    }

    function closeSaveModal() {
        document
            .getElementById('saveModal')
            .classList
            .add('hidden');

        formToSubmit = null;
    }

    document
        .getElementById('confirmSaveBtn')
        .addEventListener('click', function() {

            if (formToSubmit) {
                formToSubmit.submit();
            }

        });

    const tabs = document.querySelectorAll('.tab-btn');

    const contents = document.querySelectorAll('.tab-content');

    tabs.forEach(button => {

        button.addEventListener('click', function() {

            const tab = this.dataset.tab;

            tabs.forEach(item => {

                item.classList.remove(
                    'bg-[#eef1f5]',
                    'text-[#123f5e]',
                    'font-semibold'
                );

                item.classList.add(
                    'text-gray-700'
                );

            });

            this.classList.add(
                'bg-[#eef1f5]',
                'text-[#123f5e]',
                'font-semibold'
            );

            this.classList.remove(
                'text-gray-700'
            );

            contents.forEach(content => {

                content.classList.add('hidden');

            });

            document
                .getElementById('tab-' + tab)
                .classList
                .remove('hidden');

        });

    });

    function togglePass(id) {
        const input = document.getElementById(id);

        input.type = input.type === 'password' ?
            'text' :
            'password';
    }

    document
        .querySelectorAll('.cancelBtn')
        .forEach(button => {

            button.addEventListener('click', function() {

                window.location.reload();

            });

        });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/profile-settings/partials/scripts.blade.php ENDPATH**/ ?>