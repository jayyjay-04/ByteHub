<div id="imagePreviewModal" class="hidden fixed inset-0 bg-black/80 z-[60] flex items-center justify-center p-4">

    <!-- CLOSE BUTTON -->
    <button onclick="closeImagePreview()"
        class="absolute top-5 right-6 text-white text-4xl leading-none hover:opacity-80 z-[70]">
        ×
    </button>

    <!-- IMAGE PREVIEW -->
    <div id="previewImageContainer" class="hidden max-w-[90vw] max-h-[90vh] flex items-center justify-center">

        <img id="previewImage" src="" class="max-w-full max-h-[90vh] rounded-xl shadow-2xl object-contain">
    </div>

    <!-- PDF PREVIEW -->
    <div id="previewPdfContainer" class="hidden w-[90vw] h-[90vh] max-w-6xl">

        <iframe id="previewPdf" src="" class="w-full h-full rounded-xl shadow-2xl bg-white"
            title="Document Preview">
        </iframe>

    </div>

</div>

<script>
    function openImagePreview(source = null) {

        const previewModal = document.getElementById('imagePreviewModal');

        const imageContainer = document.getElementById('previewImageContainer');
        const imagePreview = document.getElementById('previewImage');

        const pdfContainer = document.getElementById('previewPdfContainer');
        const pdfPreview = document.getElementById('previewPdf');

        // If no source was supplied, use the payment receipt
        if (!source) {
            source = document.getElementById('modalProof').src;
        }

        if (!source) {
            return;
        }

        // Reset both previews
        imageContainer.classList.add('hidden');
        pdfContainer.classList.add('hidden');

        imagePreview.src = '';
        pdfPreview.src = '';

        // Determine whether the file is a PDF
        const cleanSource = source.split('?')[0].toLowerCase();
        const isPdf = cleanSource.endsWith('.pdf');

        if (isPdf) {

            // PDF
            pdfPreview.src = source;
            pdfContainer.classList.remove('hidden');

        } else {

            // Image
            imagePreview.src = source;
            imageContainer.classList.remove('hidden');

        }

        previewModal.classList.remove('hidden');
    }


    function closeImagePreview() {

        const previewModal = document.getElementById('imagePreviewModal');

        const imagePreview = document.getElementById('previewImage');
        const pdfPreview = document.getElementById('previewPdf');

        previewModal.classList.add('hidden');

        // Clear sources when closing
        imagePreview.src = '';
        pdfPreview.src = '';
    }


    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {
            closeImagePreview();
        }

    });
</script>
