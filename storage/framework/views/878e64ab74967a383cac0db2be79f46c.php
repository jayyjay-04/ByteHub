<script>
    function openPaymentModal(id, title, description, type, amount, dueDate, action) {
        document.getElementById('feeTitleHeading').textContent = title;

        document.getElementById('feeTitle').textContent = title;

        document.getElementById('feeDescription').textContent = description;

        document.getElementById('feeType').textContent = type;

        document.getElementById('feeAmount').textContent = '₱' + amount;

        document.getElementById('feeDueDate').textContent = dueDate;

        document.getElementById('paymentForm').action = action;

        document.getElementById('paymentModal').classList.remove('hidden');

        document.getElementById('paymentModal').classList.add('flex');
    }

    function closePaymentModal() {
        document.getElementById('paymentForm').reset();

        document.getElementById('paymentModal').classList.remove('flex');

        document.getElementById('paymentModal').classList.add('hidden');
    }

    document.addEventListener('click', function(event) {
        const modal = document.getElementById('paymentModal');

        if (event.target === modal) {
            closePaymentModal();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closePaymentModal();
        }
    });
</script>

<script>
    const proofInput = document.getElementById('proofInput');

    const selectedFileName = document.getElementById('selectedFileName');

    const uploadTime = document.getElementById('uploadTime');

    if (proofInput) {

        proofInput.addEventListener('change', function() {

            if (this.files.length > 0) {

                selectedFileName.textContent = this.files[0].name;

                uploadTime.textContent =
                    'Selected: ' +
                    new Date().toLocaleString();

            } else {

                selectedFileName.textContent =
                    'Click to select your receipt';

                uploadTime.textContent = '';

            }

        });

    }
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/member/fees/scripts/payment-modal.blade.php ENDPATH**/ ?>