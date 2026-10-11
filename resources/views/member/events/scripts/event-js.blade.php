<script>
    document.addEventListener('DOMContentLoaded', () => {

        const eventModal =
            document.getElementById('eventDetailsModal');

        const registerModal =
            document.getElementById('preRegisterModal');

        const registerForm =
            document.getElementById('preRegisterForm');

        const registerSection =
            document.getElementById('registerSection');

        const registerButton =
            document.getElementById('preRegisterBtn');

        /*
|--------------------------------------------------------------------------
| Event Evaluation Elements
|--------------------------------------------------------------------------
*/

        const finishedEventSection =
            document.getElementById(
                'finishedEventSection'
            );

        const modalAttendanceStatus =
            document.getElementById(
                'modalAttendanceStatus'
            );

        const evaluationUnavailable =
            document.getElementById(
                'evaluationUnavailable'
            );

        const evaluationAction =
            document.getElementById(
                'evaluationAction'
            );

        const evaluationCompleted =
            document.getElementById(
                'evaluationCompleted'
            );

        const evaluateEventBtn =
            document.getElementById(
                'evaluateEventBtn'
            );

        const downloadCertificateBtn =
            document.getElementById(
                'downloadCertificateBtn'
            );


        /*
        |--------------------------------------------------------------------------
        | Current Event Registration Data
        |--------------------------------------------------------------------------
        */

        let currentEvent = {
            id: null,
            title: '',
            fee: '',
            feeDeadline: ''
        };


        /*
        |--------------------------------------------------------------------------
        | Read More
        |--------------------------------------------------------------------------
        */

        document.querySelectorAll('.readMoreBtn').forEach(button => {

            button.addEventListener('click', function() {

                const modalPoster =
                    document.getElementById('modalPoster');

                const modalNoPoster =
                    document.getElementById('modalNoPoster');


                /*
                |--------------------------------------------------------------------------
                | Poster
                |--------------------------------------------------------------------------
                */

                if (
                    this.dataset.poster &&
                    this.dataset.poster !== ""
                ) {

                    modalPoster.src =
                        this.dataset.poster;

                    modalPoster.classList.remove('hidden');

                    modalNoPoster.classList.add('hidden');

                } else {

                    modalPoster.removeAttribute('src');

                    modalPoster.classList.add('hidden');

                    modalNoPoster.classList.remove('hidden');

                }


                /*
                |--------------------------------------------------------------------------
                | Event Details
                |--------------------------------------------------------------------------
                */

                document
                    .getElementById('modalEventTitle')
                    .textContent =
                    this.dataset.title || '';


                document
                    .getElementById('modalDescription')
                    .innerHTML =
                    this.dataset.description || '';


                document
                    .getElementById('modalDate')
                    .textContent =
                    this.dataset.date || '';


                document
                    .getElementById('modalTime')
                    .textContent =
                    this.dataset.time || '';


                document
                    .getElementById('modalVenue')
                    .textContent =
                    this.dataset.venue || '';


                /*
                |--------------------------------------------------------------------------
                | Registration Fee In Event Details
                |--------------------------------------------------------------------------
                |
                | The event card uses:
                |
                | data-fee
                |
                | Therefore use:
                |
                | this.dataset.fee
                |
                */

                const modalFee =
                    document.getElementById('modalFee');

                const modalFeeContainer =
                    document.getElementById('modalFeeContainer');


                const numericModalFee =
                    parseFloat(
                        String(this.dataset.fee || '')
                        .replace(/,/g, '')
                        .replace(/₱/g, '')
                    );


                /*
                |--------------------------------------------------------------------------
                | Show Fee Only If Event Has A Fee
                |--------------------------------------------------------------------------
                */

                if (
                    modalFee &&
                    modalFeeContainer &&
                    !isNaN(numericModalFee) &&
                    numericModalFee > 0
                ) {

                    modalFee.textContent =
                        '₱' +
                        numericModalFee.toLocaleString(
                            'en-PH', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }
                        );

                    modalFeeContainer.classList.remove('hidden');

                } else if (modalFeeContainer) {

                    modalFee.textContent = '';

                    modalFeeContainer.classList.add('hidden');

                }


                /*
                |--------------------------------------------------------------------------
                | Store Current Event
                |--------------------------------------------------------------------------
                */

                currentEvent = {

                    id: this.dataset.id,

                    title: this.dataset.title || '',

                    fee: this.dataset.fee || '',

                    feeDeadline: this.dataset.registrationFeeDeadline || ''

                };


                /*
                |--------------------------------------------------------------------------
                | Event Registration Data
                |--------------------------------------------------------------------------
                */

                const status =
                    this.dataset.status;

                const registration =
                    this.dataset.registration;

                const required =
                    this.dataset.required === "1";

                const registered =
                    this.dataset.registered === "1";

                /*
|--------------------------------------------------------------------------
| Attendance / Evaluation Data
|--------------------------------------------------------------------------
*/

                const attended =
                    this.dataset.attended === "1";

                const evaluated =
                    this.dataset.evaluated === "1";

                const evaluationUrl =
                    this.dataset.evaluationUrl || '';

                const certificateUrl =
                    this.dataset.certificateUrl || '';


                /*
                |--------------------------------------------------------------------------
                | Registration Fee Data
                |--------------------------------------------------------------------------
                */

                const eventFee =
                    currentEvent.fee;

                const feeDeadline =
                    currentEvent.feeDeadline;


                /*
                |--------------------------------------------------------------------------
                | Confirmation Modal Elements
                |--------------------------------------------------------------------------
                */

                const confirmRegistrationFee =
                    document.getElementById(
                        'confirmRegistrationFee'
                    );

                const confirmRegistrationFeeDeadline =
                    document.getElementById(
                        'confirmRegistrationFeeDeadline'
                    );

                const confirmDeadlineText =
                    document.getElementById(
                        'confirmDeadlineText'
                    );

                const paidEventDetails =
                    document.getElementById(
                        'paidEventDetails'
                    );

                const freeEventDetails =
                    document.getElementById(
                        'freeEventDetails'
                    );

                const paidEventMessage =
                    document.getElementById(
                        'paidEventMessage'
                    );

                const freeEventMessage =
                    document.getElementById(
                        'freeEventMessage'
                    );


                /*
                |--------------------------------------------------------------------------
                | Determine Paid / Free Event
                |--------------------------------------------------------------------------
                */

                const numericFee =
                    parseFloat(
                        String(eventFee)
                        .replace(/,/g, '')
                        .replace(/₱/g, '')
                    );


                const isPaidEvent = !isNaN(numericFee) &&
                    numericFee > 0;


                /*
                |--------------------------------------------------------------------------
                | Paid Event
                |--------------------------------------------------------------------------
                */

                if (isPaidEvent) {

                    paidEventDetails?.classList.remove('hidden');

                    paidEventMessage?.classList.remove('hidden');

                    freeEventDetails?.classList.add('hidden');

                    freeEventMessage?.classList.add('hidden');


                    /*
                    |--------------------------------------------------------------------------
                    | Display Registration Fee
                    |--------------------------------------------------------------------------
                    */

                    if (confirmRegistrationFee) {

                        confirmRegistrationFee.textContent =
                            '₱' +
                            numericFee.toLocaleString(
                                'en-PH', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }
                            );

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Display Registration Fee Deadline
                    |--------------------------------------------------------------------------
                    */

                    const formattedDeadline =
                        formatEventDate(feeDeadline);


                    if (confirmRegistrationFeeDeadline) {

                        confirmRegistrationFeeDeadline.textContent =
                            formattedDeadline;

                    }


                    if (confirmDeadlineText) {

                        confirmDeadlineText.textContent =
                            formattedDeadline !== '-' ?
                            formattedDeadline :
                            'the deadline';

                    }

                }


                /*
                |--------------------------------------------------------------------------
                | Free / Open Event
                |--------------------------------------------------------------------------
                */
                else {

                    paidEventDetails?.classList.add('hidden');

                    paidEventMessage?.classList.add('hidden');

                    freeEventDetails?.classList.remove('hidden');

                    freeEventMessage?.classList.remove('hidden');


                    if (confirmRegistrationFee) {

                        confirmRegistrationFee.textContent =
                            '-';

                    }


                    if (confirmRegistrationFeeDeadline) {

                        confirmRegistrationFeeDeadline.textContent =
                            '-';

                    }


                    if (confirmDeadlineText) {

                        confirmDeadlineText.textContent =
                            'the deadline';

                    }

                }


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

                /*
|--------------------------------------------------------------------------
| Finished Event Evaluation Section
|--------------------------------------------------------------------------
*/

                finishedEventSection?.classList.add(
                    'hidden'
                );

                evaluationUnavailable?.classList.add(
                    'hidden'
                );

                evaluationAction?.classList.add(
                    'hidden'
                );

                evaluationCompleted?.classList.add(
                    'hidden'
                );

                if (status === 'finished') {

                    /*
                    |--------------------------------------------------------------------------
                    | Hide Registration Section
                    |--------------------------------------------------------------------------
                    */

                    registerSection?.classList.add(
                        'hidden'
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | Show Finished Event Section
                    |--------------------------------------------------------------------------
                    */

                    finishedEventSection?.classList.remove(
                        'hidden'
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | Member Did Not Attend
                    |--------------------------------------------------------------------------
                    */

                    if (!attended) {

                        if (modalAttendanceStatus) {

                            modalAttendanceStatus.textContent =
                                'Absent';

                            modalAttendanceStatus.className =
                                'text-[11px] font-semibold text-red-600';

                        }

                        evaluationUnavailable?.classList.remove(
                            'hidden'
                        );

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Attended But Has Not Evaluated
                    |--------------------------------------------------------------------------
                    */
                    else if (!evaluated) {

                        if (modalAttendanceStatus) {

                            modalAttendanceStatus.textContent =
                                'Present';

                            modalAttendanceStatus.className =
                                'text-[11px] font-semibold text-green-600';

                        }

                        if (evaluateEventBtn) {

                            evaluateEventBtn.href =
                                evaluationUrl;

                        }

                        evaluationAction?.classList.remove(
                            'hidden'
                        );

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Attended And Evaluation Completed
                    |--------------------------------------------------------------------------
                    */
                    else {

                        /*
                        |--------------------------------------------------------------------------
                        | Attendance
                        |--------------------------------------------------------------------------
                        */

                        if (modalAttendanceStatus) {

                            modalAttendanceStatus.textContent =
                                'Present';

                            modalAttendanceStatus.className =
                                'text-[11px] font-semibold text-green-600';

                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Certificate Download URL
                        |--------------------------------------------------------------------------
                        */

                        if (downloadCertificateBtn) {

                            downloadCertificateBtn.href =
                                certificateUrl;

                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Show Completed State
                        |--------------------------------------------------------------------------
                        */

                        evaluationCompleted?.classList.remove(
                            'hidden'
                        );

                    }

                }

                /*
                |--------------------------------------------------------------------------
                | Open Event Details Modal
                |--------------------------------------------------------------------------
                */

                eventModal.classList.remove('hidden');

            });

        });


        /*
        |--------------------------------------------------------------------------
        | Close Event Details Modal
        |--------------------------------------------------------------------------
        */

        document
            .getElementById('closeEventModal')
            ?.addEventListener('click', () => {

                eventModal.classList.add('hidden');

            });


        /*
        |--------------------------------------------------------------------------
        | Close Event Details Modal By Clicking Outside
        |--------------------------------------------------------------------------
        */

        eventModal?.addEventListener('click', e => {

            if (e.target === eventModal) {

                eventModal.classList.add('hidden');

            }

        });


        /*
        |--------------------------------------------------------------------------
        | Open Pre-registration Confirmation
        |--------------------------------------------------------------------------
        */

        registerButton?.addEventListener('click', () => {

            if (registerButton.disabled) {

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | Close Event Details Modal
            |--------------------------------------------------------------------------
            */

            eventModal.classList.add('hidden');


            /*
            |--------------------------------------------------------------------------
            | Open Confirmation Modal
            |--------------------------------------------------------------------------
            |
            | Pass the actual event data:
            |
            | 1. Event ID
            | 2. Event title
            | 3. Event fee
            | 4. Registration fee deadline
            |
            */

            openPreRegisterModal(
                currentEvent.id,
                currentEvent.title,
                currentEvent.fee,
                currentEvent.feeDeadline
            );

        });


        /*
        |--------------------------------------------------------------------------
        | Close Pre-registration
        |--------------------------------------------------------------------------
        */

        document
            .getElementById('cancelPreRegister')
            ?.addEventListener('click', () => {

                registerModal.classList.add('hidden');

            });


        /*
        |--------------------------------------------------------------------------
        | Close Pre-registration By Clicking Outside
        |--------------------------------------------------------------------------
        */

        registerModal?.addEventListener('click', e => {

            if (e.target === registerModal) {

                registerModal.classList.add('hidden');

            }

        });


        /*
        |--------------------------------------------------------------------------
        | Event Date Formatter
        |--------------------------------------------------------------------------
        */

        function formatEventDate(dateString) {

            if (!dateString) {

                return '-';

            }


            const date =
                new Date(
                    dateString + 'T00:00:00'
                );


            if (isNaN(date.getTime())) {

                return '-';

            }


            return date.toLocaleDateString(
                'en-US', {
                    month: 'long',
                    day: 'numeric',
                    year: 'numeric'
                }
            );

        }

    });


    /*
    |--------------------------------------------------------------------------
    | QR CODE MODAL
    |--------------------------------------------------------------------------
    */

    const qrPreview =
        document.getElementById('qrPreview');

    const qrModal =
        document.getElementById('qrModal');

    const closeQrModal =
        document.getElementById('closeQrModal');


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


    if (qrModal) {

        qrModal.addEventListener('click', function(e) {

            if (e.target === qrModal) {

                qrModal.classList.add('hidden');

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Event Carousel
    |--------------------------------------------------------------------------
    */

    const slider =
        document.getElementById('eventsSlider');

    const prevBtn =
        document.getElementById('prevEvents');

    const nextBtn =
        document.getElementById('nextEvents');

    const dotsContainer =
        document.getElementById('eventDots');


    if (slider) {

        const totalPages =
            slider.children.length;

        let currentPage = 0;


        if (totalPages > 1) {

            prevBtn?.classList.remove('hidden');

            nextBtn?.classList.remove('hidden');

        }


        /*
        |--------------------------------------------------------------------------
        | Render Carousel Dots
        |--------------------------------------------------------------------------
        */

        function renderDots() {

            if (!dotsContainer) {

                return;

            }


            dotsContainer.innerHTML = '';


            for (
                let i = 0; i < totalPages; i++
            ) {

                const dot =
                    document.createElement('button');


                dot.className =
                    'w-3 h-3 rounded-full transition-all duration-300';


                if (i === currentPage) {

                    dot.classList.add(
                        'bg-[#123f5e]',
                        'w-7'
                    );

                } else {

                    dot.classList.add(
                        'bg-gray-300'
                    );

                }


                dot.addEventListener('click', () => {

                    currentPage = i;

                    updateCarousel();

                });


                dotsContainer.appendChild(dot);

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Update Carousel
        |--------------------------------------------------------------------------
        */

        function updateCarousel() {

            slider.style.transform =
                `translateX(-${currentPage * 100}%)`;


            renderDots();


            if (prevBtn) {

                prevBtn.disabled =
                    currentPage === 0;

                prevBtn.classList.toggle(
                    'opacity-40',
                    currentPage === 0
                );

            }


            if (nextBtn) {

                nextBtn.disabled =
                    currentPage === totalPages - 1;

                nextBtn.classList.toggle(
                    'opacity-40',
                    currentPage === totalPages - 1
                );

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Previous Page
        |--------------------------------------------------------------------------
        */

        prevBtn?.addEventListener('click', () => {

            if (currentPage > 0) {

                currentPage--;

                updateCarousel();

            }

        });


        /*
        |--------------------------------------------------------------------------
        | Next Page
        |--------------------------------------------------------------------------
        */

        nextBtn?.addEventListener('click', () => {

            if (
                currentPage <
                totalPages - 1
            ) {

                currentPage++;

                updateCarousel();

            }

        });


        /*
        |--------------------------------------------------------------------------
        | Initial Carousel State
        |--------------------------------------------------------------------------
        */

        updateCarousel();

    }
</script>
