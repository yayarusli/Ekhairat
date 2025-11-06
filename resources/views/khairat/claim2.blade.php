@extends('layouts.app')

@section('title', 'Tuntutan Khairat - e-Khairat')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-md p-6">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">Tuntutan Khairat</h2>
            <a href="{{ route('pic.dependents2') }}" 
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                ← Kembali
            </a>
        </div>

        <!-- Maklumat Tanggungan -->
        <div class="space-y-6">
            
            <!-- Card untuk tanggungan -->
            <div class="border rounded-2xl p-5 shadow-sm bg-gray-50 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-lg text-gray-800">Nadea Binti Ali</h3>
                    <!-- Status Layak -->
                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                        Layak Tuntutan
                    </span>
                </div>

                <p class="text-sm text-gray-500 mb-2">
                    Hubungan: <span class="font-medium">Anak Angkat</span>
                </p>
                <p class="text-sm text-gray-500 mb-2">
                    Tempoh Bayaran: <span class="font-medium">4 Tahun</span>
                </p>
                <p class="text-sm text-gray-500 mb-4">
                    Status Bayaran: <span class="font-medium text-green-600">Selesai</span>
                </p>

                <!-- Upload Sijil -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Muat Naik Sijil Kematian
                    </label>
                    <input type="file" 
                           class="block w-full text-sm text-gray-600 border rounded-lg cursor-pointer focus:outline-none">
                    <p class="text-xs text-gray-500 mt-1">Format dibenarkan: JPG, PNG, PDF (maks 2MB)</p>
                </div>
            </div>

            <!-- Card kedua contoh -->
            <div class="border rounded-2xl p-5 shadow-sm bg-gray-100 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-lg text-gray-800">Ahmad Bin Ali</h3>
                    <!-- Status Tidak Layak -->
                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">
                        Tidak Layak Tuntutan
                    </span>
                </div>

                <p class="text-sm text-gray-500 mb-2">
                    Hubungan: <span class="font-medium">Anak Kandung</span>
                </p>
                <p class="text-sm text-gray-500 mb-2">
                    Tempoh Bayaran: <span class="font-medium">6 Bulan</span>
                </p>
                <p class="text-sm text-gray-500 mb-4">
                    Status Bayaran: <span class="font-medium text-red-600">Belum Selesai</span>
                </p>

                <!-- Kalau tak layak, disable upload -->
                <div class="mt-4 opacity-50">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Muat Naik Sijil Kematian
                    </label>
                    <input type="file" disabled 
                           class="block w-full text-sm text-gray-600 border rounded-lg cursor-not-allowed">
                    <p class="text-xs text-gray-500 mt-1">Tidak boleh upload kerana belum layak</p>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="mt-8 text-right">
            <button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Hantar Tuntutan
            </button>
        </div>
    </div>
</div>
@endsection
