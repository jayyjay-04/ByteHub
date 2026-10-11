<div id="qrScannerModal" class="hidden fixed inset-0 bg-black/30 flex items-center justify-center z-50 p-3 sm:p-4">

    <div class="bg-white w-[540px] max-w-full rounded-lg sm:rounded-xl shadow-lg p-4 sm:p-5">

        <!-- HEADER -->

        <h2 class="text-[15px] sm:text-lg font-bold text-gray-800">

            Scan Attendance QR

        </h2>

        <p class="text-[11px] sm:text-sm text-gray-500 mb-3">

            Scan member QR code to record attendance.

        </p>

        <hr class="mb-4">

        <!-- EVENT -->

        <div class="mb-3">

            <p class="text-[11px] sm:text-sm">

                <b>Event:</b>

                <span id="scanEventTitle">

                    -

                </span>

            </p>

        </div>

        <!-- CAMERA -->

        <div class="flex justify-center mb-4">

            <div id="qr-reader" class="w-[315px] max-w-full border rounded-lg p-2">

            </div>

        </div>

        <!-- STATUS -->

        <div class="mb-4 text-center">

            <p id="scanStatus" class="text-[11px] sm:text-sm text-gray-500">

                Waiting for scan...

            </p>

        </div>

        <!-- FOOTER -->

        <div class="flex justify-end gap-2">

            <button id="nextScanBtn" onclick="resetScanner()"
                class="hidden bg-[#123f5e] text-white px-4 py-1.5 text-[11px] sm:text-sm rounded-lg">

                Next Scan

            </button>

            <button onclick="closeQrScannerModal()" class="border px-4 py-1.5 text-[11px] sm:text-sm rounded-lg">

                Close

            </button>

        </div>

    </div>

</div>


