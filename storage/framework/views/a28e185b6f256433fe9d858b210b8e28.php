<?php if(session('success')): ?>
    <div id="successAlert" class="fixed top-5 right-5 z-[9999] w-[380px] shadow-lg animate-fade-in">

        <div class="success">

            <div class="success__icon">

                <svg xmlns="http://www.w3.org/2000/svg" width="24" viewBox="0 0 24 24" height="24" fill="none">

                    <path fill="#393a37" d="M9 12l2 2 4-4m6 2A9 9 0 1112 3a9 9 0 019 9z">
                    </path>

                </svg>

            </div>


            <div class="success__title">

                <?php echo e(session('success')); ?>


            </div>


            <div class="success__close" onclick="closeSuccessAlert()">

                <svg xmlns="http://www.w3.org/2000/svg" width="20" viewBox="0 0 20 20" height="20">

                    <path fill="#393a37"
                        d="m15.8333 5.34166-1.175-1.175-4.6583 4.65834-4.65833-4.65834-1.175 1.175 4.65833 4.65834-4.65833 4.6583 1.175 1.175 4.65833-4.6583 4.6583 4.6583 1.175-1.175-4.6583-4.6583z">
                    </path>

                </svg>

            </div>

        </div>

    </div>
<?php endif; ?>


<style>
    @keyframes fadeIn {

        from {

            opacity: 0;
            transform: translateY(-10px);

        }

        to {

            opacity: 1;
            transform: translateY(0);

        }

    }


    .animate-fade-in {

        animation: fadeIn 0.3s ease;

    }
</style>


<script>
    function closeSuccessAlert() {

        const alert = document.getElementById('successAlert');

        if (alert) {

            alert.style.transition = 'opacity 0.5s ease';

            alert.style.opacity = '0';

            setTimeout(() => {

                alert.remove();

            }, 500);

        }

    }


    document.addEventListener('DOMContentLoaded', function() {

        const successAlert = document.getElementById('successAlert');

        if (successAlert) {

            setTimeout(() => {

                closeSuccessAlert();

            }, 5000);

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/components/alert-success.blade.php ENDPATH**/ ?>