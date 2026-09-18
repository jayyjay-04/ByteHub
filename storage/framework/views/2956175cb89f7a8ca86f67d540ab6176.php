<div id="imagePreviewModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center bg-black/80 p-4">

    <!-- CLOSE BUTTON -->

    <button type="button" onclick="closeImagePreview()"
        class="absolute top-5 right-6 z-[70] text-4xl leading-none text-white hover:opacity-80">

        ×

    </button>


    <!-- IMAGE PREVIEW -->

    <div class="flex max-h-[90vh] max-w-[90vw] items-center justify-center">

        <img id="previewImage" src="" class="max-h-[90vh] max-w-full rounded-xl object-contain shadow-2xl"
            alt="Payment Proof Preview">

    </div>

</div>


<script>
    function openImagePreview(source = null) {

        /*
        |--------------------------------------------------------------------------
        | Get Image Source
        |--------------------------------------------------------------------------
        */

        if (!source) {

            source = document
                .getElementById('modalProof')
                .src;

        }


        if (!source) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Set Preview Image
        |--------------------------------------------------------------------------
        */

        document
            .getElementById('previewImage')
            .src = source;


        /*
        |--------------------------------------------------------------------------
        | Open Preview Modal
        |--------------------------------------------------------------------------
        */

        document
            .getElementById('imagePreviewModal')
            .classList.remove('hidden');

    }


    function closeImagePreview() {

        const previewModal =
            document.getElementById('imagePreviewModal');

        const previewImage =
            document.getElementById('previewImage');


        previewModal.classList.add('hidden');

        previewImage.src = '';

    }


    /*
    |--------------------------------------------------------------------------
    | ESCAPE KEY
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            closeImagePreview();

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/fees/modals/image-preview-modal.blade.php ENDPATH**/ ?>