<script>
    /*
    |--------------------------------------------------------------------------
    | SAVE CONFIRMATION MODAL
    |--------------------------------------------------------------------------
    */

    let formToSubmit = null;

    function openSaveModal(formId) {

        formToSubmit =
            document.getElementById(formId);

        const saveModal =
            document.getElementById('saveModal');

        if (!formToSubmit || !saveModal) {
            console.error('Save form or save modal not found.');
            return;
        }

        saveModal.classList.remove('hidden');
    }


    function closeSaveModal() {

        const saveModal =
            document.getElementById('saveModal');

        if (saveModal) {
            saveModal.classList.add('hidden');
        }

        formToSubmit = null;
    }


    /*
    |--------------------------------------------------------------------------
    | CONFIRM SAVE
    |--------------------------------------------------------------------------
    */

    const confirmSaveBtn =
        document.getElementById('confirmSaveBtn');

    if (confirmSaveBtn) {

        confirmSaveBtn.addEventListener('click', function() {

            if (!formToSubmit) {
                return;
            }

            formToSubmit.requestSubmit();

        });

    }


    /*
    |--------------------------------------------------------------------------
    | TABS
    |--------------------------------------------------------------------------
    */

    const tabs =
        document.querySelectorAll('.tab-btn');

    const contents =
        document.querySelectorAll('.tab-content');


    tabs.forEach(button => {

        button.addEventListener('click', function() {

            const tab =
                this.dataset.tab;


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


            const selectedContent =
                document.getElementById('tab-' + tab);

            if (selectedContent) {

                selectedContent.classList.remove('hidden');

            }

        });

    });


    /*
    |--------------------------------------------------------------------------
    | PASSWORD TOGGLE
    |--------------------------------------------------------------------------
    */

    function togglePass(inputId, button) {

        const input =
            document.getElementById(inputId);

        const icon =
            button.querySelector('img');


        if (!input || !icon) {
            return;
        }


        if (input.type === 'password') {

            input.type = 'text';

            icon.src =
                "{{ asset('Images/Auth/hide_password.png') }}";

            icon.alt =
                'Hide Password';

        } else {

            input.type = 'password';

            icon.src =
                "{{ asset('Images/Auth/show_password.png') }}";

            icon.alt =
                'Show Password';

        }

    }


    /*
    |--------------------------------------------------------------------------
    | CANCEL BUTTONS
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('.cancelBtn')
        .forEach(button => {

            button.addEventListener('click', function() {

                window.location.reload();

            });

        });
</script>
