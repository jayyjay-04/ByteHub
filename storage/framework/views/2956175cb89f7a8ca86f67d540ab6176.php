<div id="imagePreviewModal" class="hidden fixed inset-0 bg-black/80 z-[60] flex items-center justify-center p-4">

    <!-- CLOSE BUTTON -->

    <button onclick="closeImagePreview()"
        class="absolute top-5 right-6 text-white text-4xl leading-none hover:opacity-80">

        ×

    </button>


    <!-- IMAGE -->

    <div class="max-w-[90vw] max-h-[90vh] flex items-center justify-center">

        <img id="previewImage" src="" class="max-w-full max-h-[90vh] rounded-xl shadow-2xl object-contain">

    </div>

</div>


<script>
    function openImagePreview() {

        const image = document
            .getElementById('modalProof')
            .src;


        document
            .getElementById('previewImage')
            .src = image;


        document
            .getElementById('imagePreviewModal')
            .classList.remove('hidden');

    }


    function closeImagePreview() {

        document
            .getElementById('imagePreviewModal')
            .classList.add('hidden');

    }


    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            closeImagePreview();

        }

    });
</script>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/admin/fees/modals/image-preview-modal.blade.php ENDPATH**/ ?>