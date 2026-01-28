<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran AJK - Sistem Khairat Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <!-- Header Section -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-sm shadow-sm border-b border-gray-200">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-3">
                <div class="flex items-center justify-between w-full">
                    <!-- Back Button -->
                    <a href="/" class="flex items-center space-x-2 bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-lg transition-all duration-200 group" title="Kembali ke Laman Utama">
                        <i class="fas fa-arrow-left text-gray-600 group-hover:text-gray-800 transition-colors duration-200"></i>
                        <span class="text-sm text-gray-700 group-hover:text-gray-900">Kembali ke Laman Utama</span>
                    </a>
                    <!-- Logo Tengah -->
                    <div class="flex items-center space-x-3 absolute left-1/2 transform -translate-x-1/2">
                        <img src="{{ asset('images/logos.png') }}" alt="Logo DJariah" class="h-11 w-auto">
                        <div>
                            <h1 class="text-lg font-bold text-gray-900">DJariah</h1>
                            <p class="text-xs text-gray-600">eKhairat System</p>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <div class="py-4">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Mobile Back Button -->
            <div class="md:hidden mb-3">
                <a href="/" class="inline-flex items-center text-gray-600 hover:text-gray-800 font-medium transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Laman Utama
                </a>
            </div>

            <!-- Main Card -->
            <div class="max-w-screen-2xl mx-auto">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <!-- Progress Bar -->
                    <div class="bg-gradient-to-r from-gray-800 to-gray-900 px-6 py-4">
                        <div class="flex items-center justify-between max-w-2xl mx-auto">
                            <!-- Step 1 -->
                            <div class="flex flex-col items-center">
                                <div id="step1" class="w-10 h-10 flex items-center justify-center rounded-full bg-white text-gray-800 font-bold text-sm shadow-sm border border-gray-300 step-indicator active">
                                    <i class="fas fa-user-edit text-xs"></i>
                                </div>
                                <span class="text-white font-medium mt-1 text-xs bg-gray-700/50 px-2 py-1 rounded">Maklumat Institusi</span>
                            </div>
                            
                            <!-- Progress Line 1 -->
                            <div id="progressLine1" class="flex-1 h-1 bg-gray-600 mx-2 rounded-full"></div>
                            
                            <!-- Step 2 -->
                            <div class="flex flex-col items-center">
                                <div id="step2" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-600 text-gray-300 font-bold text-sm border border-gray-500 step-indicator">
                                    <i class="fas fa-folder-open text-xs"></i>
                                </div>
                                <span class="text-gray-300 font-medium mt-1 text-xs">Dokumen</span>
                            </div>
                            
                            <!-- Progress Line 2 -->
                            <div id="progressLine2" class="flex-1 h-1 bg-gray-600 mx-2 rounded-full"></div>
                            
                            <!-- Step 3 -->
                            <div class="flex flex-col items-center">
                                <div id="step3" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-600 text-gray-300 font-bold text-sm border border-gray-500 step-indicator">
                                    <i class="fas fa-credit-card text-xs"></i>
                                </div>
                                <span class="text-gray-300 font-medium mt-1 text-xs">Pembayaran</span>
                            </div>
                        </div>
                    </div>

                    <!-- Form -->
                    <form id="complete-form" action="{{ route('ajk.complete') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Tab 1 - Professional Admin Panel Style -->
                        <div id="tab1" class="p-4">
                            <div class="text-center mb-4"> <!-- Changed from mb-6 to mb-4 -->
                                <h2 class="text-2xl font-bold text-gray-800 mb-1">Maklumat Pendaftaran</h2> <!-- Changed from mb-2 to mb-1 -->
                                <div class="w-16 h-1 bg-gray-400 mx-auto rounded-full mb-2"></div>
                                <p class="text-gray-600 text-sm">Sila lengkapkan maklumat institusi anda</p>
                            </div>
                            <!-- <div class="text-center mb-6">
                                <h2 class="text-xl font-semibold text-gray-800 mb-2">Maklumat Pendaftaran</h2>
                                <div class="w-16 h-0.5 bg-gray-300 mx-auto"></div>
                                <p class="text-gray-600 mt-2 text-sm">Sila lengkapkan maklumat peribadi dan masjid anda</p>
                            </div> -->

                            <!-- Form Grid - Professional Layout -->
                            <div class="grid lg:grid-cols-2 gap-5">
                                <!-- Left Column -->
                                <div class="space-y-4">
                                    <!-- Personal Information Section -->
                                    <div class="border border-gray-200 rounded-lg bg-white">
                                        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                                            <h3 class="text-sm font-semibold text-gray-700 flex items-center">
                                                <!-- <i class="fas fa-user-circle text-gray-500 mr-2 text-xs"></i> -->
                                                 <i class="fas fa-mosque text-gray-500 mr-2 text-xs"></i>
                                                Maklumat Masjid
                                            </h3>
                                        </div>
                                        <div class="p-4 space-y-4">
                                            <!-- Row 1: Negeri, No Telefon, No IC -->
                                            <div class="grid grid-cols-2 gap-3">
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-600 mb-1">Negeri</label>
                                                    <select name="negeri" id="negeri" required class="w-full border border-gray-300 rounded px-3 py-3 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                                        <option value="">-- Pilih --</option>
                                                        <option>Perlis</option><option>Kedah</option><option>Pulau Pinang</option>
                                                        <option>Perak</option><option>Selangor</option><option>Negeri Sembilan</option>
                                                        <option>Melaka</option><option>Johor</option><option>Pahang</option>
                                                        <option>Terengganu</option><option>Kelantan</option><option>WP Kuala Lumpur</option>
                                                        <option>WP Putrajaya</option><option>WP Labuan</option><option>Sarawak</option><option>Sabah</option>
                                                    </select>
                                                </div>
                                                
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-600 mb-1">Jenis</label>
                                                    <select name="type" id="type" required class="w-full border border-gray-300 rounded px-3 py-3 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                                            <option value="">-- Pilih --</option>
                                                            <option>Surau</option><option>Masjid</option>
                                                        </select>
                                                </div>
                                                <!-- <div>
                                                    <label class="block text-xs font-medium text-gray-600 mb-1">No IC</label>
                                                    <input type="text" name="ic" id="ic" maxlength="12" class="w-full border border-gray-300 rounded px-3 py-3 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="123456789012">
                                                </div> -->
                                            </div>

                                            <!-- Row 2: Kariah -->
                                        <div class="grid grid-cols-1 gap-2">
                                            <div>
                                                <label class="block text-xs font-medium text-gray-600 mb-1">Kariah</label>
                                                <input type="text" name="kariah" id="kariah" class="w-full border border-gray-300 rounded px-3 py-3 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Masukkan kariah" required>
                                            </div>
                                        </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-600 mb-1">Alamat Baris 1</label>
                                                <input type="text" name="alamat" id="alamat" class="w-full border border-gray-300 rounded px-3 py-3 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Masukkan alamat">
                                            </div>

                                            <div>
                                                <label class="block text-xs font-medium text-gray-600 mb-1">Alamat Baris 2</label>
                                                <input type="text" name="alamat2" id="alamat2" class="w-full border border-gray-300 rounded px-3 py-3 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Masukkan alamat baris kedua (jika ada)">
                                            </div>

                                            <div class="grid grid-cols-2 gap-3">
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-600 mb-1">Poskod</label>
                                                    <input type="text" name="poskod" id="poskod" class="w-full border border-gray-300 rounded px-3 py-3 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="09600">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-600 mb-1">Bandar</label>
                                                    <input type="text" name="bandar" id="bandar" class="w-full border border-gray-300 rounded px-3 py-3 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Masukkan bandar">
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-600 mb-1">Nama Masjid/Surau</label>
                                                <input type="text" name="nama_masjid" id="nama_masjid" required class="w-full border border-gray-300 rounded px-3 py-3 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Nama Masjid/Surau anda">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="space-y-4">

                                    <!-- Account Information Section -->
                                    <div class="border border-gray-200 rounded-lg bg-white">
                                        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                                            <h3 class="text-sm font-semibold text-gray-700 flex items-center">
                                                <i class="fas fa-key text-gray-500 mr-2 text-xs"></i>
                                                Maklumat Akaun
                                            </h3>
                                        </div>
                                        <div class="p-4 space-y-4">
                                            <div>
                                                <label class="block text-xs font-medium text-gray-600 mb-1">Alamat E-mel</label>
                                                <input type="email" name="email" id="email" required class="w-full border border-gray-300 rounded px-3 py-3 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="nama@contoh.com">
                                            </div>

                                            <div class="grid grid-cols-2 gap-3">
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-600 mb-1">Kata Laluan</label>
                                                    <input type="password" name="password" id="password" required class="w-full border border-gray-300 rounded px-3 py-3 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Masukkan kata laluan">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-600 mb-1">Sahkan Kata Laluan</label>
                                                    <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full border border-gray-300 rounded px-3 py-3 text-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Sahkan kata laluan">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Info Box -->
                                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                        <div class="flex items-start">
                                            <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-2 text-xs"></i>
                                            <div>
                                                <h4 class="font-medium text-blue-800 text-xs mb-1">Maklumat Penting</h4>
                                                <p class="text-blue-700 text-xs">Pastikan semua maklumat yang dimasukkan adalah tepat dan lengkap sebelum meneruskan.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Next Button -->
                            <div class="flex justify-center mt-6 pt-4 border-t border-gray-200">
                                <button type="button" onclick="nextTab(2)" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-6 rounded-lg shadow-sm hover:shadow transition-all duration-200 text-sm">
                                    Seterusnya ke Dokumen
                                </button>
                            </div>
                        </div>

                <!-- Tab 2 -->
                 <div id="tab2" class="hidden p-4">
                    
                   @include('register.docs')

                        <div class="flex justify-between mt-10">
                            <button type="button" onclick="prevTab(1)" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-8 rounded-xl transition-all duration-300 flex items-center group">
                                <i class="fas fa-arrow-left mr-3 group-hover:-translate-x-1 transition-transform duration-300"></i>
                                Kembali
                            </button>
                            <button type="button" onclick="nextTab(3)" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-6 rounded-lg shadow-sm hover:shadow transition-all duration-200 text-sm">
                                Seterusnya
                                <i class="fas fa-arrow-right ml-3 group-hover:translate-x-1 transition-transform duration-300"></i>
                            </button>
                        </div>
                    </div>
                </div>
              
                <!-- Tab 3 -->
                <div id="tab3" class="hidden p-4">
                    @include('register.pay')

                <div class="flex justify-between mt-12">
                    <button type="button" onclick="prevTab(2)" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-4 px-10 rounded-2xl shadow-md hover:shadow-lg transition-all duration-300 flex items-center group">
                        <i class="fas fa-arrow-left mr-3 group-hover:-translate-x-1 transition-transform duration-300"></i>
                        Kembali
                    </button>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-6 rounded-lg shadow-sm hover:shadow transition-all duration-200 text-sm">
                         Hantar Pendaftaran
                    </button>

                </div>
            </form>
         </div>
        </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

    let currentTab = 1;

    // SweetAlert2 untuk session messages
   document.addEventListener('DOMContentLoaded', function () {
    // ✅ Cek kalau session success/error memang dihantar
    @if (session('success'))
        setTimeout(() => {
            Swal.fire({
                icon: 'success',
                title: 'Berjaya!',
                text: "{{ trim(preg_replace('/\s+/', ' ', session('success'))) }}",
                confirmButtonText: 'OK',
                confirmButtonColor: '#f59e0b',
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then(() => {
                // Redirect ke public selepas OK ditekan
                window.location.href = "{{ url('/checkstatus') }}";
            });
        }, 500);
    @endif

    @if (session('error'))
        setTimeout(() => {
            Swal.fire({
                icon: 'error',
                title: 'Peringatan',
                text: "{{ trim(preg_replace('/\s+/', ' ', session('error'))) }}",
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc2626',
            });
        }, 500);
    @endif

        // File input handling
        const fileInputs = document.querySelectorAll('.file-input-custom');
        fileInputs.forEach(input => {
            input.addEventListener('change', function() {
                const fileName = this.files[0] ? this.files[0].name : 'Tiada fail dipilih';
                const fileInputId = this.getAttribute('data-file-input');
                const fileNameElement = document.getElementById(`${fileInputId}-name`);
                if (fileNameElement) {
                    fileNameElement.textContent = fileName;
                }
            });
        });
    });

    function nextTab(step) {
        if (!validateStep(currentTab)) {
            return;
        }

        document.getElementById(`tab${currentTab}`).classList.add("hidden");
        document.getElementById(`tab${step}`).classList.remove("hidden");
        updateStepIndicator(step);
        currentTab = step;
        window.scrollTo({top:0,behavior:"smooth"});
    }

    function prevTab(step) {
        document.getElementById(`tab${currentTab}`).classList.add("hidden");
        document.getElementById(`tab${step}`).classList.remove("hidden");

        // Update step indicators
        document.getElementById(`step${currentTab}`).classList.remove("active", "bg-white", "text-gray-800", "border-yellow-400");
        document.getElementById(`step${currentTab}`).classList.add("bg-white/20", "text-white", "border-white/40");

        if (currentTab > 1) {
            document.getElementById(`progressLine${currentTab-1}`).classList.remove("active", "bg-white");
            document.getElementById(`progressLine${currentTab-1}`).classList.add("bg-white/40");
        }

        currentTab = step;
        window.scrollTo({top:0,behavior:"smooth"});
    }

    
    function updateStepIndicator(step) {
        // Reset all steps
        for (let i = 1; i <= 3; i++) {
            const stepEl = document.getElementById(`step${i}`);
            const progressEl = document.getElementById(`progressLine${i-1}`);
            
            if (i <= step) {
                stepEl.classList.add("active", "bg-white", "text-gray-800", "border-yellow-400");
                stepEl.classList.remove("bg-white/20", "text-white", "border-white/40");
                if (progressEl) {
                    progressEl.classList.add("active", "bg-white");
                    progressEl.classList.remove("bg-white/40");
                }
            } else {
                stepEl.classList.remove("active", "bg-white", "text-gray-800", "border-yellow-400");
                stepEl.classList.add("bg-white/20", "text-white", "border-white/40");
                if (progressEl) {
                    progressEl.classList.remove("active", "bg-white");
                    progressEl.classList.add("bg-white/40");
                }
            }
        }
    }

    function validateStep(step) {
        let isValid = true;
       
        if (step === 3) {
            return validateStep3();
        }
        
        if (step === 1) {
            const requiredFields = ["negeri", "nama_masjid", "type", "alamat", "poskod", "bandar", "email", "password", "password_confirmation", "kariah"];

            
            requiredFields.forEach(id => {
                const input = document.getElementById(id);
                if (input && !input.value.trim()) {
                    isValid = false;
                    input.classList.add("border-red-500");
                } else if (input) {
                    input.classList.remove("border-red-500");
                }
            });

            // Validate password confirmation
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("password_confirmation").value;
            
            if (password !== confirmPassword) {
                isValid = false;
                Swal.fire({
                    icon: "error",
                    title: "Kata laluan tidak sama!",
                    text: "Sila pastikan kata laluan dan pengesahan sama.",
                    confirmButtonColor: "#dc2626"
                });
            }
        }
        
        return isValid;
    }
</script>
</body>
</html>