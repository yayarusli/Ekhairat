<div class="text-center mb-4">
    <h2 class="text-2xl font-bold text-gray-800 mb-3">Maklumat Pembayaran</h2>
    <div class="w-16 h-1 bg-gray-300 mx-auto rounded-full mb-3"></div>
    <p class="text-gray-500 text-sm">Selesaikan proses pendaftaran dengan pembayaran</p>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <!-- Left Column -->
    <div class="space-y-5">
        <!-- Package Selection -->
        <div class="bg-white rounded-xl p-5 border border-gray-200">
            <div class="flex items-center mb-4">
                <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-box text-gray-600 text-sm"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">Pilih Pakej</h3>
                    <p class="text-gray-500 text-xs">Pilih pakej yang sesuai untuk keperluan anda</p>
                </div>
            </div>
            
            <div class="space-y-3">
                <!-- Pakej A -->
                <div class="relative">
                    <input type="radio" name="pakej" id="pakej_a" value="Basic" class="hidden" required>
                    <label for="pakej_a" class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer transition-all duration-200 hover:border-gray-400 hover:bg-gray-50 package-option">
                        <div class="flex items-center justify-center w-4 h-4 border-2 border-gray-400 rounded-full mr-3">
                            <div class="w-2 h-2 bg-gray-600 rounded-full hidden"></div>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-medium text-gray-800">Basic</span>
                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-medium">RM 99/bulan</span>
                            </div>
                            <p class="text-gray-600 text-xs">Termasuk semua ciri asas sistem khairat</p>
                        </div>
                    </label>
                </div>
                
                <!-- Pakej B -->
                <div class="relative">
                    <input type="radio" name="pakej" id="pakej_b" value="Premium" class="hidden" required>
                    <label for="pakej_b" class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer transition-all duration-200 hover:border-gray-400 hover:bg-gray-50 package-option">
                        <div class="flex items-center justify-center w-4 h-4 border-2 border-gray-400 rounded-full mr-3">
                            <div class="w-2 h-2 bg-gray-600 rounded-full hidden"></div>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-medium text-gray-800">Premium</span>
                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-medium">RM 149/bulan</span>
                            </div>
                            <p class="text-gray-600 text-xs">Termasuk ciri lanjutan dan sokongan teknikal</p>
                        </div>
                    </label>
                </div>
            </div>

            <small id="pakej-error" class="hidden text-red-500 text-xs mt-2 font-medium flex items-center">
                <i class="fas fa-exclamation-circle mr-1 text-xs"></i>
                Sila pilih pakej
            </small>
        </div>

        <!-- Bank Information -->
        <div class="bg-white rounded-xl p-5 border border-gray-200">
            <div class="flex items-center mb-4">
                <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-university text-gray-600 text-sm"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">Maklumat Akaun Bank</h3>
                    <p class="text-gray-500 text-xs">Untuk tujuan pembayaran automatik</p>
                </div>
            </div>

            <div class="space-y-4">
                <!-- Nama Pemegang Akaun -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama Pemegang Akaun *</label>
                    <input type="text" name="bank_holder_name" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-1 focus:ring-gray-400 focus:border-gray-400 transition-all duration-200"
                        placeholder="Nama seperti dalam kad bank">
                </div>

                <!-- Nombor Akaun -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">No. Akaun Bank *</label>
                    <input type="text" name="bank_account_no" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-1 focus:ring-gray-400 focus:border-gray-400 transition-all duration-200"
                        placeholder="Contoh: 1234567890">
                </div>

                <!-- Nama Bank -->
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama Bank *</label>
                    <select name="bank_name" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-1 focus:ring-gray-400 focus:border-gray-400 transition-all duration-200" required>
                        <option value="">-- Pilih Bank --</option>
                        <option value="Maybank">Maybank</option>
                        <option value="CIMB">CIMB Bank</option>
                        <option value="Bank Islam">Bank Islam</option>
                        <option value="RHB Bank">RHB Bank</option>
                        <option value="Public Bank">Public Bank</option>
                        <option value="Hong Leong Bank">Hong Leong Bank</option>
                        <option value="BSN">BSN</option>
                        <option value="Ambank">Ambank</option>
                        <option value="Affin Bank">Affin Bank</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="space-y-5">
        <!-- Terms & Conditions -->
        <div class="bg-white rounded-xl p-5 border border-gray-200">
            <div class="flex items-start">
                <div class="relative mt-0.5 mr-3">
                    <input type="checkbox" id="terms" name="terms" value="1" required 
                           class="h-4 w-4 text-gray-600 rounded focus:ring-gray-500 border-gray-300 opacity-0 absolute">
                    <div class="h-4 w-4 border-2 border-gray-400 rounded flex items-center justify-center transition-all duration-200">
                        <i class="fas fa-check text-white text-xs"></i>
                    </div>
                </div>
                <div class="flex-1">
                    <label for="terms" class="font-medium text-gray-800 text-sm block mb-2 cursor-pointer">
                        Terma & Syarat serta Akad Wakalah
                    </label>
                    <div class="bg-gray-50 rounded-lg p-3 border border-gray-200 mb-2">
                        <p class="text-gray-600 text-xs">
                            Saya bersetuju dengan semua terma dan syarat serta berakad untuk memberikan <span class="font-medium text-gray-700">wakalah sebanyak RM10 bagi setiap ahli yang didaftarkan</span>.
                        </p>
                    </div>
                    <a href="#" class="text-gray-600 hover:text-gray-800 text-xs font-medium inline-flex items-center transition-colors">
                        <i class="fas fa-file-alt mr-1 text-xs"></i>
                        Baca terma & syarat penuh
                    </a>
                    <small id="terms-error" class="hidden text-red-500 text-xs mt-1 font-medium flex items-center">
                        <i class="fas fa-exclamation-circle mr-1 text-xs"></i>
                        Sila setuju dengan terma & syarat
                    </small>
                </div>
            </div>
        </div>

        <!-- Summary Box -->
        <div class="bg-gray-800 rounded-xl p-5 text-white">
            <div class="flex items-center mb-3">
                <div class="w-8 h-8 bg-gray-700 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-receipt text-white text-sm"></i>
                </div>
                <h3 class="font-semibold text-sm">Ringkasan Pendaftaran</h3>
            </div>

            <!-- Free Trial Banner -->
            <div class="bg-green-500 rounded-lg p-3 mb-4 text-center">
                <div class="flex items-center justify-center mb-1">
                    <i class="fas fa-gift text-white mr-2 text-sm"></i>
                    <span class="font-bold text-white text-sm">PERCUMA 2 BULAN PERTAMA!</span>
                </div>
                <p class="text-green-100 text-xs">Tiada bayaran sehingga 1/3/2026</p>
            </div>

            <div class="space-y-2 text-sm">
                <div class="flex justify-between items-center pb-2 border-b border-gray-700">
                    <span class="text-gray-300">Pakej Dipilih:</span>
                    <span id="summary-package" class="font-medium">-</span>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-gray-700">
                    <span class="text-gray-300">Harga Bulanan:</span>
                    <span id="summary-amount" class="font-medium">RM 0.00</span>
                </div>
            </div>
            
             
            <!-- Help Text -->
            <p class="text-gray-400 text-xs text-center mt-3">
                <i class="fas fa-lock mr-1 text-xs"></i>
                Data dilindungi dan disimpan dengan selamat
            </p>
        </div>
    </div>
