<!-- Tab 2 -->
<div id="tab2" class="hidden">
    <div class="text-center mb-10">
        <h2 class="text-3xl font-bold text-gray-800 mb-3">Dokumen Diperlukan</h2>
        <div class="w-24 h-1 bg-yellow-400 mx-auto rounded-full"></div>
        <p class="text-gray-600 mt-4">Sila muat naik semua dokumen yang diperlukan</p>
    </div>
    <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
        <div class="grid gap-5">
            <!-- Document Rows -->
            <div class="bg-white rounded-xl p-6 border border-gray-300 hover:border-yellow-400 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-5">
                        <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center border border-yellow-200">
                            <i class="fas fa-file-invoice text-yellow-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg">Slip Akaun Bank</h3>
                            <p class="text-gray-600">Slip pengesahan nombor akaun bank masjid/surau</p>
                        </div>
                    </div>
                    <input type="file" id="doc-slip" class="file:bg-yellow-500 file:text-gray-900 file:border-0 file:rounded-lg file:px-4 file:py-3 file:font-semibold file:cursor-pointer hover:file:bg-yellow-600 transition-colors duration-300">
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-gray-300 hover:border-yellow-400 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-5">
                        <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center border border-yellow-200">
                            <i class="fas fa-file-contract text-yellow-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg">Penyata Akaun (3 bulan)</h3>
                            <p class="text-gray-600">Penyata bank 3 bulan terakhir</p>
                        </div>
                    </div>
                    <input type="file" id="doc-penyata" class="file:bg-yellow-500 file:text-gray-900 file:border-0 file:rounded-lg file:px-4 file:py-3 file:font-semibold file:cursor-pointer hover:file:bg-yellow-600 transition-colors duration-300">
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-gray-300 hover:border-yellow-400 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-5">
                        <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center border border-yellow-200">
                            <i class="fas fa-file-invoice-dollar text-yellow-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg">Bil Utiliti (Api/Air)</h3>
                            <p class="text-gray-600">Bil utiliti atas nama masjid/surau</p>
                        </div>
                    </div>
                    <input type="file" id="doc-bil" class="file:bg-yellow-500 file:text-gray-900 file:border-0 file:rounded-lg file:px-4 file:py-3 file:font-semibold file:cursor-pointer hover:file:bg-yellow-600 transition-colors duration-300">
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-gray-300 hover:border-yellow-400 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-5">
                        <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center border border-yellow-200">
                            <i class="fas fa-id-card text-yellow-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg">Salinan IC Pendaftar</h3>
                            <p class="text-gray-600">Sila sertakan gambar seperti contoh format di bawah</p>
                        </div>
                    </div>
                    <input type="file" id="doc-ic" class="file:bg-yellow-500 file:text-gray-900 file:border-0 file:rounded-lg file:px-4 file:py-3 file:font-semibold file:cursor-pointer hover:file:bg-yellow-600 transition-colors duration-300">
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-gray-300 hover:border-yellow-400 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-5">
                        <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center border border-yellow-200">
                            <i class="fas fa-scroll text-yellow-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg">Surat Pelantikan</h3>
                            <p class="text-gray-600">Surat perlantikan jawatankuasa masjid (AJK terkini)</p>
                        </div>
                    </div>
                    <input type="file" id="doc-surat" class="file:bg-yellow-500 file:text-gray-900 file:border-0 file:rounded-lg file:px-4 file:py-3 file:font-semibold file:cursor-pointer hover:file:bg-yellow-600 transition-colors duration-300">
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-gray-300 hover:border-yellow-400 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-5">
                        <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center border border-yellow-200">
                            <i class="fas fa-qrcode text-yellow-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg">Gambar QR Code</h3>
                            <p class="text-gray-600">Muat naik gambar QR code rasmi masjid/surau</p>
                        </div>
                    </div>
                    <input type="file" id="doc-qr" accept="image/*" class="file:bg-yellow-500 file:text-gray-900 file:border-0 file:rounded-lg file:px-4 file:py-3 file:font-semibold file:cursor-pointer hover:file:bg-yellow-600 transition-colors duration-300">
                </div>
            </div>
        </div>

        <div class="flex justify-between mt-10">
            <button onclick="prevTab(1)" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-8 rounded-xl transition-all duration-300 flex items-center group">
                <i class="fas fa-arrow-left mr-3 group-hover:-translate-x-1 transition-transform duration-300"></i>
                Kembali
            </button>
            <button onclick="nextTab(3)" class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 flex items-center group">
                Teruskan ke Pembayaran
                <i class="fas fa-arrow-right ml-3 group-hover:translate-x-1 transition-transform duration-300"></i>
            </button>
        </div>
    </div>
</div>

<script>
    function nextTab(step) {
        // Sembunyikan semua tab
        document.querySelectorAll('[id^="tab"]').forEach(tab => tab.classList.add("hidden"));
        
        // Paparkan tab semasa
        const activeTab = document.getElementById("tab" + step);
        if (activeTab) activeTab.classList.remove("hidden");
        
        // Update progress bar warna / style
        document.querySelectorAll(".step").forEach((s, i) => {
            s.classList.toggle("bg-yellow-500", i < step);
            s.classList.toggle("border-yellow-400", i >= step);
        });
    }

    function prevTab(step) {
        nextTab(step);
    }
</script>