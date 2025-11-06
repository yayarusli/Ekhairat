@extends('layouts.app')

@section('title', 'Dashboard - e-Khairat')

@section('content')
<div class="bg-gradient-to-br from-white to-gray-50 min-h-screen font-sans">
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Dashboard AJK e-Khairat</h1>
                <p class="text-gray-600 mt-2">Sistem Pengurusan Khairat Berpusat</p>
            </div>
            <div class="flex items-center space-x-4 mt-4 md:mt-0">
                <div class="relative">
                    <div class="w-3 h-3 bg-green-500 rounded-full absolute -top-1 -right-1 ring-2 ring-white z-10"></div>
                    <a href="/pic/IDlist" class="w-12 h-12 bg-gradient-to-r from-gray-500 to-gray-600 rounded-full flex items-center justify-center text-white font-semibold shadow-lg hover:opacity-90 hover:scale-105 transition transform cursor-pointer">
                        <i class="fas fa-users"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Members -->
            <a href="/senaraiahli" class="block">
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all duration-300 cursor-pointer">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Jumlah Ahli</p>
                            <h3 class="text-3xl font-bold text-gray-900 mt-2">1,247</h3>
                            <div class="flex items-center mt-3 space-x-4 text-sm">
                                <span class="text-blue-600 font-medium">
                                    <i class="fas fa-male mr-1"></i> 689 Lelaki
                                </span>
                                <span class="text-pink-600 font-medium">
                                    <i class="fas fa-female mr-1"></i> 558 Perempuan
                                </span>
                            </div>
                        </div>
                        <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-amber-500 text-xl"></i>
                        </div>
                    </div>
                </div>
            </a>

            <!-- Monthly Collection -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all duration-300">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Kutipan Bulan Ini</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-2">RM 8,450</h3>
                        <div class="flex items-center mt-3">
                            <span class="text-green-500 text-sm font-medium flex items-center">
                                <i class="fas fa-arrow-up mr-1 text-xs"></i>
                                15% peningkatan
                            </span>
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center">
                        <i class="fas fa-wallet text-emerald-500 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Annual Collection -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all duration-300">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Kutipan Tahunan</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-2">RM 98,760</h3>
                        <div class="flex items-center mt-3">
                            <span class="text-green-500 text-sm font-medium flex items-center">
                                <i class="fas fa-arrow-up mr-1 text-xs"></i>
                                22% peningkatan
                            </span>
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                        <i class="fas fa-chart-line text-blue-500 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Infaq & Others -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-all duration-300">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Infaq & Sumbangan</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-2">RM 12,340</h3>
                        <div class="flex items-center mt-3">
                            <span class="text-green-500 text-sm font-medium flex items-center">
                                <i class="fas fa-arrow-up mr-1 text-xs"></i>
                                8% peningkatan
                            </span>
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center">
                        <i class="fas fa-hands-helping text-amber-500 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

  <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 mb-8">
    
    <!-- Fast Action - Full width on mobile, 2/3 on desktop -->
    <div class="xl:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 h-full">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Tindakan Pantas</h2>
                <span class="text-sm text-gray-500">Akses cepat ke fungsi utama</span>
            </div>
            <div class=" grid-cols-3 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <!-- Tambah Ahli -->
                <a href="/tambah-ahli" class="group">
                    <div class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl p-4 text-center border border-amber-200 hover:border-amber-300 hover:shadow-md transition-all duration-300 cursor-pointer group-hover:scale-105 h-full">
                        <div class="w-12 h-12 bg-amber-500 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-amber-600 transition-colors">
                            <i class="fas fa-user-plus text-white text-lg"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-900">Tambah Ahli</p>
                        <p class="text-xs text-gray-500 mt-1">Daftar ahli baru</p>
                    </div>
                </a>

                <!-- Tambah Program -->
                <a href="/tambah-program" class="group">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4 text-center border border-blue-200 hover:border-blue-300 hover:shadow-md transition-all duration-300 cursor-pointer group-hover:scale-105 h-full">
                        <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-blue-600 transition-colors">
                            <i class="fas fa-calendar-plus text-white text-lg"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-900">Tambah Program</p>
                        <p class="text-xs text-gray-500 mt-1">Jadual aktiviti</p>
                    </div>
                </a>

                <!-- Bayaran Yuran -->
                <a href="/bayaran-yuran" class="group">
                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-4 text-center border border-green-200 hover:border-green-300 hover:shadow-md transition-all duration-300 cursor-pointer group-hover:scale-105 h-full">
                        <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-green-600 transition-colors">
                            <i class="fas fa-money-bill-wave text-white text-lg"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-900">Bayaran Yuran</p>
                        <p class="text-xs text-gray-500 mt-1">Kutipan bulanan</p>
                    </div>
                </a>

                <!-- Laporan -->
                <a href="/laporan" class="group">
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-4 text-center border border-purple-200 hover:border-purple-300 hover:shadow-md transition-all duration-300 cursor-pointer group-hover:scale-105 h-full">
                        <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-purple-600 transition-colors">
                            <i class="fas fa-chart-bar text-white text-lg"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-900">Laporan</p>
                        <p class="text-xs text-gray-500 mt-1">Analisis data</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Notifications - Full width on mobile, 1/3 on desktop -->
    <div class="xl:col-span-1">
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 h-full">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Notifikasi Terkini</h2>
                <span class="bg-amber-100 text-amber-800 text-xs px-3 py-1 rounded-full font-medium">5 baru</span>
            </div>
            <div class="space-y-4 max-h-96 overflow-y-auto">
                <div class="flex items-start p-4 bg-blue-50 rounded-xl border-l-4 border-blue-500">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mr-3">
                        <i class="fas fa-user-plus text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">5 ahli baru mendaftar bulan ini</p>
                        <p class="text-xs text-gray-500 mt-1">2 jam lalu</p>
                    </div>
                </div>
                <div class="flex items-start p-4 bg-emerald-50 rounded-xl border-l-4 border-emerald-500">
                    <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0 mr-3">
                        <i class="fas fa-money-bill-wave text-emerald-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Bayaran RM200 diterima (Ahmad)</p>
                        <p class="text-xs text-gray-500 mt-1">1 hari lalu</p>
                    </div>
                </div>
                <div class="flex items-start p-4 bg-amber-50 rounded-xl border-l-4 border-amber-500">
                    <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0 mr-3">
                        <i class="fas fa-exclamation-circle text-amber-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">3 ahli belum bayar yuran bulanan</p>
                        <p class="text-xs text-gray-500 mt-1">2 hari lalu</p>
                    </div>
                </div>
                <div class="flex items-start p-4 bg-gray-50 rounded-xl border-l-4 border-gray-500">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 mr-3">
                        <i class="fas fa-calendar-alt text-gray-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Mesyuarat AJK - 25 Dis 2024</p>
                        <p class="text-xs text-gray-500 mt-1">3 hari lalu</p>
                    </div>
                </div>
                <div class="flex items-start p-4 bg-blue-50 rounded-xl border-l-4 border-blue-500">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mr-3">
                        <i class="fas fa-file-invoice text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Laporan bulanan sedia dimuat turun</p>
                        <p class="text-xs text-gray-500 mt-1">5 hari lalu</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>


@endsection