@extends('layouts.app')

@section('title', 'Tuntutan Khairat - e-Khairat')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-md p-6">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">Tuntutan Khairat</h2>
            <a href="{{ route('pic.members.dependants', 1) }}" 
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                ← Kembali
            </a>
        </div>

        <!-- Maklumat Tanggungan -->
        <div class="space-y-6" id="dependants-list">
            
            <!-- Card contoh -->
            <div class="claim-card border rounded-2xl p-5 shadow-sm bg-gray-50 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-lg text-gray-800">Ahmad Bin Ali</h3>
                    <span class="status px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                        Layak Tuntut
                    </span>
                </div>
                <p class="text-sm text-gray-500 mb-2">
                    Hubungan: <span class="font-medium">Ketua Keluarga</span>
                </p>
                <p class="text-sm text-gray-500 mb-2">
                    Tempoh Bayaran: <span class="font-medium">5 Tahun</span>
                </p>
                <p class="text-sm text-gray-500 mb-4">
                    Status Bayaran: <span class="font-medium text-green-600">Selesai</span>
                </p>

                <!-- Upload -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Muat Naik Sijil & Report
                    </label>
                    <input type="file" class="required-file block w-full text-sm text-gray-600 border rounded-lg cursor-pointer focus:outline-none">
                </div>

                <!-- Butang Tuntut -->
                <div class="mt-4 text-right">
                    <button class="btn-tuntut px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Hantar Tuntutan
                    </button>
                </div>
            </div>

            <!-- Card kedua -->
            <div class="claim-card border rounded-2xl p-5 shadow-sm bg-gray-50 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-lg text-gray-800">Siti Aminah bt Khalid</h3>
                    <span class="status px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                        Layak Tuntut
                    </span>
                </div>
                <p class="text-sm text-gray-500 mb-2">
                    Hubungan: <span class="font-medium">Isteri</span>
                </p>
                <p class="text-sm text-gray-500 mb-2">
                    Tempoh Bayaran: <span class="font-medium">5 Tahun</span>
                </p>
                <p class="text-sm text-gray-500 mb-4">
                    Status Bayaran: <span class="font-medium text-green-600">Selesai</span>
                </p>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Muat Naik Sijil & Report
                    </label>
                    <input type="file" class="required-file block w-full text-sm text-gray-600 border rounded-lg cursor-pointer focus:outline-none">
                </div>

                <div class="mt-4 text-right">
                    <button class="btn-tuntut px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Hantar Tuntutan
                    </button>
                </div>
            </div>

             <div class="claim-card border rounded-2xl p-5 shadow-sm bg-gray-50 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-lg text-gray-800">Muhammad Ali bin Ahmad
</h3>
                    <span class="status px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                        Layak Tuntut
                    </span>
                </div>
                <p class="text-sm text-gray-500 mb-2">
                    Hubungan: <span class="font-medium">Anak Kandung Lelaki</span></p>
                <p class="text-sm text-gray-500 mb-2">
                    Tempoh Bayaran: <span class="font-medium">5 Tahun</span>
                </p>
                <p class="text-sm text-gray-500 mb-4">
                    Status Bayaran: <span class="font-medium text-green-600">Selesai</span>
                </p>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Muat Naik Sijil & Report
                    </label>
                    <input type="file" class="required-file block w-full text-sm text-gray-600 border rounded-lg cursor-pointer focus:outline-none">
                </div>

                <div class="mt-4 text-right">
                    <button class="btn-tuntut px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Hantar Tuntutan
                    </button>
                </div>
            </div>

                   <div class="claim-card border rounded-2xl p-5 shadow-sm bg-gray-50 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-lg text-gray-800">Aisyah Bt Ahmad</h3>
                    <span class="status px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                        Layak Tuntut
                    </span>
                </div>
                <p class="text-sm text-gray-500 mb-2">
                    Hubungan: <span class="font-medium">Anak Kandung Perempuan</span></p>
                <p class="text-sm text-gray-500 mb-2">
                    Tempoh Bayaran: <span class="font-medium">5 Tahun</span>
                </p>
                <p class="text-sm text-gray-500 mb-4">
                    Status Bayaran: <span class="font-medium text-green-600">Selesai</span>
                </p>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Muat Naik Sijil & Report
                    </label>
                    <input type="file" class="required-file block w-full text-sm text-gray-600 border rounded-lg cursor-pointer focus:outline-none">
                </div>

                <div class="mt-4 text-right">
                    <button class="btn-tuntut px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Hantar Tuntutan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".btn-tuntut").forEach(btn => {
        btn.addEventListener("click", (e) => {
            const card = e.target.closest(".claim-card");
            const files = card.querySelectorAll(".required-file");

            // Check kalau ada file yang belum upload
            let allUploaded = true;
            files.forEach(fileInput => {
                if (!fileInput.value) {
                    allUploaded = false;
                }
            });

            if (!allUploaded) {
                alert("⚠️ Sila muat naik semua dokumen sebelum hantar tuntutan!");
                return;
            }

            // Confirm dengan user
            const confirmClaim = confirm("Adakah anda pasti mahu menghantar tuntutan ini?");
            if (!confirmClaim) return;

            // Kalau confirm → update UI
            card.classList.add("bg-gray-400", "opacity-70");
            card.querySelector(".status").innerText = "Sudah Dituntut";
            card.querySelector(".status").className = "status px-3 py-1 text-xs font-medium rounded-full bg-gray-700 text-white";
            e.target.remove(); // buang butang
        });
    });
});
</script>
@endsection
