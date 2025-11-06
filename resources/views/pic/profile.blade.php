{{-- resources/views/pic/profile.blade.php --}}
@extends('layouts.app')

@section('title', 'Profil Surau - Pengurusan Pembayaran')

@section('content')
<div class="bg-gradient-to-br from-gray-50 to-white min-h-screen py-10">
    <div class="container mx-auto px-4">

        {{-- Header --}}
        <header class="bg-white rounded-xl shadow-sm p-6 mb-8 border border-gray-100">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Surau Al-Hidayah</h1>
                    <p class="text-gray-500 mt-2">No. 123, Jalan Damai, Taman Harmoni, 43000 Kajang, Selangor</p>
                </div>
                <a href="/pic/editprofile">
                    <button class="bg-gradient-to-r from-yellow-500 to-amber-500 hover:from-yellow-600 hover:to-amber-600 text-white font-medium py-2.5 px-5 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg">
                        <i class="fas fa-cog mr-2"></i>Edit Profile
                    </button>
                </a>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Kiri (Tetapan & AJK) --}}
            <div class="lg:col-span-2 space-y-8">

                {{-- Tetapan Pembayaran --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-yellow-500 to-amber-500 px-6 py-4 flex justify-between items-center">
                        <h2 class="text-xl font-bold text-white">Tetapan Pembayaran</h2>
                        <button class="text-white hover:text-yellow-100 transition duration-200 p-1 rounded-lg hover:bg-white/10">
                            <i class="fas fa-edit"></i>
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-gradient-to-br from-blue-50 to-sky-100 p-5 rounded-xl border border-blue-200">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-medium text-gray-700">Bayaran Bulanan</h3>
                                        <p class="text-2xl font-bold text-gray-900 mt-2">RM 20.00</p>
                                        <p class="text-sm text-gray-500 mt-1">Per rumah sebulan</p>
                                    </div>
                                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-1 rounded-full">Aktif</span>
                                </div>
                            </div>
                            <div class="bg-gradient-to-br from-amber-50 to-orange-100 p-5 rounded-xl border border-amber-200">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-medium text-gray-700">Bayaran Tahunan</h3>
                                        <p class="text-2xl font-bold text-gray-900 mt-2">RM 220.00</p>
                                        <p class="text-sm text-gray-500 mt-1">Per rumah setahun</p>
                                    </div>
                                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-1 rounded-full">Aktif</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 bg-gradient-to-br from-gray-50 to-blue-50 p-4 rounded-lg border border-gray-200">
                            <h3 class="font-medium text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-info-circle text-yellow-500 mr-2"></i>
                                Maklumat Tambahan:
                            </h3>
                            <p class="text-gray-600">Pembayaran boleh dibuat secara tunai di surau atau melalui transfer bank. Bayaran tahunan mendapat diskaun RM20 berbanding bayaran bulanan.</p>
                        </div>
                    </div>
                </div>

                {{-- Maklumat AJK --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-gray-600 to-gray-700 px-6 py-4 flex justify-between items-center">
                        <h2 class="text-xl font-bold text-white">Maklumat AJK Surau</h2>
                        <button class="text-white hover:text-gray-200 transition duration-200 p-1 rounded-lg hover:bg-white/10">
                            <i class="fas fa-edit"></i>
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-700">
                                <thead class="text-xs text-gray-700 uppercase bg-gradient-to-r from-gray-100 to-gray-200">
                                    <tr>
                                        <th class="px-4 py-3 font-semibold">Jawatan</th>
                                        <th class="px-4 py-3 font-semibold">Nama</th>
                                        <th class="px-4 py-3 font-semibold">No. Telefon</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="bg-white border-b border-gray-200 hover:bg-blue-50 transition-colors">
                                        <td class="px-4 py-3 font-medium text-gray-900">Pengerusi</td>
                                        <td class="px-4 py-3">Ahmad bin Hassan</td>
                                        <td class="px-4 py-3">012-345 6789</td>
                                    </tr>
                                    <tr class="bg-white border-b border-gray-200 hover:bg-amber-50 transition-colors">
                                        <td class="px-4 py-3 font-medium text-gray-900">Naib Pengerusi</td>
                                        <td class="px-4 py-3">Siti binti Abdullah</td>
                                        <td class="px-4 py-3">013-456 7890</td>
                                    </tr>
                                    <tr class="bg-white border-b border-gray-200 hover:bg-blue-50 transition-colors">
                                        <td class="px-4 py-3 font-medium text-gray-900">Bendahari</td>
                                        <td class="px-4 py-3">Mohd Faiz bin Ismail</td>
                                        <td class="px-4 py-3">014-567 8901</td>
                                    </tr>
                                    <tr class="bg-white border-b border-gray-200 hover:bg-amber-50 transition-colors">
                                        <td class="px-4 py-3 font-medium text-gray-900">Setiausaha</td>
                                        <td class="px-4 py-3">Nurul Huda binti Kamal</td>
                                        <td class="px-4 py-3">015-678 9012</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6 bg-gradient-to-br from-gray-50 to-amber-50 p-4 rounded-lg border border-gray-200">
                            <h3 class="font-medium text-gray-700 mb-3 flex items-center">
                                <i class="fas fa-file-alt text-gray-600 mr-2"></i>
                                Dokumen Berkaitan:
                            </h3>
                            <div class="flex flex-wrap gap-3">
                                <span class="inline-flex items-center bg-white border border-gray-300 text-gray-800 text-sm font-medium px-4 py-2 rounded-lg hover:bg-blue-50 transition-colors">
                                    <i class="fas fa-file-pdf text-red-500 mr-2"></i> Sijil_Pendaftaran.pdf
                                </span>
                                <span class="inline-flex items-center bg-white border border-gray-300 text-gray-800 text-sm font-medium px-4 py-2 rounded-lg hover:bg-amber-50 transition-colors">
                                    <i class="fas fa-file-word text-blue-500 mr-2"></i> Senarai_AJK.docx
                                </span>
                                <span class="inline-flex items-center bg-white border border-gray-300 text-gray-800 text-sm font-medium px-4 py-2 rounded-lg hover:bg-blue-50 transition-colors">
                                    <i class="fas fa-file-image text-green-500 mr-2"></i> Gambar_Surau.jpg
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kanan (Bank + T&C) --}}
            <div class="space-y-8">
                {{-- Bank --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-sky-500 to-blue-500 px-6 py-4 flex justify-between items-center">
                        <h2 class="text-xl font-bold text-white">Maklumat Bank</h2>
                        <button class="text-white hover:text-sky-100 transition duration-200 p-1 rounded-lg hover:bg-white/10">
                            <i class="fas fa-edit"></i>
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="bg-gradient-to-br from-blue-50 to-sky-100 p-5 rounded-xl border border-blue-200 mb-4">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-xl bg-sky-100 flex items-center justify-center mr-4">
                                    <i class="fas fa-university text-sky-600 text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="font-medium text-gray-700">Bank Islam Malaysia Berhad</h3>
                                    <p class="text-sm text-gray-500">Cawangan Kajang</p>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-600">Nama Akaun</p>
                                    <p class="font-medium text-gray-900">Surau Al-Ikhlas</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Nombor Akaun</p>
                                    <p class="font-medium text-gray-900">12-345-6789-0</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            <h3 class="font-medium text-gray-700 mb-4 flex items-center justify-center">
                                <i class="fas fa-qrcode text-sky-500 mr-2"></i>
                                QR Code Bank
                            </h3>
                            <div class="bg-gradient-to-br from-sky-50 to-blue-100 p-6 rounded-xl border border-sky-200 inline-block">
                                <div class="w-48 h-48 bg-white flex items-center justify-center border-2 border-dashed border-sky-300 rounded-lg">
                                    <div class="text-center">
                                        <i class="fas fa-qrcode text-5xl text-sky-400 mb-3"></i>
                                        <p class="text-sm text-sky-600 font-medium">QR Code Bank</p>
                                    </div>
                                </div>
                            </div>
                            <p class="text-sm text-gray-500 mt-4">Imbas kod QR untuk membuat pembayaran</p>
                        </div>
                    </div>
                </div>

                {{-- Terma & Syarat --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-amber-400 to-orange-400 px-6 py-4 flex justify-between items-center">
                        <h2 class="text-xl font-bold text-white">Terma & Syarat</h2>
                        <button class="text-white hover:text-amber-100 transition duration-200 p-1 rounded-lg hover:bg-white/10">
                            <i class="fas fa-edit"></i>
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="bg-gradient-to-br from-amber-50 to-orange-100 p-4 rounded-xl border border-amber-200 mb-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <i class="fas fa-file-contract text-amber-500 text-xl mr-3"></i>
                                    <div>
                                        <h3 class="font-medium text-gray-700">Terma & Syarat Surau</h3>
                                        <p class="text-sm text-gray-500">Dikemaskini: 15 Mac 2023</p>
                                    </div>
                                </div>
                                <button class="text-amber-500 hover:text-amber-600 p-2 rounded-lg hover:bg-amber-50 transition-colors">
                                    <i class="fas fa-download"></i>
                                </button>
                            </div>
                        </div>
                        <ul class="space-y-3 text-gray-700">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-3 flex-shrink-0"></i>
                                <span>Semua ahli kariah dikehendaki membayar yuran bulanan/tahunan seperti yang ditetapkan.</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-3 flex-shrink-0"></i>
                                <span>Pembayaran lewat dikenakan penalti sebanyak RM5 selepas 15 hari tempoh bayaran.</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-3 flex-shrink-0"></i>
                                <span>Sila pastikan kebersihan dijaga selepas menggunakan kemudahan surau.</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-3 flex-shrink-0"></i>
                                <span>Sebarang kerosakan hendaklah dilaporkan kepada AJK dengan segera.</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mt-1 mr-3 flex-shrink-0"></i>
                                <span>Surau tidak bertanggungjawab ke atas kehilangan barang peribadi.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <footer class="bg-gradient-to-r from-gray-50 to-gray-100 border-t border-gray-200 mt-12 p-6 rounded-xl text-center text-gray-500 text-sm">
            <div class="flex items-center justify-center">
                <i class="fas fa-mosque text-yellow-500 mr-2"></i>
                <span>&copy; {{ date('Y') }} Surau Al-Hidayah. Semua hak cipta terpelihara.</span>
            </div>
        </footer>
    </div>
</div>
@endsection