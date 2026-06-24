@if (session('success'))
    <div id="successAlert" class="success mb-5">

        <div class="success__icon">

            <svg xmlns="http://www.w3.org/2000/svg" width="24" viewBox="0 0 24 24" height="24" fill="none">

                <path fill="#393a37" d="M9 12l2 2 4-4m6 2A9 9 0 1112 3a9 9 0 019 9z">
                </path>

            </svg>

        </div>

        <div class="success__title">

            {{ session('success') }}

        </div>

        <div class="success__close" onclick="this.parentElement.remove()">

            <svg xmlns="http://www.w3.org/2000/svg" width="20" viewBox="0 0 20 20" height="20">

                <path fill="#393a37"
                    d="m15.8333 5.34166-1.175-1.175-4.6583 4.65834-4.65833-4.65834-1.175 1.175 4.65833 4.65834-4.65833 4.6583 1.175 1.175 4.65833-4.6583 4.6583 4.6583 1.175-1.175-4.6583-4.6583z">
                </path>

            </svg>

        </div>

    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const successAlert = document.getElementById('successAlert');

        if (successAlert) {

            setTimeout(() => {

                successAlert.style.transition = 'opacity 0.5s ease';

                successAlert.style.opacity = '0';

                setTimeout(() => {

                    successAlert.remove();

                }, 500);

            }, 5000);

        }

    });
</script>
