<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Masuk - eKhairat Djariah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        djariah: {
                            50: '#fef7ee',
                            100: '#fdedd5',
                            500: '#ea580c',
                            600: '#dc2626',
                            700: '#b91c1c',
                            800: '#991b1b',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-gradient-to-br from-djariah-50 to-orange-50 font-sans">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- Left Section - Login Form -->
        <div class="flex-1 flex items-center justify-center p-8 lg:p-12">
            <div class="w-full max-w-md space-y-8">

                <!-- Header -->
                <div class="text-center lg:text-left">
                    <div class="flex items-center justify-center lg:justify-start gap-3 mb-6">
                        <div>
                            <img src="{{ asset('images/logo.jpeg') }}" alt="Logo DJariah" class="w-12 h-12 rounded-full object-cover">
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">eKhairat</h1>
                            <p class="text-djariah-600 text-sm font-medium">Sistem Khairat Djariah</p>
                        </div>
                    </div>

                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-3">
                        Selamat Kembali
                    </h2>
                    <p class="text-gray-600 text-lg">
                        Log masuk untuk mengurus keahlian Djariah anda
                    </p>
                </div>

                <!-- ✅ SUCCESS MESSAGE AFTER REGISTRATION -->
                @if (session('success'))
                    <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg text-center shadow-sm">
                        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                    </div>
                @endif

                <!-- ✅ ERROR MESSAGE WHEN LOGIN FAILS -->
                @if (session('error'))
                    <div class="p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg shadow-sm animate-pulse">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle mr-3 flex-shrink-0"></i>
                            <div>
                                <p class="font-medium">{{ session('error') }}</p>
                                @if (session('error') == 'Sila langgan package masjid terlebih dahulu.')
                                    <p class="text-sm mt-1">Anda akan diarahkan ke halaman pakej selepas log masuk.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Show validation errors -->
                @if ($errors->any())
                    <div class="p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-red-500 mt-0.5"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-red-700 font-medium">
                                    Sila betulkan kesilapan berikut:
                                </p>
                                <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Laravel Login Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6 mt-8">
                    @csrf

                    <!-- Email Field -->
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">
                            Alamat E-mel
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-20">
                                 <i class="fa-solid fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-djariah-500 focus:border-djariah-500 transition-all duration-200 bg-white/80 backdrop-blur-sm @error('email') border-red-300 bg-red-50 @enderror"
                                   placeholder="nama@contoh.com" required
                                   autofocus>
                        </div>
                        @error('email')
                            <p class="text-red-500 text-sm flex items-center mt-1">
                                <i class="fas fa-exclamation-circle mr-1 text-xs"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="block text-sm font-medium text-gray-700">
                                Kata Laluan
                            </label>
                            <a href="/forgot-password" class="text-sm text-djariah-600 hover:text-djariah-700 font-medium transition-colors">
                                Lupa Kata Laluan?
                            </a>
                        </div>
                       <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-20">
                                <i class="fa-solid fa-lock text-gray-500"></i>
                            </div>

                            <input type="password" name="password"
                                class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-xl 
                                        focus:ring-2 focus:ring-djariah-500 focus:border-djariah-500 
                                        transition-all duration-200 bg-white/80 backdrop-blur-sm
                                        @error('password') border-red-300 bg-red-50 @enderror"
                                placeholder="Masukkan kata laluan anda" required>

                            <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center" onclick="togglePassword()">
                                <i class="fa-solid fa-eye text-gray-400 hover:text-gray-600 transition-colors" id="passwordToggle"></i>
                            </button>
                        </div>

                        @error('password')
                            <p class="text-red-500 text-sm flex items-center mt-1">
                                <i class="fas fa-exclamation-circle mr-1 text-xs"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input type="checkbox" name="remember" id="remember"
                               class="w-4 h-4 text-djariah-600 border-gray-300 rounded focus:ring-djariah-500">
                        <label for="remember" class="ml-2 text-sm text-gray-600">
                            Ingat kata laluan ini
                        </label>
                    </div>

                    <!-- Login Button -->
                    <button type="submit"
                            class="w-full bg-gradient-to-r from-djariah-600 to-djariah-800 hover:from-djariah-700 hover:to-djariah-900 text-white py-3.5 rounded-xl font-semibold shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all duration-200 flex items-center justify-center gap-2 relative">
                        <div id="buttonText" class="flex items-center gap-2">
                            <i class="fas fa-sign-in-alt"></i>
                            Log Masuk
                        </div>
                        <div id="loadingSpinner" class="hidden">
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </button>

                    <!-- Divider -->
                    <div class="relative flex items-center my-6">
                        <div class="flex-1 border-t border-gray-300"></div>
                        <span class="flex-shrink mx-4 text-sm text-gray-500">atau</span>
                        <div class="flex-1 border-t border-gray-300"></div>
                    </div>

                    <!-- Register Link -->
                    <div class="text-center">
                        <p class="text-gray-600">
                            Belum mempunyai akaun?
                            <a href="/pilihan" class="text-djariah-600 hover:text-djariah-700 font-semibold transition-colors ml-1">
                                Daftar di sini
                            </a>
                        </p>
                    </div>
                </form>

                <!-- Features Grid -->
                <div class="grid grid-cols-3 gap-4 mt-8 pt-6 border-t border-gray-200">
                    <div class="text-center">
                        <div class="w-8 h-8 bg-djariah-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                            <i class="fas fa-shield-alt text-djariah-600 text-sm"></i>
                        </div>
                        <p class="text-xs text-gray-600">Selamat</p>
                    </div>
                    <div class="text-center">
                        <div class="w-8 h-8 bg-djariah-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                            <i class="fas fa-bolt text-djariah-600 text-sm"></i>
                        </div>
                        <p class="text-xs text-gray-600">Pantas</p>
                    </div>
                    <div class="text-center">
                        <div class="w-8 h-8 bg-djariah-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                            <i class="fas fa-mobile-alt text-djariah-600 text-sm"></i>
                        </div>
                        <p class="text-xs text-gray-600">Mudah Alih</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Section - Mosque Background -->
        <div class="flex-1 hidden lg:flex flex-col justify-center items-center p-12 bg-cover bg-center bg-[url('https://images.unsplash.com/photo-1543362459-43a1a7af0a77?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')] relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-djariah-600/90 to-djariah-800/80"></div>

            <div class="relative z-10 text-center max-w-lg text-white">
                <div class="w-20 h-20 bg-white/20 rounded-3xl flex items-center justify-center mx-auto mb-8 backdrop-blur-sm border border-white/30">
                    <img src="{{ asset('images/logo.jpeg') }}" alt="Logo DJariah" class="w-12 h-12 rounded-full object-cover">
                </div>

                <h3 class="text-4xl font-bold mb-6">
                    Bersama Membangun <br>Komuniti Djariah
                </h3>

                <p class="text-orange-100 text-lg leading-relaxed mb-8">
                    Sertai komuniti eKhairat Djariah kami untuk pengurusan khairat yang lebih sistematik, 
                    telus dan berkesan. Urus keahlian, tuntutan dan pembayaran dengan mudah.
                </p>

                <div class="space-y-4 text-left">
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 bg-white/30 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                        <span class="text-white/90">Urus keahlian secara digital</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 bg-white/30 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                        <span class="text-white/90">Permohonan tuntutan dalam talian</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 bg-white/30 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                        <span class="text-white/90">Pembayaran yang selamat & pantas</span>
                    </div>
                </div>
            </div>

            <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 text-orange-200 text-sm">
                © 2024 eKhairat Djariah. Hak cipta terpelihara.
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.querySelector('input[name="password"]');
            const toggleIcon = document.getElementById('passwordToggle');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.className = 'fas fa-eye-slash text-gray-400 hover:text-gray-600 transition-colors';
            } else {
                passwordInput.type = 'password';
                toggleIcon.className = 'fas fa-eye text-gray-400 hover:text-gray-600 transition-colors';
            }
        }

        // Add loading state to login button
        document.querySelector('form').addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const buttonText = document.getElementById('buttonText');
            const loadingSpinner = document.getElementById('loadingSpinner');
            
            // Show loading spinner
            buttonText.classList.add('hidden');
            loadingSpinner.classList.remove('hidden');
            submitBtn.disabled = true;
            
            // Auto-hide loading after 10 seconds (just in case)
            setTimeout(() => {
                buttonText.classList.remove('hidden');
                loadingSpinner.classList.add('hidden');
                submitBtn.disabled = false;
            }, 10000);
        });

        // Auto-focus on email field if there's an error
        @if(session('error') || $errors->any())
            document.querySelector('input[name="email"]').focus();
        @endif
    </script>

    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #fef7ee; }
        ::-webkit-scrollbar-thumb { background: #fed7aa; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #fdba74; }
        
        /* Pulse animation for error messages */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        /* Shake animation for invalid fields */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        .shake {
            animation: shake 0.5s ease-in-out;
        }
    </style>

    @if($errors->has('email') || $errors->has('password'))
    <script>
        // Add shake animation to error fields
        document.addEventListener('DOMContentLoaded', function() {
            const errorFields = document.querySelectorAll('.border-red-300');
            errorFields.forEach(field => {
                field.classList.add('shake');
                setTimeout(() => {
                    field.classList.remove('shake');
                }, 500);
            });
        });
    </script>
    @endif

</body>
</html>