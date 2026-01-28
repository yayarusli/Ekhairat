<div class="bg-white border border-gray-200 rounded-2xl p-6 space-y-6">

    <h3 class="text-base font-semibold text-gray-800 flex items-center gap-2">
        <i class="fas fa-file-invoice text-gray-500"></i>
        Ringkasan Pembayaran
    </h3>

    <div class="space-y-3 text-sm">

        <!-- Yuran Tahunan -->
        <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-sm border p-6 space-y-6">

    <!-- Instruction -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-sm text-blue-800">
        <strong>Perhatian:</strong><br>
        Sila buat pemindahan wang ke akaun di bawah terlebih dahulu.
        Selepas pembayaran berjaya, muat naik resit pembayaran sebelum menekan butang <b>Hantar</b>.
        Permohonan hanya akan diproses selepas resit diterima.
    </div>

    <!-- Payment Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- QR & Bank Info -->
        <div class="flex gap-4 items-start">
    <!-- QR Image -->
    <img src="{{ asset('images/qr.jpeg') }}"
         alt="QR Bayaran"
         class="w-40 h-40 object-contain rounded-xl border cursor-pointer hover:scale-105 transition"
         onclick="openZoom(this)">

    <div class="space-y-3">
        <div>
            <p class="text-xs text-gray-500">Nombor Akaun</p>
            <p class="font-semibold text-gray-800 tracking-wide">1230 3202 32</p>
        </div>
        <div>
            <p class="text-xs text-gray-500">Nama Akaun</p>
            <p class="font-semibold text-gray-800">Dasar Jati Sdn Bhd</p>
        </div>
    </div>
</div>


<!-- Modal Zoom -->
<div id="zoomModal" 
     class="fixed inset-0 bg-black bg-opacity-70 hidden z-50 flex items-center justify-center p-4">
    
    <!-- Close Button -->
    <button class="absolute top-4 right-5 text-white text-3xl font-bold hover:text-gray-300" 
            onclick="closeZoom()">&times;</button>
    
    <!-- Zoomed Image -->
    <img id="zoomImage" 
         class="max-w-full max-h-full rounded-xl shadow-lg object-contain">
</div>


        <!-- Amount Breakdown -->
        <div class="bg-gray-50 rounded-xl p-4 space-y-3 text-sm">

            <div class="flex justify-between">
                <span class="text-gray-500">Yuran Pendaftaran</span>
                <span id="yuran_pendaftaran" class="font-medium">RM 0.00</span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">Bayaran Tahunan</span>
                <span id="bayaran_tahunan" class="font-medium">RM 0.00</span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">Wakalah</span>
                <span id="wakalah_sistem" class="font-medium">RM 0.00</span>
            </div>

            <div class="border-t pt-3 flex justify-between text-base font-semibold">
                <span>Jumlah Pembayaran</span>
                <span id="jumlah_bayaran" class="text-djariah-600">RM 0.00</span>
            </div>

        </div>

    </div>

    <!-- Upload Receipt -->
    <div class="space-y-3">
        <label class="block text-sm font-medium text-gray-700">
            Muat Naik Resit Pembayaran
        </label>

        <input type="file"
               name="resit_file"
               accept="image/*,application/pdf"
               onchange="previewReceipt(event)"
               class="block w-full text-sm file:mr-4 file:py-2 file:px-4
                      file:rounded-lg file:border-0
                      file:bg-djariah-600 file:text-white
                      hover:file:bg-djariah-700">

        <!-- Preview -->
        <div id="receiptPreview" class="hidden mt-4">
            <p class="text-xs text-gray-500 mb-2">Preview Resit:</p>
            <img id="receiptImage"
                 class="w-48 rounded-xl border shadow-sm">
        </div>
    </div>

</div>



        <hr class="border-gray-100">

     

    <p class="text-xs text-gray-400">
        Jumlah bayaran akan dikira secara automatik selepas masjid dipilih.
    </p>

</div>

<script>
function previewReceipt(event) {
    const file = event.target.files[0];
    if (!file) return;

    const preview = document.getElementById('receiptPreview');
    const img = document.getElementById('receiptImage');

    if (file.type.startsWith('image/')) {
        img.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    } else {
        preview.classList.add('hidden');
    }
}
</script>

<script>
function openZoom(img) {
    const modal = document.getElementById('zoomModal');
    const zoomImg = document.getElementById('zoomImage');
    zoomImg.src = img.src;
    modal.classList.remove('hidden');
}

function closeZoom() {
    document.getElementById('zoomModal').classList.add('hidden');
}

// Close modal on click outside image
document.getElementById('zoomModal').addEventListener('click', function(e) {
    if(e.target.id === 'zoomModal') {
        closeZoom();
    }
});
</script>