<script>
    let selectedEventId = null;
    let html5QrCode = null;
    let scanLocked = false;
    let scannerRunning = false;


    /*
    |--------------------------------------------------------------------------
    | OPEN SCANNER MODAL
    |--------------------------------------------------------------------------
    */

    function openQrScannerModal(eventId, eventTitle) {

        selectedEventId = eventId;

        scanLocked = false;

        document.getElementById('scanEventTitle').innerText =
            eventTitle;

        document.getElementById('scanStatus').innerText =
            'Starting camera...';

        document.getElementById('nextScanBtn')
            .classList
            .add('hidden');

        document.getElementById('qrScannerModal')
            .classList
            .remove('hidden');


        /*
        |--------------------------------------------------------------------------
        | START CAMERA
        |--------------------------------------------------------------------------
        */

        setTimeout(function() {

            startQrScanner();

        }, 300);

    }


    /*
    |--------------------------------------------------------------------------
    | START QR SCANNER
    |--------------------------------------------------------------------------
    */

    function startQrScanner() {

        /*
        |--------------------------------------------------------------------------
        | CHECK LIBRARY
        |--------------------------------------------------------------------------
        */

        if (typeof Html5Qrcode === 'undefined') {

            console.error(
                'Html5Qrcode library is not loaded.'
            );

            document.getElementById('scanStatus').innerText =
                'QR scanner library failed to load.';

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | PREVENT DUPLICATE SCANNER
        |--------------------------------------------------------------------------
        */

        if (scannerRunning) {

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | CLEAR OLD SCANNER
        |--------------------------------------------------------------------------
        */

        const reader =
            document.getElementById('qr-reader');

        reader.innerHTML = '';


        /*
        |--------------------------------------------------------------------------
        | CREATE SCANNER
        |--------------------------------------------------------------------------
        */

        html5QrCode =
            new Html5Qrcode('qr-reader');


        document.getElementById('scanStatus').innerText =
            'Requesting camera access...';


        /*
        |--------------------------------------------------------------------------
        | GET CAMERAS
        |--------------------------------------------------------------------------
        */

        Html5Qrcode.getCameras()

            .then(function(cameras) {

                console.log(
                    'Available cameras:',
                    cameras
                );


                if (!cameras || cameras.length === 0) {

                    document.getElementById('scanStatus').innerText =
                        'No camera found on this device.';

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | SELECT CAMERA
                |--------------------------------------------------------------------------
                */

                let cameraId =
                    cameras[0].id;


                const rearCamera =
                    cameras.find(function(camera) {

                        const label =
                            (camera.label || '').toLowerCase();

                        return (
                            label.includes('back') ||
                            label.includes('rear') ||
                            label.includes('environment')
                        );

                    });


                if (rearCamera) {

                    cameraId =
                        rearCamera.id;

                }


                console.log(
                    'Selected camera:',
                    cameraId
                );


                /*
                |--------------------------------------------------------------------------
                | START CAMERA
                |--------------------------------------------------------------------------
                */

                return html5QrCode.start(

                    cameraId,

                    {
                        fps: 10,

                        qrbox: {
                            width: 210,
                            height: 210
                        },

                        aspectRatio: 1,

                        disableFlip: false
                    },

                    function(decodedText) {

                        onScanSuccess(
                            decodedText
                        );

                    },

                    function(errorMessage) {

                        /*
                        | QR not found.
                        | This is normal while scanning.
                        */

                    }

                );

            })

            .then(function() {

                scannerRunning = true;

                document.getElementById('scanStatus').innerText =
                    'Waiting for scan...';

                console.log(
                    'QR scanner started successfully.'
                );

            })

            .catch(function(error) {

                scannerRunning = false;

                console.error(
                    'QR scanner error:',
                    error
                );

                document.getElementById('scanStatus').innerText =
                    'Unable to access camera. Check camera permission.';

            });

    }


    /*
    |--------------------------------------------------------------------------
    | QR DETECTED
    |--------------------------------------------------------------------------
    */

    function onScanSuccess(decodedText) {

        if (scanLocked) {

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | Lock Scanner
        |--------------------------------------------------------------------------
        |
        | Prevent the same QR from being submitted multiple times while
        | the request is being processed.
        |
        */

        scanLocked = true;


        document.getElementById('scanStatus').innerText =
            'QR detected. Checking...';


        submitAttendance(
            decodedText
        );

    }


    /*
    |--------------------------------------------------------------------------
    | SUBMIT ATTENDANCE
    |--------------------------------------------------------------------------
    */

    function submitAttendance(qrToken) {

        fetch(
                "<?php echo e(route('admin.attendance.scan')); ?>", {

                    method: 'POST',

                    headers: {

                        'Content-Type': 'application/json',

                        'Accept': 'application/json',

                        'X-CSRF-TOKEN': "<?php echo e(csrf_token()); ?>"

                    },

                    body: JSON.stringify({

                        event_id: selectedEventId,

                        qr_token: qrToken

                    })

                }

            )

            /*
            |--------------------------------------------------------------------------
            | Read Response
            |--------------------------------------------------------------------------
            */

            .then(async function(response) {

                let data = null;


                try {

                    data = await response.json();

                } catch (error) {

                    throw new Error(
                        'Invalid server response.'
                    );

                }


                return {

                    ok: response.ok,

                    status: response.status,

                    data: data

                };

            })


            /*
            |--------------------------------------------------------------------------
            | Handle Result
            |--------------------------------------------------------------------------
            */

            .then(function(result) {

                const data =
                    result.data;

                const message =
                    data?.message ||
                    'Scan failed. Please try again.';

                const statusElement =
                    document.getElementById('scanStatus');


                /*
                |--------------------------------------------------------------------------
                | RESET STATUS COLORS
                |--------------------------------------------------------------------------
                */

                statusElement.classList.remove(
                    'text-gray-500',
                    'text-green-600',
                    'text-red-600'
                );


                /*
                |--------------------------------------------------------------------------
                | SUCCESS
                |--------------------------------------------------------------------------
                */

                if (
                    result.ok &&
                    data.success === true
                ) {

                    statusElement.innerText =
                        message;

                    statusElement.classList.add(
                        'text-green-600'
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | PAYMENT NOT APPROVED
                |--------------------------------------------------------------------------
                */
                else if (
                    message ===
                    'Event payment has not been approved. Attendance cannot be recorded.'
                ) {

                    statusElement.innerText =
                        'Student has not paid. Attendance cannot be recorded.';

                    statusElement.classList.add(
                        'text-red-600'
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | QR ALREADY SCANNED
                |--------------------------------------------------------------------------
                */
                else if (
                    result.status === 409 &&
                    message === 'QR already scanned.'
                ) {

                    statusElement.innerText =
                        'QR already scanned.';

                    statusElement.classList.add(
                        'text-red-600'
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | INVALID QR
                |--------------------------------------------------------------------------
                */
                else if (
                    message === 'Invalid QR.'
                ) {

                    statusElement.innerText =
                        'Invalid QR.';

                    statusElement.classList.add(
                        'text-red-600'
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | OTHER SERVER VALIDATION / ACCOUNT ERRORS
                |--------------------------------------------------------------------------
                */
                else {

                    statusElement.innerText =
                        message;

                    statusElement.classList.add(
                        'text-red-600'
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | SHOW NEXT SCAN
                |--------------------------------------------------------------------------
                */

                document.getElementById('nextScanBtn')
                    .classList
                    .remove('hidden');

            })




            /*
            |--------------------------------------------------------------------------
            | NETWORK / SERVER ERROR
            |--------------------------------------------------------------------------
            */

            .catch(function(error) {

                console.error(
                    'Attendance error:',
                    error
                );


                document.getElementById('scanStatus')
                    .innerText =
                    'Scan failed. Please try again.';


                document.getElementById('nextScanBtn')
                    .classList
                    .remove('hidden');

            });

    }


    /*
    |--------------------------------------------------------------------------
    | NEXT SCAN
    |--------------------------------------------------------------------------
    */

    function resetScanner() {

        scanLocked = false;

        document.getElementById('scanStatus').innerText =
            'Waiting for scan...';

        document.getElementById('nextScanBtn')
            .classList
            .add('hidden');

    }


    /*
    |--------------------------------------------------------------------------
    | CLOSE SCANNER
    |--------------------------------------------------------------------------
    */

    function closeQrScannerModal() {

        document.getElementById('qrScannerModal')
            .classList
            .add('hidden');


        scanLocked = false;


        document.getElementById('nextScanBtn')
            .classList
            .add('hidden');


        if (
            html5QrCode &&
            scannerRunning
        ) {

            html5QrCode.stop()

                .then(function() {

                    console.log(
                        'QR scanner stopped.'
                    );


                    html5QrCode.clear();

                    html5QrCode = null;

                    scannerRunning = false;

                })

                .catch(function(error) {

                    console.error(
                        'Error stopping scanner:',
                        error
                    );


                    html5QrCode = null;

                    scannerRunning = false;

                });

        } else {

            html5QrCode = null;

            scannerRunning = false;

        }

    }
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/events/partials/scan-modal.blade.php ENDPATH**/ ?>