<script>
    const proofInput =
        document.getElementById('proofInput');

    const selectedFileName =
        document.getElementById('selectedFileName');

    const attachmentStatus =
        document.getElementById('attachmentStatus');

    const uploadTime =
        document.getElementById('uploadTime');


    function resetAttachmentStatus() {

        if (selectedFileName) {

            selectedFileName.textContent =
                'Click to choose a receipt';

        }

        if (attachmentStatus) {

            attachmentStatus.classList.remove('flex');

            attachmentStatus.classList.add('hidden');

        }

        if (uploadTime) {

            uploadTime.textContent = '';

        }

    }


    function openPaymentModal(
        id,
        title,
        description,
        type,
        amount,
        dueDate,
        action,
        existingAttachment = null
    ) {

        document.getElementById('feeTitleHeading').textContent =
            title;

        document.getElementById('feeTitle').textContent =
            title;

        document.getElementById('feeDescription').textContent =
            description;

        document.getElementById('feeType').textContent =
            type;

        document.getElementById('feeAmount').textContent =
            '₱' + amount;

        document.getElementById('feeDueDate').textContent =
            dueDate;

        document.getElementById('paymentForm').action =
            action;


        const attachmentIndicator =
            document.getElementById('existingAttachmentIndicator');

        const attachmentLink =
            document.getElementById('existingAttachmentLink');


        if (existingAttachment) {

            attachmentIndicator.classList.remove('hidden');

            attachmentLink.href =
                existingAttachment;

        } else {

            attachmentIndicator.classList.add('hidden');

            attachmentLink.href =
                '#';

        }


        resetAttachmentStatus();


        document.getElementById('paymentModal')
            .classList.remove('hidden');

        document.getElementById('paymentModal')
            .classList.add('flex');

    }


    function closePaymentModal() {

        document.getElementById('paymentForm').reset();

        resetAttachmentStatus();


        document.getElementById('paymentModal')
            .classList.remove('flex');

        document.getElementById('paymentModal')
            .classList.add('hidden');

    }


    if (proofInput) {

        proofInput.addEventListener('change', function() {

            if (this.files.length > 0) {

                const file =
                    this.files[0];


                selectedFileName.textContent =
                    file.name;


                attachmentStatus.classList.remove('hidden');

                attachmentStatus.classList.add('flex');


                uploadTime.textContent =
                    'Selected: ' +
                    new Date().toLocaleString();

            } else {

                resetAttachmentStatus();

            }

        });

    }


    document.addEventListener('click', function(event) {

        const modal =
            document.getElementById('paymentModal');


        if (event.target === modal) {

            closePaymentModal();

        }

    });


    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            const modal =
                document.getElementById('paymentModal');


            if (
                modal &&
                modal.classList.contains('flex')
            ) {

                closePaymentModal();

            }

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/fees/scripts/payment-modal.blade.php ENDPATH**/ ?>