<div id="qrScannerModal" class="hidden fixed inset-0 bg-black/30 flex items-center justify-center z-50">

    <div class="bg-white w-[720px] rounded-xl shadow-lg p-6">

        <!-- HEADER -->

        <h2 class="text-xl font-bold text-gray-800">

            Scan Attendance QR

        </h2>

        <p class="text-sm text-gray-500 mb-4">

            Scan member QR code to record attendance.

        </p>

        <hr class="mb-5">

        <!-- EVENT -->

        <div class="mb-4">

            <p class="text-sm">

                <b>Event:</b>

                <span id="scanEventTitle">

                    -

                </span>

            </p>

        </div>

        <!-- CAMERA -->

        <div class="flex justify-center mb-5">

            <div id="qr-reader" class="w-[420px] border rounded-lg p-3">

            </div>

        </div>

        <!-- STATUS -->

        <div class="mb-5 text-center">

            <p id="scanStatus" class="text-sm text-gray-500">

                Waiting for scan...

            </p>

        </div>

        <!-- FOOTER -->

        <div class="flex justify-end gap-3">

            <button id="nextScanBtn" onclick="resetScanner()"
                class="hidden bg-[#123f5e] text-white px-5 py-2 rounded-lg">

                Next Scan

            </button>

            <button onclick="closeQrScannerModal()" class="border px-5 py-2 rounded-lg">

                Close

            </button>

        </div>

    </div>

</div>


<script>
    let selectedEventId = null;

    let html5QrCode = null;

    let scanLocked = false;

    /*
    |--------------------------------------------------------------------------
    | Open Scanner Modal
    |--------------------------------------------------------------------------
    */

    function openQrScannerModal(

        eventId,

        eventTitle

    ) {

        selectedEventId = eventId;

        scanLocked = false;

        document.getElementById(

            "scanEventTitle"

        ).innerText = eventTitle;

        document.getElementById(

            "scanStatus"

        ).innerText = "Waiting for scan...";

        document.getElementById(

            "nextScanBtn"

        ).classList.add(

            "hidden"

        );

        document.getElementById(

            "qrScannerModal"

        ).classList.remove(

            "hidden"

        );

        startQrScanner();

    }

    /*
    |--------------------------------------------------------------------------
    | Close Scanner Modal
    |--------------------------------------------------------------------------
    */

    function closeQrScannerModal() {

        document.getElementById(

            "qrScannerModal"

        ).classList.add(

            "hidden"

        );

        scanLocked = false;

        document.getElementById(

            "nextScanBtn"

        ).classList.add(

            "hidden"

        );

        if (html5QrCode) {

            html5QrCode.stop()

                .then(() => {

                    html5QrCode.clear();

                    html5QrCode = null;

                })

                .catch(

                    err => console.log(err)

                );

        }

    }

    /*
    |--------------------------------------------------------------------------
    | Start Camera Scanner
    |--------------------------------------------------------------------------
    */

    function startQrScanner() {

        if (html5QrCode) {

            return;

        }

        html5QrCode = new Html5Qrcode("qr-reader");

        Html5Qrcode.getCameras()

            .then(cameras => {

                if (!cameras || cameras.length === 0) {

                    document.getElementById(
                        "scanStatus"
                    ).innerText = "No camera found.";

                    return;

                }

                let cameraId = cameras[0].id;

                const rearCamera = cameras.find(camera =>

                    camera.label.toLowerCase().includes("back") ||
                    camera.label.toLowerCase().includes("rear") ||
                    camera.label.toLowerCase().includes("environment")

                );

                if (rearCamera) {

                    cameraId = rearCamera.id;

                }

                html5QrCode.start(

                    cameraId,

                    {

                        fps: 15,

                        qrbox: {

                            width: 280,

                            height: 280

                        },

                        aspectRatio: 1,

                        disableFlip: false,

                        experimentalFeatures: {

                            useBarCodeDetectorIfSupported: true

                        }

                    },

                    onScanSuccess

                );

            })

            .catch(error => {

                console.log(error);

                document.getElementById(
                    "scanStatus"
                ).innerText = "Unable to access camera.";

            });

    }

    /*
    |--------------------------------------------------------------------------
    | QR Detected
    |--------------------------------------------------------------------------
    */

    function onScanSuccess(

        decodedText

    ) {

        if (scanLocked) {

            return;

        }

        scanLocked = true;

        document.getElementById(

            "scanStatus"

        ).innerText = "QR detected. Recording attendance...";

        submitAttendance(

            decodedText

        );

    }

    /*
    |--------------------------------------------------------------------------
    | Send Attendance To Laravel
    |--------------------------------------------------------------------------
    */

    function submitAttendance(

        qrToken

    ) {

        fetch(

                "<?php echo e(route('admin.attendance.scan')); ?>",

                {

                    method: "POST",

                    headers: {

                        "Content-Type": "application/json",

                        "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"

                    },

                    body: JSON.stringify({

                        event_id: selectedEventId,

                        qr_token: qrToken

                    })

                }

            )

            .then(

                response => response.json()

            )

            .then(

                data => {

                    document.getElementById(

                        "scanStatus"

                    ).innerText = data.message;

                    document.getElementById(

                        "nextScanBtn"

                    ).classList.remove(

                        "hidden"

                    );

                }

            )

            .catch(

                error => {

                    document.getElementById(

                        "scanStatus"

                    ).innerText = "Scan failed.";

                }

            );

    }

    /*
    |--------------------------------------------------------------------------
    | Unlock Scanner For Next Scan
    |--------------------------------------------------------------------------
    */

    function resetScanner() {

        scanLocked = false;

        document.getElementById(

            "scanStatus"

        ).innerText = "Waiting for scan...";

        document.getElementById(

            "nextScanBtn"

        ).classList.add(

            "hidden"

        );

    }
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/events/partials/scan-modal.blade.php ENDPATH**/ ?>