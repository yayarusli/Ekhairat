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
    <!-- Enhanced Header Section -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-sm shadow-sm border-b border-gray-100">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <!-- Logo dengan back button -->
                <div class="flex items-center justify-between w-full">
                    <!-- Back Button -->
                    <a href="/" class="flex items-center space-x-2 bg-gray-100 hover:bg-yellow-100 px-4 py-2 rounded-full transition-all duration-300 group" title="Kembali ke Laman Utama">
                        <i class="fas fa-arrow-left text-gray-600 group-hover:text-yellow-600 transition-colors duration-300"></i>
                        <span class="text-sm text-gray-700 group-hover:text-yellow-700">Kembali ke Laman Utama</span>
                    </a>
                    <!-- Logo Tengah -->
                    <div class="flex items-center space-x-3 absolute left-1/2 transform -translate-x-1/2">
                        <img src="{{ asset('images/logos.png') }}" alt="Logo Masjid" class="h-10 w-auto">
                        <div>
                            <h1 class="text-xl font-bold text-gray-900">DJariah</h1>
                            <p class="text-sm text-gray-600">eKhairat</p>
                        </div>
                    </div>
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button type="button" class="text-gray-700 hover:text-yellow-600 focus:outline-none transition duration-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <!-- Progress Indicator untuk Mobile -->
    <div class="md:hidden bg-yellow-500 text-white py-2 px-4">
        <div class="flex items-center justify-center space-x-2 text-sm">
            <i class="fas fa-user-edit"></i>
            <span>Pendaftaran AJK Masjid</span>
        </div>
    </div>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4">
            <!-- Header Section -->
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center">
                    <!-- Additional decorative element bisa ditambah di sini -->
                </div>
                <h1 class="text-4xl font-bold text-gray-800 mb-3">Pendaftaran AJK Masjid</h1>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Sistem Pengurusan Khairat Digital - Moden & Teratur</p>
                <!-- Quick Back Button untuk mobile -->
                <div class="md:hidden mt-4">
                    <a href="/" class="inline-flex items-center text-yellow-600 hover:text-yellow-700 font-medium transition duration-300">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali ke Laman Utama
                    </a>
                </div>
            </div>

            <!-- Main Card -->
            <div class="bg-white rounded-3xl shadow-2xl border border-gray-200 overflow-hidden">
                <!-- Progress Steps -->
                <div class="bg-gradient-to-r from-yellow-400 to-yellow-500 p-8 relative">
                    <!-- Pattern Overlay -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,<svg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"><g fill=\"%23000000\" fill-opacity=\"0.1\"><circle cx=\"30\" cy=\"30\" r=\"4\"/></g></svg>');"></div>
                    </div>
                    <div class="flex items-center justify-between max-w-2xl mx-auto relative z-10">
                        <!-- Step 1 -->
                        <div class="flex flex-col items-center">
                            <div id="step1" class="w-16 h-16 flex items-center justify-center rounded-full bg-white text-gray-800 font-bold text-lg shadow-lg border-2 border-yellow-400 step-indicator active">
                                <i class="fas fa-user-edit"></i>
                            </div>
                            <span class="text-white font-semibold mt-3 text-sm bg-black/20 px-3 py-1 rounded-full">Maklumat Diri</span>
                        </div>
                        <!-- Progress Line 1 -->
                        <div id="progressLine1" class="flex-1 h-2 bg-white/40 mx-4 rounded-full step-line active"></div>
                        <!-- Step 2 -->
                        <div class="flex flex-col items-center">
                            <div id="step2" class="w-16 h-16 flex items-center justify-center rounded-full bg-white/20 text-white font-bold text-lg border-2 border-white/40 step-indicator">
                                <i class="fas fa-folder-open"></i>
                            </div>
                            <span class="text-white/90 font-semibold mt-3 text-sm">Dokumen</span>
                        </div>
                        <!-- Progress Line 2 -->
                        <div id="progressLine2" class="flex-1 h-2 bg-white/40 mx-4 rounded-full step-line"></div>
                        <!-- Step 3 -->
                        <div class="flex flex-col items-center">
                            <div id="step3" class="w-16 h-16 flex items-center justify-center rounded-full bg-white/20 text-white font-bold text-lg border-2 border-white/40 step-indicator">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <span class="text-white/90 font-semibold mt-3 text-sm">Pembayaran</span>
                        </div>
                    </div>
                </div>

                <!-- Tab 1 -->
                <div id="tab1">
                    <div class="text-center mb-10">
                        <h2 class="text-3xl font-bold text-gray-800 mb-3">Maklumat Pendaftaran</h2>
                        <div class="w-24 h-1 bg-yellow-400 mx-auto rounded-full"></div>
                        <p class="text-gray-600 mt-4">Sila lengkapkan maklumat peribadi dan masjid anda</p>
                    </div>
                    <div class="grid lg:grid-cols-2 gap-8">
                        <!-- Left Column -->
                        <div class="space-y-6">
                            <!-- Negeri -->
                            <div class="bg-gray-50 rounded-2xl p-1">
                                <label for="negeri" class="block mb-3 font-semibold text-gray-700 px-4 pt-3">
                                    <i class="fas fa-map-marker-alt text-yellow-500 mr-2"></i>
                                    Pilih Negeri
                                </label>
                                <select name="negeri" id="negeri" required class="w-full bg-white border border-gray-300 rounded-xl p-4 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                                    <option value="">-- Pilih Negeri --</option>
                                    <option>Perlis</option><option>Kedah</option><option>Pulau Pinang</option>
                                    <option>Perak</option><option>Selangor</option><option>Negeri Sembilan</option>
                                    <option>Melaka</option><option>Johor</option><option>Pahang</option>
                                    <option>Terengganu</option><option>Kelantan</option><option>WP Kuala Lumpur</option>
                                    <option>WP Putrajaya</option><option>WP Labuan</option><option>Sarawak</option><option>Sabah</option>
                                </select>
                            </div>
                            <!-- Telefon & IC -->
                            <div class="space-y-6">
                                <div class="bg-gray-50 rounded-2xl p-1">
                                    <label for="no_tel" class="block mb-3 font-semibold text-gray-700 px-4 pt-3">
                                        <i class="fas fa-mobile-alt text-yellow-500 mr-2"></i>
                                        Nombor Telefon
                                    </label>
                                    <input type="tel" name="notel" id="notel" class="w-full bg-white border border-gray-300 rounded-xl p-4" placeholder="012-3456789">
                                </div>
                                <div class="bg-gray-50 rounded-2xl p-1">
                                    <label for="ic" class="block mb-3 font-semibold text-gray-700 px-4 pt-3">
                                        <i class="fas fa-id-card text-yellow-500 mr-2"></i>
                                        Nombor IC
                                    </label>
                                    <input type="text" name="ic" id="ic" maxlength="12" class="w-full bg-white border border-gray-300 rounded-xl p-4" placeholder="123456789012">
                                </div>
                            </div>
                            <!-- Masjid -->
                            <div class="bg-gray-50 rounded-2xl p-1">
                                <label for="nama_masjid" class="block mb-3 font-semibold text-gray-700 px-4 pt-3">
                                    <i class="fas fa-mosque text-yellow-500 mr-2"></i>
                                    Nama Masjid/Surau
                                </label>
                                <input type="text" name="nama_masjid" id="nama_masjid" class="w-full bg-white border border-gray-300 rounded-xl p-4" placeholder="Nama Masjid/Surau anda" required>
                            </div>
                        </div>
                        <!-- Right Column -->
                        <div class="space-y-6">
                            <!-- Alamat -->
                            <div class="space-y-6">
                                <div class="bg-gray-50 rounded-2xl p-1">
                                    <label for="alamat" class="block mb-3 font-semibold text-gray-700 px-4 pt-3">
                                        <i class="fas fa-home text-yellow-500 mr-2"></i>
                                        Alamat Baris 1
                                    </label>
                                    <input type="text" name="alamat" id="alamat" class="w-full bg-white border border-gray-300 rounded-xl p-4" placeholder="Masukkan alamat baris 1">
                                </div>
                                <div class="bg-gray-50 rounded-2xl p-1">
                                    <label for="alamat2" class="block mb-3 font-semibold text-gray-700 px-4 pt-3">
                                        <i class="fas fa-home text-yellow-500 mr-2"></i>
                                        Alamat Baris 2
                                    </label>
                                    <input type="text" name="alamat2" id="alamat2" class="w-full bg-white border border-gray-300 rounded-xl p-4" placeholder="Masukkan alamat baris 2">
                                </div>
                            </div>
                            <!-- Poskod & Bandar -->
                            <div class="grid grid-cols-2 gap-6">
                                <div class="bg-gray-50 rounded-2xl p-1">
                                    <label for="poskod" class="block mb-3 font-semibold text-gray-700 px-4 pt-3">
                                        <i class="fas fa-map-pin text-yellow-500 mr-2"></i>
                                        Poskod
                                    </label>
                                    <input type="text" name="poskod" id="poskod" class="w-full bg-white border border-gray-300 rounded-xl p-4" placeholder="09600">
                                </div>
                                <div class="bg-gray-50 rounded-2xl p-1">
                                    <label for="bandar" class="block mb-3 font-semibold text-gray-700 px-4 pt-3">
                                        <i class="fas fa-city text-yellow-500 mr-2"></i>
                                        Bandar
                                    </label>
                                    <input type="text" name="bandar" id="bandar" class="w-full bg-white border border-gray-300 rounded-xl p-4" placeholder="Masukkan bandar">
                                </div>
                            </div>
                            <!-- Email & Password -->
                            <div class="space-y-6">
                                <div class="bg-gray-50 rounded-2xl p-1">
                                    <label for="email" class="block mb-3 font-semibold text-gray-700 px-4 pt-3">
                                        <i class="fas fa-envelope text-yellow-500 mr-2"></i>
                                        Alamat E-mel*
                                    </label>
                                    <input type="email" name="email" id="email" required class="w-full bg-white border border-gray-300 rounded-xl p-4" placeholder="*****@gmail.com">
                                </div>
                                <div class="bg-gray-50 rounded-2xl p-1">
                                    <label for="password" class="block mb-3 font-semibold text-gray-700 px-4 pt-3">
                                        <i class="fas fa-lock text-yellow-500 mr-2"></i>
                                        Kata Laluan*
                                    </label>
                                    <input type="password" name="password" id="password" required class="w-full bg-white border border-gray-300 rounded-xl p-4" placeholder="Masukkan kata laluan">
                                </div>
                                <div class="bg-gray-50 rounded-2xl p-1">
                                    <label for="password_confirmation" class="block mb-3 font-semibold text-gray-700 px-4 pt-3">
                                        <i class="fas fa-lock text-yellow-500 mr-2"></i>
                                        Sahkan Kata Laluan*
                                    </label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full bg-white border border-gray-300 rounded-xl p-4" placeholder="Sahkan kata laluan">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-center mt-12">
                        <button type="button" onclick="nextTab(2)" class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-4 px-12 rounded-2xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 flex items-center group">
                            <span>Teruskan ke Dokumen</span>
                            <i class="fas fa-arrow-right ml-3 group-hover:translate-x-1 transition-transform duration-300"></i>
                        </button>
                    </div>
                </div>

                <!-- Tab 2 -->
                <div id="tab2" class="hidden">
                    @include('register.maklumat')
                </div>

                <!-- Tab 3 -->
                <div id="tab3" class="hidden">
                    @include('register.pay')
                </div>
            </div>

            <!-- Additional Back to Home Section -->
            <div class="text-center mt-8">
                <a href="/" class="inline-flex items-center text-gray-600 hover:text-yellow-600 transition duration-300 font-medium">
                    <i class="fas fa-home mr-2"></i>
                    Kembali ke Laman Utama DJariah eKhairat
                </a>
            </div>
        </div>
    </div>

    <script>
        let currentTab = 1;

        function nextTab(step) {
            if (!validateStep(currentTab)) {
                return;
            }

            document.getElementById(`tab${currentTab}`).classList.add("hidden");
            document.getElementById(`tab${step}`).classList.remove("hidden");

            // Update step indicators
            document.getElementById(`step${step}`).classList.add("active", "bg-white", "text-gray-800", "border-yellow-400");
            document.getElementById(`step${step}`).classList.remove("bg-white/20", "text-white", "border-white/40");

            if (step > 1) {
                document.getElementById(`progressLine${step-1}`).classList.add("active", "bg-white");
                document.getElementById(`progressLine${step-1}`).classList.remove("bg-white/40");
            }

            currentTab = step;
            window.scrollTo({top:0,behavior:"smooth"});
        }

        function prevTab(step) {
            document.getElementById(`tab${currentTab}`).classList.add("hidden");
            document.getElementById(`tab${step}`).classList.remove("hidden");

            document.getElementById(`step${currentTab}`).classList.remove("active", "bg-white", "text-gray-800", "border-yellow-400");
            document.getElementById(`step${currentTab}`).classList.add("bg-white/20", "text-white", "border-white/40");

            if (currentTab > 1) {
                document.getElementById(`progressLine${currentTab-1}`).classList.remove("active", "bg-white");
                document.getElementById(`progressLine${currentTab-1}`).classList.add("bg-white/40");
            }

            currentTab = step;
            window.scrollTo({top:0,behavior:"smooth"});
        }

        function validateStep(step) {
            let requiredFields = [];
            if (step === 1) {
                requiredFields = ["negeri","notel","ic","nama_masjid","alamat","poskod","bandar"];
            } else if (step === 2) {
                requiredFields = ["email","password","password_confirmation"];
            }

            let isValid = true;
            requiredFields.forEach(id => {
                let input = document.getElementById(id);
                if (!input) return; // elak error kalau id tak wujud

                let errorMsg = input.nextElementSibling;
                if (!errorMsg || !errorMsg.classList.contains("error-msg")) {
                    errorMsg = document.createElement("small");
                    errorMsg.classList.add("error-msg","text-red-500","text-sm","mt-2","block","font-medium");
                    input.insertAdjacentElement("afterend", errorMsg);
                }

                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add("border-red-500");
                    errorMsg.textContent = "Sila isi ruang ini";
                } else {
                    input.classList.remove("border-red-500");
                    errorMsg.textContent = "";
                }
            });

            if (step === 2) {
                let pass = document.getElementById("password").value;
                let confirmPass = document.getElementById("password_confirmation").value;

                if (pass !== confirmPass) {
                    Swal.fire({
                        icon:"error",
                        title:"Kata laluan tidak sama!",
                        text:"Sila pastikan kata laluan dan pengesahan sama.",
                        confirmButtonColor:"#dc2626"
                    });
                    return false;
                }
            }

            return isValid;
        }

        function submitForm() {
            let requiredFiles = ["doc-slip","doc-penyata","doc-bil","doc-ic","doc-surat"];
            let isValid = true;

            requiredFiles.forEach(id => {
                let input = document.getElementById(id);
                let errorMsg = input.nextElementSibling;
                if (!errorMsg || !errorMsg.classList.contains("error-msg")) {
                    errorMsg = document.createElement("small");
                    errorMsg.classList.add("error-msg","text-red-500","text-sm", "mt-2", "block", "font-medium");
                    input.insertAdjacentElement("afterend", errorMsg);
                }

                if (!input.files.length) {
                    isValid = false;
                    input.classList.add("border-red-500");
                    errorMsg.textContent = "Sila muat naik dokumen ini";
                } else {
                    input.classList.remove("border-red-500");
                    errorMsg.textContent = "";
                }
            });

            let terms = document.getElementById("terms");
            let termsError = document.getElementById("terms-error");
            if (!terms.checked) {
                isValid = false;
                termsError.classList.remove("hidden");
            } else {
                termsError.classList.add("hidden");
            }

            if (!isValid) {
                Swal.fire({
                    icon:"warning",
                    title:"Sila isi semua maklumat!",
                    text:"Pastikan semua ruangan wajib diisi, dokumen dimuat naik, dan bersetuju dengan Terma & Syarat.",
                    confirmButtonColor:"#2563eb"
                });
                return;
            }

            Swal.fire({
                icon: "success",
                title: "Pendaftaran berjaya!",
                text: "Anda akan dibawa ke dashboard.",
                confirmButtonColor: "#16a34a"
            }).then(() => {
                window.location.href = "/pic/dashboard";
            });
        }

        // Smooth scroll untuk anchor links
        document.addEventListener('DOMContentLoaded', function() {
            const anchorLinks = document.querySelectorAll('a[href^="#"]');
            anchorLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>