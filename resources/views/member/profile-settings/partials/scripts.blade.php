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

            console.error(
                'Save form or save modal not found.'
            );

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

        confirmSaveBtn.addEventListener(
            'click',
            function() {

                if (!formToSubmit) {
                    return;
                }

                formToSubmit.requestSubmit();

            }
        );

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

        button.addEventListener(
            'click',
            function() {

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

                    content.classList.add(
                        'hidden'
                    );

                });


                const selectedContent =
                    document.getElementById(
                        'tab-' + tab
                    );


                if (selectedContent) {

                    selectedContent.classList.remove(
                        'hidden'
                    );

                }

            }
        );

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
    | PASSWORD ELEMENTS
    |--------------------------------------------------------------------------
    */

    const newPassword =
        document.getElementById('new_password');

    const confirmPassword =
        document.getElementById('confirm_password');

    const passwordRequirement =
        document.getElementById('passwordRequirement');

    const passwordMatch =
        document.getElementById('passwordMatch');


    /*
    |--------------------------------------------------------------------------
    | PASSWORD REQUIREMENT CHECK
    |--------------------------------------------------------------------------
    */

    function checkPasswordRequirements() {

        if (!newPassword || !passwordRequirement) {
            return;
        }


        const value =
            newPassword.value;

        const missingRequirements = [];


        /*
        |--------------------------------------------------------------------------
        | LENGTH
        |--------------------------------------------------------------------------
        */

        if (value.length < 8) {

            missingRequirements.push(
                'at least 8 characters'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | UPPERCASE
        |--------------------------------------------------------------------------
        */

        if (!/[A-Z]/.test(value)) {

            missingRequirements.push(
                '1 uppercase letter'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | LOWERCASE
        |--------------------------------------------------------------------------
        */

        if (!/[a-z]/.test(value)) {

            missingRequirements.push(
                '1 lowercase letter'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | NUMBER
        |--------------------------------------------------------------------------
        */

        if (!/[0-9]/.test(value)) {

            missingRequirements.push(
                '1 number'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | SPECIAL CHARACTER
        |--------------------------------------------------------------------------
        */

        if (!/[@$!%*?&^#()_\-+=]/.test(value)) {

            missingRequirements.push(
                '1 special character'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | EMPTY PASSWORD
        |--------------------------------------------------------------------------
        */

        if (!value) {

            passwordRequirement.innerHTML =
                '';

            passwordRequirement.className =
                'text-xs mt-2';

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | VALID PASSWORD
        |--------------------------------------------------------------------------
        */

        if (missingRequirements.length === 0) {

            passwordRequirement.innerHTML =
                'Strong password';

            passwordRequirement.className =
                'text-xs mt-2 text-green-600';

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | INVALID PASSWORD
        |--------------------------------------------------------------------------
        */

        passwordRequirement.innerHTML =
            'Needs ' +
            missingRequirements.join(', ');

        passwordRequirement.className =
            'text-xs mt-2 text-red-600';

    }


    /*
    |--------------------------------------------------------------------------
    | PASSWORD MATCH CHECK
    |--------------------------------------------------------------------------
    */

    function checkPasswordMatch() {

        if (
            !newPassword ||
            !confirmPassword ||
            !passwordMatch
        ) {
            return;
        }


        const passwordValue =
            newPassword.value;

        const confirmValue =
            confirmPassword.value;


        /*
        |--------------------------------------------------------------------------
        | EMPTY CONFIRM PASSWORD
        |--------------------------------------------------------------------------
        */

        if (!confirmValue) {

            passwordMatch.innerHTML =
                '';

            passwordMatch.classList.remove(
                'text-green-600',
                'text-red-600'
            );

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | PASSWORDS MATCH
        |--------------------------------------------------------------------------
        */

        if (passwordValue === confirmValue) {

            passwordMatch.innerHTML =
                'Passwords match';

            passwordMatch.classList.remove(
                'text-red-600'
            );

            passwordMatch.classList.add(
                'text-green-600'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | PASSWORDS DO NOT MATCH
        |--------------------------------------------------------------------------
        */
        else {

            passwordMatch.innerHTML =
                'Passwords do not match';

            passwordMatch.classList.remove(
                'text-green-600'
            );

            passwordMatch.classList.add(
                'text-red-600'
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | NEW PASSWORD INPUT
    |--------------------------------------------------------------------------
    */

    if (newPassword) {

        newPassword.addEventListener(
            'input',
            function() {

                checkPasswordRequirements();

                checkPasswordMatch();

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | CONFIRM PASSWORD INPUT
    |--------------------------------------------------------------------------
    */

    if (confirmPassword) {

        confirmPassword.addEventListener(
            'input',
            function() {

                checkPasswordMatch();

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | PASSWORD SAVE MODAL
    |--------------------------------------------------------------------------
    */

    function openPasswordSaveModal() {

        const currentPassword =
            document.getElementById(
                'current_password'
            );


        /*
        |--------------------------------------------------------------------------
        | CURRENT PASSWORD
        |--------------------------------------------------------------------------
        */

        if (
            !currentPassword ||
            !currentPassword.value.trim()
        ) {

            alert(
                'Please enter your current password.'
            );

            if (currentPassword) {

                currentPassword.focus();

            }

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | CHECK NEW PASSWORD
        |--------------------------------------------------------------------------
        */

        const value =
            newPassword.value;


        const isValidPassword =
            value.length >= 8 &&
            /[A-Z]/.test(value) &&
            /[a-z]/.test(value) &&
            /[0-9]/.test(value) &&
            /[@$!%*?&^#()_\-+=]/.test(value);


        if (!isValidPassword) {

            checkPasswordRequirements();

            newPassword.focus();

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | CHECK PASSWORD MATCH
        |--------------------------------------------------------------------------
        */

        if (
            newPassword.value !==
            confirmPassword.value
        ) {

            checkPasswordMatch();

            confirmPassword.focus();

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | OPEN SAVE MODAL
        |--------------------------------------------------------------------------
        */

        openSaveModal('passwordForm');

    }


    /*
    |--------------------------------------------------------------------------
    | CANCEL BUTTONS
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('.cancelBtn')
        .forEach(button => {

            button.addEventListener(
                'click',
                function() {

                    window.location.reload();

                }
            );

        });
</script>
