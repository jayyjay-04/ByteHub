<script>
    document.addEventListener('DOMContentLoaded', () => {

        const eventModal = document.getElementById('eventDetailsModal');

        const registerModal = document.getElementById('preRegisterModal');

        const registerForm = document.getElementById('preRegisterForm');

        const registerSection = document.getElementById('registerSection');

        const registerButton = document.getElementById('preRegisterBtn');

        /*
        |--------------------------------------------------------------------------
        | Read More
        |--------------------------------------------------------------------------
        */

        document.querySelectorAll('.readMoreBtn').forEach(button => {

            button.addEventListener('click', function() {

                const modalPoster = document.getElementById('modalPoster');

                const modalNoPoster = document.getElementById('modalNoPoster');

                if (this.dataset.poster && this.dataset.poster !== "") {

                    modalPoster.src = this.dataset.poster;

                    modalPoster.classList.remove('hidden');

                    modalNoPoster.classList.add('hidden');

                } else {

                    modalPoster.removeAttribute('src');

                    modalPoster.classList.add('hidden');

                    modalNoPoster.classList.remove('hidden');

                }

                document.getElementById('modalEventTitle').textContent =
                    this.dataset.title;

                document.getElementById('modalDescription').innerHTML =
                    this.dataset.description;

                document.getElementById('modalDate').textContent =
                    this.dataset.date;

                document.getElementById('modalTime').textContent =
                    this.dataset.time;

                document.getElementById('modalVenue').textContent =
                    this.dataset.venue;

                document.getElementById('confirmEventTitle').value =
                    this.dataset.title;

                registerForm.action =
                    "{{ url('/member/events') }}/" + this.dataset.id + "/register";

                const status = this.dataset.status;

                const registration = this.dataset.registration;

                const required = this.dataset.required == "1";

                const registered = this.dataset.registered == "1";

                /*
                |--------------------------------------------------------------------------
                | Open Attendance Event
                |--------------------------------------------------------------------------
                */

                if (!required) {

                    registerSection.classList.add('hidden');

                }

                /*
                |--------------------------------------------------------------------------
                | Registration Required
                |--------------------------------------------------------------------------
                */
                else {

                    registerSection.classList.remove('hidden');

                    registerButton.disabled = false;

                    registerButton.className =
                        "w-full bg-[#123f5e] hover:bg-[#0f3650] text-white py-3 rounded-lg transition";

                    registerButton.textContent =
                        "PRE REGISTER NOW";

                    /*
                    |--------------------------------------------------------------------------
                    | Finished
                    |--------------------------------------------------------------------------
                    */

                    if (status === "finished") {

                        registerButton.disabled = true;

                        registerButton.textContent =
                            "EVENT FINISHED";

                        registerButton.className =
                            "w-full bg-gray-300 text-gray-600 py-3 rounded-lg cursor-not-allowed";

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Registration Closed
                    |--------------------------------------------------------------------------
                    */
                    else if (registration === "closed") {

                        registerButton.disabled = true;

                        registerButton.textContent =
                            "REGISTRATION CLOSED";

                        registerButton.className =
                            "w-full bg-gray-300 text-gray-600 py-3 rounded-lg cursor-not-allowed";

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Already Registered
                    |--------------------------------------------------------------------------
                    */
                    else if (registered) {

                        registerButton.disabled = true;

                        registerButton.textContent =
                            "PRE-REGISTERED";

                        registerButton.className =
                            "w-full bg-[#8EA1AE] text-white py-3 rounded-lg cursor-not-allowed";

                    }

                }

                eventModal.classList.remove('hidden');

            });

        });

        /*
        |--------------------------------------------------------------------------
        | Close Event Modal
        |--------------------------------------------------------------------------
        */

        document.getElementById('closeEventModal')
            ?.addEventListener('click', () => {

                eventModal.classList.add('hidden');

            });

        eventModal.addEventListener('click', e => {

            if (e.target === eventModal) {

                eventModal.classList.add('hidden');

            }

        });

        /*
        |--------------------------------------------------------------------------
        | Open Pre-registration
        |--------------------------------------------------------------------------
        */

        registerButton.addEventListener('click', () => {

            if (registerButton.disabled) {

                return;

            }

            eventModal.classList.add('hidden');

            registerModal.classList.remove('hidden');

        });

        /*
        |--------------------------------------------------------------------------
        | Close Pre-registration
        |--------------------------------------------------------------------------
        */

        document.getElementById('cancelPreRegister')
            ?.addEventListener('click', () => {

                registerModal.classList.add('hidden');

            });

        registerModal.addEventListener('click', e => {

            if (e.target === registerModal) {

                registerModal.classList.add('hidden');

            }

        });

    });

    const qrPreview = document.getElementById('qrPreview');

    const qrModal = document.getElementById('qrModal');

    const closeQrModal = document.getElementById('closeQrModal');

    if (qrPreview) {

        qrPreview.addEventListener('click', () => {

            qrModal.classList.remove('hidden');

        });

    }

    if (closeQrModal) {

        closeQrModal.addEventListener('click', () => {

            qrModal.classList.add('hidden');

        });

    }

    qrModal.addEventListener('click', function(e) {

        if (e.target === qrModal) {

            qrModal.classList.add('hidden');

        }

    });

    /*
|--------------------------------------------------------------------------
| Event Carousel
|--------------------------------------------------------------------------
*/

    const slider = document.getElementById('eventsSlider');

    const prevBtn = document.getElementById('prevEvents');

    const nextBtn = document.getElementById('nextEvents');

    const dotsContainer = document.getElementById('eventDots');

    if (slider) {

        const totalPages = slider.children.length;

        let currentPage = 0;

        if (totalPages > 1) {

            prevBtn.classList.remove('hidden');

            nextBtn.classList.remove('hidden');

        }

        function renderDots() {

            dotsContainer.innerHTML = '';

            for (let i = 0; i < totalPages; i++) {

                const dot = document.createElement('button');

                dot.className =
                    'w-3 h-3 rounded-full transition-all duration-300';

                if (i === currentPage) {

                    dot.classList.add('bg-[#123f5e]', 'w-7');

                } else {

                    dot.classList.add('bg-gray-300');

                }

                dot.addEventListener('click', () => {

                    currentPage = i;

                    updateCarousel();

                });

                dotsContainer.appendChild(dot);

            }

        }

        function updateCarousel() {

            slider.style.transform =
                `translateX(-${currentPage * 100}%)`;

            renderDots();

            prevBtn.disabled = currentPage === 0;

            nextBtn.disabled = currentPage === totalPages - 1;

            prevBtn.classList.toggle('opacity-40', currentPage === 0);

            nextBtn.classList.toggle('opacity-40', currentPage === totalPages - 1);

        }

        prevBtn.addEventListener('click', () => {

            if (currentPage > 0) {

                currentPage--;

                updateCarousel();

            }

        });

        nextBtn.addEventListener('click', () => {

            if (currentPage < totalPages - 1) {

                currentPage++;

                updateCarousel();

            }

        });

        updateCarousel();

    }
</script>

<script>
    /*
    |--------------------------------------------------------------------------
    | CALENDAR EVENT AUTO-OPEN
    |--------------------------------------------------------------------------
    */

    document.addEventListener('DOMContentLoaded', () => {

        const urlParams =
            new URLSearchParams(window.location.search);

        const openEventId =
            urlParams.get('openEvent');


        if (!openEventId) {

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | Wait For Event Cards
        |--------------------------------------------------------------------------
        */

        setTimeout(() => {

            const targetBtn =
                document.querySelector(
                    `.readMoreBtn[data-id="${openEventId}"]`
                );


            /*
            |--------------------------------------------------------------------------
            | Event Found
            |--------------------------------------------------------------------------
            */

            if (targetBtn) {

                targetBtn.click();

                /*
                |--------------------------------------------------------------------------
                | Remove openEvent From URL
                |--------------------------------------------------------------------------
                */

                window.history.replaceState({},
                    document.title,
                    window.location.pathname +
                    window.location.search
                    .replace(/([?&])openEvent=[^&]*(&?)/, '$1')
                    .replace(/[?&]$/, '')
                );

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | Event Not Found
            |--------------------------------------------------------------------------
            */

            console.log(
                'Calendar event was not found on the current event list.'
            );

        }, 500);

    });
</script>
