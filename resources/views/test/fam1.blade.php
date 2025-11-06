@extends ('layouts.app')
@section ('content')
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af',
                        secondary: '#3b82f6',
                        accent: '#f59e0b',
                        success: '#10b981',
                        warning: '#f59e0b',
                        danger: '#ef4444',
                        light: '#f8fafc',
                        dark: '#1e293b'
                    }
                }
            }
        }
    </script>

    <div class="container mx-auto px-4 py-8">
        <!-- Header dengan navigasi kembali -->
        <header class="mb-8">
            <div class="flex items-center mb-4">
                <a href="/list" class="flex items-center text-primary hover:text-secondary transition-colors mr-4">
                    <i class="fas fa-arrow-left mr-2"></i>
                    <span>Kembali ke Senarai</span>
                </a>
                <div class="h-6 w-px bg-gray-300 mx-4"></div>
                <h1 class="text-2xl font-bold text-dark">Butiran Keluarga</h1>
            </div>
            
            <!-- Maklumat Ketua Keluarga -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between">
                    <div class="flex items-center mb-4 md:mb-0">
                        <div class="flex-shrink-0 h-16 w-16 bg-gradient-to-r from-primary to-secondary rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-sm mr-4">
                            AM
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Ahmad bin Mahmud</h2>
                            <p class="text-gray-600">Ketua Keluarga • No. K/P: 750101-01-1234</p>
                            <p class="text-gray-500 text-sm">No. 12, Jalan Merak 5, Taman Seri Indah, 43000 Kajang, Selangor</p>
                        </div>
                    </div>
                    <div class="bg-green-50 border border-green-200 rounded-lg px-4 py-3">
                        <p class="text-green-800 font-medium">Status Keluarga: <span class="font-bold">Aktif</span></p>
                        
                    </div>
                </div>
            </div>
        </header>

        <!-- Ringkasan Pembayaran -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-6 flex items-center">
                <div class="rounded-full bg-blue-100 p-3 mr-4">
                    <i class="fas fa-users text-primary text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Jumlah Ahli</p>
                    <p class="text-2xl font-bold text-dark">4</p>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm p-6 flex items-center">
                <div class="rounded-full bg-green-100 p-3 mr-4">
                    <i class="fas fa-check-circle text-success text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Lengkap Bayar</p>
                    <p class="text-2xl font-bold text-dark">3</p>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm p-6 flex items-center">
                <div class="rounded-full bg-yellow-100 p-3 mr-4">
                    <i class="fas fa-clock text-warning text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Belum Lengkap</p>
                    <p class="text-2xl font-bold text-dark">1</p>
                </div>
            </div>
            

        </div>

        <!-- Permintaan Khairat Aktif -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-dark">Permintaan Khairat Aktif</h2>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                    <i class="fas fa-bell mr-1.5"></i>
                    Permintaan Baru
                </span>
            </div>

            <div class="space-y-4">
                <!-- Permintaan 1 -->
                <div class="border border-blue-200 rounded-lg p-4 bg-blue-50">
                    <div class="flex flex-col md:flex-row md:items-center justify-between mb-3">
                        <div>
                            <h3 class="font-semibold text-gray-900">Khairat Kematian - Siti binti Mohd</h3>
                            <p class="text-sm text-gray-600">Dihantar: 15 Mac 2024 • Status: <span class="font-medium text-blue-700">Dalam Proses</span></p>
                        </div>
                        <div class="flex gap-2 mt-2 md:mt-0">
                            <button class="px-3 py-1.5 bg-green-500 text-white rounded-lg text-sm hover:bg-green-600 transition-colors">
                                <i class="fas fa-check mr-1"></i>Lulus
                            </button>
                            <button class="px-3 py-1.5 bg-red-500 text-white rounded-lg text-sm hover:bg-red-600 transition-colors">
                                <i class="fas fa-times mr-1"></i>Tolak
                            </button>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Dokumen Dihantar:</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <!-- Fail 1 -->
                        <div class="flex items-center justify-between p-3 bg-white rounded border shadow-sm">
                            <div class="flex items-center">
                                <i class="fas fa-file-pdf text-red-500 mr-2"></i>
                                <span class="text-sm font-medium text-gray-700">Sijil_Kematian.pdf</span>
                            </div>
                            <button class="text-primary hover:text-secondary">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>

                        <!-- Fail 2 -->
                        <div class="flex items-center justify-between p-3 bg-white rounded border shadow-sm">
                            <div class="flex items-center">
                                <i class="fas fa-file-image text-green-500 mr-2"></i>
                                <span class="text-sm font-medium text-gray-700">Borang_Tuntutan.pdf</span>
                            </div>
                            <button class="text-primary hover:text-secondary">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>

                        <!-- Fail 3 -->
                        <div class="flex items-center justify-between p-3 bg-white rounded border shadow-sm">
                            <div class="flex items-center">
                                <i class="fas fa-file-image text-green-500 mr-2"></i>
                                <span class="text-sm font-medium text-gray-700">Salinan_IC_Pewaris.pdf</span>
                            </div>
                            <button class="text-primary hover:text-secondary">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>

                        <!-- Fail 4 -->
                        <div class="flex items-center justify-between p-3 bg-white rounded border shadow-sm">
                            <div class="flex items-center">
                                <i class="fas fa-file-image text-green-500 mr-2"></i>
                                <span class="text-sm font-medium text-gray-700">Salinan_Muka_Depan_Bank_Pewaris.pdf</span>
                            </div>
                            <button class="text-primary hover:text-secondary">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>
                </div>    
                    </div>
                </div>
            </div>
        </div>

        <!-- Senarai Ahli Keluarga -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-dark">Senarai Ahli Keluarga</h2>
                <div class="flex gap-2">
                    <button class="flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                        <i class="fas fa-print"></i>
                        <span>Cetak</span>
                    </button>
                    <button class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition-colors">
                        <i class="fas fa-file-export"></i>
                        <span>Eksport</span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Kad Ahli 1: Ketua Keluarga -->
                <div class="bg-white rounded-xl shadow-sm border-l-4 border-primary overflow-hidden">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-r from-primary to-secondary rounded-lg flex items-center justify-center text-white font-bold shadow-sm mr-3">
                                    AM
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">Ahmad bin Mahmud</h3>
                                    <p class="text-sm text-gray-500">Ketua Keluarga • 45 tahun</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-crown mr-1 text-yellow-500"></i>
                                Ketua
                            </span>
                        </div>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">No. K/P:</span>
                                <span class="text-sm font-medium">750101-01-1234</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">No. Telefon:</span>
                                <span class="text-sm font-medium">012-3456789</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">Status:</span>
                                <span class="text-sm font-medium">Bekerja</span>
                            </div>
                        </div>
                        
                        <!-- Status Pembayaran -->
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-green-800">Status Pembayaran</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Lengkap
                                </span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-green-700">Jumlah Bayaran:</span>
                                <span class="font-medium text-green-800">RM 50.00</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-green-700">Tarikh Bayar:</span>
                                <span class="font-medium text-green-800">15 Jan 2024</span>
                            </div>
                            <div class="mt-3 pt-3 border-t border-green-200">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-green-800">Status Tuntutan:</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Layak Tuntut
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <button class="w-full py-2.5 bg-success text-white rounded-lg hover:bg-green-600 transition-colors font-medium">
                            <i class="fas fa-file-invoice-dollar mr-2"></i>
                            Proses Tuntutan
                        </button>
                    </div>
                </div>

                <!-- Kad Ahli 2: Isteri -->
                <div class="bg-white rounded-xl shadow-sm border-l-4 border-pink-500 overflow-hidden">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-r from-pink-500 to-purple-500 rounded-lg flex items-center justify-center text-white font-bold shadow-sm mr-3">
                                    SM
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">Siti binti Mohd</h3>
                                    <p class="text-sm text-gray-500">Isteri • 38 tahun</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                <i class="fas fa-user mr-1"></i>
                                Isteri
                            </span>
                        </div>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">No. K/P:</span>
                                <span class="text-sm font-medium">820315-08-5678</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">No. Telefon:</span>
                                <span class="text-sm font-medium">013-9876543</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">Status:</span>
                                <span class="text-sm font-medium">Tidak Bekerja</span>
                            </div>
                        </div>
                        
                        <!-- Status Pembayaran -->
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-green-800">Status Pembayaran</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Lengkap
                                </span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-green-700">Jumlah Bayaran:</span>
                                <span class="font-medium text-green-800">RM 50.00</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-green-700">Tarikh Bayar:</span>
                                <span class="font-medium text-green-800">15 Jan 2024</span>
                            </div>
                            <div class="mt-3 pt-3 border-t border-green-200">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-green-800">Status Tuntutan:</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Layak Tuntut
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <button class="w-full py-2.5 bg-success text-white rounded-lg hover:bg-green-600 transition-colors font-medium">
                            <i class="fas fa-file-invoice-dollar mr-2"></i>
                            Proses Tuntutan
                        </button>
                    </div>
                </div>

                <!-- Kad Ahli 3: Anak -->
                <div class="bg-white rounded-xl shadow-sm border-l-4 border-amber-500 overflow-hidden">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-r from-amber-500 to-orange-500 rounded-lg flex items-center justify-center text-white font-bold shadow-sm mr-3">
                                    AA
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">Ali bin Ahmad</h3>
                                    <p class="text-sm text-gray-500">Anak • 16 tahun</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                <i class="fas fa-user-graduate mr-1"></i>
                                Anak Kandung
                            </span>
                        </div>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">No. K/P:</span>
                                <span class="text-sm font-medium">070525-14-9012</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">No. Telefon:</span>
                                <span class="text-sm font-medium">011-3344556</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">Status:</span>
                                <span class="text-sm font-medium">Pelajar</span>
                            </div>
                        </div>
                        
                        <!-- Status Pembayaran -->
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-green-800">Status Pembayaran</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Lengkap
                                </span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-green-700">Jumlah Bayaran:</span>
                                <span class="font-medium text-green-800">RM 25.00</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-green-700">Tarikh Bayar:</span>
                                <span class="font-medium text-green-800">20 Jan 2024</span>
                            </div>
                            <div class="mt-3 pt-3 border-t border-green-200">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-green-800">Status Tuntutan:</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Layak Tuntut
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <button class="w-full py-2.5 bg-success text-white rounded-lg hover:bg-green-600 transition-colors font-medium">
                            <i class="fas fa-file-invoice-dollar mr-2"></i>
                            Proses Tuntutan
                        </button>
                    </div>
                </div>

                <!-- Kad Ahli 4: Anak (Belum Lengkap Bayaran) -->
                <div class="bg-white rounded-xl shadow-sm border-l-4 border-warning overflow-hidden">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-lg flex items-center justify-center text-white font-bold shadow-sm mr-3">
                                    AA
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">Aishah binti Ahmad</h3>
                                    <p class="text-sm text-gray-500">Anak • 12 tahun</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                <i class="fas fa-user-graduate mr-1"></i>
                                Anak Kandung
                            </span>
                        </div>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">No. K/P:</span>
                                <span class="text-sm font-medium">110815-10-3456</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">No. Telefon:</span>
                                <span class="text-sm font-medium">Tiada</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">Status:</span>
                                <span class="text-sm font-medium">Pelajar</span>
                            </div>
                        </div>
                        
                        <!-- Status Pembayaran -->
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-yellow-800">Status Pembayaran</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    Belum Lengkap
                                </span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-yellow-700">Jumlah Bayaran:</span>
                                <span class="font-medium text-yellow-800">RM 15.00 / 25.00</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-yellow-700">Baki:</span>
                                <span class="font-medium text-yellow-800">RM 10.00</span>
                            </div>
                            <div class="mt-3 pt-3 border-t border-yellow-200">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-yellow-800">Status Tuntutan:</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Belum Layak
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <button class="w-full py-2.5 bg-warning text-white rounded-lg hover:bg-amber-500 transition-colors font-medium" disabled>
                            <i class="fas fa-ban mr-2"></i>
                            Belum Layak Tuntut
                        </button>
                    </div>
                </div>

                
            </div>
        </div>

        <!-- Dokumen & Sejarah Khairat -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
            <h2 class="text-xl font-bold text-dark mb-6">Dokumen & Sejarah Khairat</h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Sejarah Permintaan Khairat -->
                <div>
                    <h3 class="font-medium text-gray-700 mb-4">TIADA REKOD</h3>
                    
                </div>
                
              
            </div>
        </div>

        <!-- Ringkasan Pembayaran Keluarga -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-xl font-bold text-dark mb-4">Ringkasan Pembayaran Khairat Keluarga</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-medium text-gray-700 mb-3">Maklumat Pembayaran</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Jumlah Ahli:</span>
                            <span class="font-medium">5 orang</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Jumlah Penuh:</span>
                            <span class="font-medium">RM 175.00</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Telah Dibayar:</span>
                            <span class="font-medium text-green-600">RM 140.00</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Baki:</span>
                            <span class="font-medium text-red-600">RM 35.00</span>
                        </div>
                        <div class="pt-3 border-t border-gray-200">
                            <div class="flex justify-between">
                                <span class="text-gray-600 font-medium">Status Keluarga:</span>
                                <span class="font-medium text-green-600">Lengkap Bayar (3/4)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="font-medium text-gray-700 mb-3">Tindakan</h3>
                    <div class="space-y-3">
                        <button class="w-full flex items-center justify-center gap-2 py-3 bg-success text-white rounded-lg hover:bg-green-600 transition-colors font-medium">
                            <i class="fas fa-file-invoice-dollar"></i>
                            Tuntut Untuk Semua Yang Layak
                        </button>
                        <button class="w-full flex items-center justify-center gap-2 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                            <i class="fas fa-history"></i>
                            Lihat Sejarah Pembayaran
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fungsi untuk proses tuntutan
        document.querySelectorAll('button').forEach(button => {
            if (button.textContent.includes('Proses Tuntutan')) {
                button.addEventListener('click', function() {
                    const card = this.closest('.bg-white');
                    const name = card.querySelector('h3').textContent;
                    
                    // Simulasi proses tuntutan
                    alert(`Memproses tuntutan untuk: ${name}\n\nTuntutan sedang diproses. Sila tunggu...`);
                    
                    // Dalam aplikasi sebenar, ini akan menghantar permintaan ke server
                    setTimeout(() => {
                        alert(`Tuntutan untuk ${name} berjaya diproses!`);
                    }, 1500);
                });
            }
        });

        // Fungsi untuk bayar baki
        document.querySelector('button:contains("Bayar Baki")').addEventListener('click', function() {
            alert('Membuka halaman pembayaran baki...\n\nJumlah baki: RM 35.00');
        });

        // Fungsi untuk tuntut semua yang layak
        document.querySelector('button:contains("Tuntut Untuk Semua Yang Layak")').addEventListener('click', function() {
            alert('Memproses tuntutan untuk semua ahli yang layak...\n\n3 tuntutan sedang diproses.');
        });

        // Fungsi untuk download dokumen
        document.querySelectorAll('.fa-download').forEach(icon => {
            icon.addEventListener('click', function() {
                const fileName = this.closest('.flex.items-center.justify-between').querySelector('.font-medium').textContent;
                alert(`Mendownload dokumen: ${fileName}`);
            });
        });
    </script>
@endsection