</div>

<!-- JavaScript untuk handle package selection -->
<script>
    // Validation untuk tab 3
    window.validateStep3 = function() {
        const packageSelected = document.querySelector('input[name="pakej"]:checked');
        const termsAccepted = document.getElementById('terms').checked;
        let isValid = true;

        // Reset errors
        document.getElementById('pakej-error').classList.add('hidden');
        document.getElementById('terms-error').classList.add('hidden');

        if (!packageSelected) {
            document.getElementById('pakej-error').classList.remove('hidden');
            isValid = false;
        }

        if (!termsAccepted) {
            document.getElementById('terms-error').classList.remove('hidden');
            isValid = false;
        }

        if (isValid) {
            // Show success message or proceed to next step
            alert('Pendaftaran berjaya! Sistem akan diaktifkan dalam masa 24 jam.');
        }

        return isValid;
    };

    // Package selection summary update
    document.addEventListener('DOMContentLoaded', function() {
        const packageOptions = document.querySelectorAll('input[name="pakej"]');
        const summaryPackage = document.getElementById('summary-package');
        const summaryAmount = document.getElementById('summary-amount');
        const termsCheckbox = document.getElementById('terms');

        // Custom checkbox behavior
        termsCheckbox.addEventListener('change', function() {
            const checkIcon = this.parentElement.querySelector('.fa-check');
            const borderBox = this.parentElement.querySelector('.border-gray-400');
            
            if (this.checked) {
                borderBox.classList.add('bg-gray-600', 'border-gray-600');
                checkIcon.classList.remove('text-white');
            } else {
                borderBox.classList.remove('bg-gray-600', 'border-gray-600');
                checkIcon.classList.add('text-white');
            }
        });

        packageOptions.forEach(option => {
            option.addEventListener('change', function() {
                if (this.checked) {
                    const packageLabel = this.nextElementSibling.querySelector('.font-medium').textContent;
                    const packagePrice = this.nextElementSibling.querySelector('.bg-gray-100').textContent;
                    
                    summaryPackage.textContent = packageLabel;
                    summaryAmount.textContent = packagePrice;
                    
                    // Remove all active classes
                    document.querySelectorAll('.package-option').forEach(opt => {
                        opt.classList.remove('border-gray-500', 'bg-gray-100');
                        const radioCircle = opt.querySelector('.w-2');
                        if (radioCircle) radioCircle.classList.add('hidden');
                    });
                    
                    // Add active class to selected
                    this.nextElementSibling.classList.add('border-gray-500', 'bg-gray-100');
                    const selectedRadioCircle = this.nextElementSibling.querySelector('.w-2');
                    if (selectedRadioCircle) selectedRadioCircle.classList.remove('hidden');
                }
            });
        });
    });
</script>

<style>
.package-option.active {
    border-color: #6b7280;
    background-color: #f9fafb;
}

/* Custom checkbox styling */
input[type="checkbox"]:checked + div {
    background-color: #4b5563;
    border-color: #4b5563;
}

input[type="checkbox"]:checked + div .fa-check {
    color: white;
}
</style>