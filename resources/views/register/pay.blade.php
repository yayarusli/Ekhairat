<!-- Tab 3 -->
<div id="tab3" class="hidden">
    <div class="text-center mb-10">
        <h2 class="text-3xl font-bold text-gray-800 mb-3">Maklumat Pembayaran</h2>
        <div class="w-24 h-1 bg-yellow-400 mx-auto rounded-full"></div>
        <p class="text-gray-600 mt-4">Selesaikan proses pendaftaran dengan pembayaran</p>
    </div>

    <div class="grid lg:grid-cols-2 gap-8">
        <!-- Left Column -->
        <div class="space-y-6">
            <!-- Package Selection -->
            <div class="bg-gray-50 rounded-2xl p-1">
                <div class="bg-white rounded-2xl p-6">
                    <label class="block mb-3 font-semibold text-gray-700">
                        <i class="fas fa-box text-yellow-500 mr-2"></i>
                        Pilih Pakej
                    </label>
                    <select id="package-select" class="w-full bg-white border border-gray-300 rounded-xl p-4 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all duration-300">
                        <option value="">-- Sila pilih pakej --</option>
                        <option value="basic">Pakej BASIC - RM99/ Bulan</option>
                        <option value="premium">Pakej MEGA PREMIUM - RM199/ Bulan</option>
                    </select>

                    <!-- Price Breakdown -->
                    <div id="price-breakdown" class="hidden bg-yellow-50 rounded-xl p-4 border border-yellow-200 mt-5">
                        <div class="space-y-3">
                            <div class="flex justify-between items-center pb-2 border-b border-yellow-200">
                                <span class="text-gray-700">Harga Pakej:</span>
                                <span id="package-base-price" class="font-medium text-gray-900">RM0.00</span>
                            </div>
                            <div class="flex justify-between items-center pb-2 border-b border-yellow-200">
                                <span class="text-gray-700">Caj Pendaftaran Akaun:</span>
                                <span id="service-charge" class="font-medium text-gray-900">RM0.00</span>
                            </div>
                            <div class="flex justify-between items-center pt-2">
                                <span class="text-gray-700 font-bold text-lg">Jumlah Bayaran:</span>
                                <span id="package-total-price" class="text-2xl font-bold text-gray-900">RM0.00</span>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mt-3" id="free-info"></p>
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="bg-gray-50 rounded-2xl p-1">
                <div class="bg-white rounded-2xl p-6">
                    <label class="block mb-3 font-semibold text-gray-700">
                        <i class="fas fa-credit-card text-yellow-500 mr-2"></i>
                        Kaedah Pembayaran
                    </label>
                    <div class="flex items-center mb-4">
                        <input type="radio" id="toyyibpay" name="payment-method" value="toyyibpay" checked class="mr-3 h-5 w-5 text-yellow-500 focus:ring-yellow-500 border-gray-300">
                        <label for="toyyibpay" class="font-semibold text-gray-800 text-lg">ToyyibPay</label>
                    </div>

                    <div id="toyyibpay-details" class="bg-gray-50 rounded-xl p-5 border border-gray-200 space-y-4">
                        <div class="text-center">
                            <i class="fas fa-shield-alt text-4xl text-green-500 mb-3"></i>
                            <p class="text-gray-700 font-medium">Pembayaran Selamat dengan ToyyibPay</p>
                            <p class="text-gray-600 text-sm mt-2">
                                Anda akan diarahkan ke platform pembayaran selamat ToyyibPay untuk menyelesaikan transaksi.
                            </p>
                        </div>
                    </div>

                    <div class="bg-yellow-100 rounded-xl p-4 border border-yellow-300 mt-4">
                        <p class="text-sm text-yellow-800 flex items-center">
                            <i class="fas fa-exclamation-circle mr-3 text-lg"></i>
                            Sila pastikan pakej telah dipilih sebelum meneruskan pembayaran
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-6">
            <!-- Terms & Conditions -->
            <div class="bg-gray-50 rounded-2xl p-1">
                <div class="bg-white rounded-2xl p-6">
                    <div class="flex items-start">
                        <input type="checkbox" id="terms" class="mt-1 mr-4 h-6 w-6 text-yellow-500 rounded focus:ring-yellow-500 border-gray-300">
                        <div>
                            <label for="terms" class="font-bold text-gray-800 text-lg">
                                Saya bersetuju dengan Terma & Syarat serta Akad Wakalah
                            </label>
                            <p class="text-gray-600 mt-3">
                                Saya dengan ini bersetuju dengan semua terma dan syarat yang telah ditetapkan serta berakad untuk memberikan <span class="font-semibold">wakalah sebanyak RM10 bagi setiap ahli yang didaftarkan</span>.
                            </p>
                            <small id="terms-error" class="hidden text-red-500 text-sm mt-2 font-medium">
                                Anda perlu setuju dengan Terma & Syarat serta Akad Wakalah sebelum meneruskan.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Buttons - Moved outside the grid -->
    <div class="flex justify-between mt-12">
        <button onclick="prevTab(2)" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-4 px-10 rounded-2xl shadow-md hover:shadow-lg transition-all duration-300 flex items-center group">
            <i class="fas fa-arrow-left mr-3 group-hover:-translate-x-1 transition-transform duration-300"></i>
            Kembali
        </button>
        <button onclick="submitForm()" class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-4 px-10 rounded-2xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 flex items-center group">
            <i class="fas fa-paper-plane mr-3"></i>
            Teruskan ke ToyyibPay
        </button>
    </div>
</div>

<script>
    // Package selection and price breakdown
    document.getElementById('package-select').addEventListener('change', function () {
        const priceBreakdown = document.getElementById('price-breakdown');
        const packageBasePrice = document.getElementById('package-base-price');
        const serviceCharge = document.getElementById('service-charge');
        const packageTotalPrice = document.getElementById('package-total-price');
        const freeInfo = document.getElementById('free-info');

        const basePrices = {
            basic: 99.0,
            premium: 199.0,
        };

        // Caj pendaftaran tetap (contoh)
        const registrationFee = 199.0;

        if (this.value && basePrices[this.value]) {
            const basePrice = basePrices[this.value];

            // Update paparan harga
            packageBasePrice.textContent = `RM${basePrice.toFixed(2)} (Percuma 2 Bulan Pertama)`;
            serviceCharge.textContent = `RM${registrationFee.toFixed(2)}`;
            packageTotalPrice.textContent = `RM${registrationFee.toFixed(2)}`;
            freeInfo.textContent = '* Harga pakej adalah percuma untuk dua bulan pertama. Jumlah bayaran sekarang hanyalah caj pendaftaran akaun.';

            priceBreakdown.classList.remove('hidden');
        } else {
            priceBreakdown.classList.add('hidden');
        }
    });
</script>