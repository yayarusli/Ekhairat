@extends('layouts.app')

@section('content')

    <div class="container mx-auto px-4 py-10">
        {{-- Header --}}
        <header class="bg-white rounded-xl shadow-sm p-6 mb-8 border border-gray-100">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Edit Profil Surau Al-Hidayah</h1>
                    <p class="text-gray-500 mt-2">Kemaskini maklumat surau, tetapan pembayaran dan maklumat AJK</p>
                </div>
                <div class="flex space-x-3 mt-4 md:mt-0">
                    <button class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-medium py-2.5 px-5 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg">
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button class="bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white font-medium py-2.5 px-5 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                    </button>
                </div>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Kiri (Tetapan & AJK) --}}
            <div class="lg:col-span-2 space-y-8">

                {{-- Maklumat Surau --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-purple-500 to-indigo-500 px-6 py-4">
                        <h2 class="text-xl font-bold text-white">Maklumat Surau</h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Surau</label>
                                <input type="text" value="Surau Al-Hidayah" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">No. Pendaftaran</label>
                                <input type="text" value="SU-2023-001" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Surau</label>
                                <textarea rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors">No. 123, Jalan Damai, Taman Harmoni, 43000 Kajang, Selangor</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">No. Telefon Surau</label>
                                <input type="text" value="03-8736 1234" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email Surau</label>
                                <input type="email" value="surau.alhidayah@example.com" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tetapan Pembayaran --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-yellow-500 to-amber-500 px-6 py-4">
                        <h2 class="text-xl font-bold text-white">Tetapan Pembayaran</h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-gradient-to-br from-blue-50 to-sky-100 p-5 rounded-xl border border-blue-200">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <h3 class="font-medium text-gray-700">Bayaran Bulanan</h3>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-1 rounded-full mr-2">Aktif</span>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" class="sr-only peer" checked>
                                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                                        </label>
                                    </div>
                                </div>
                                <div class="relative">
                                    <span class="absolute left-3 top-3 text-gray-500">RM</span>
                                    <input type="number" value="20.00" step="0.01" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                </div>
                                <p class="text-sm text-gray-500 mt-2">Per rumah sebulan</p>
                            </div>
                            <div class="bg-gradient-to-br from-amber-50 to-orange-100 p-5 rounded-xl border border-amber-200">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <h3 class="font-medium text-gray-700">Bayaran Tahunan</h3>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-1 rounded-full mr-2">Aktif</span>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" class="sr-only peer" checked>
                                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                                        </label>
                                    </div>
                                </div>
                                <div class="relative">
                                    <span class="absolute left-3 top-3 text-gray-500">RM</span>
                                    <input type="number" value="220.00" step="0.01" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-colors">
                                </div>
                                <p class="text-sm text-gray-500 mt-2">Per rumah setahun</p>
                            </div>
                        </div>
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Maklumat Tambahan Pembayaran</label>
                            <textarea rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors">Pembayaran boleh dibuat secara tunai di surau atau melalui transfer bank. Bayaran tahunan mendapat diskaun RM20 berbanding bayaran bulanan.</textarea>
                        </div>
                    </div>
                </div>

                {{-- Maklumat AJK --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-gray-600 to-gray-700 px-6 py-4 flex justify-between items-center">
                        <h2 class="text-xl font-bold text-white">Maklumat AJK Surau</h2>
                        <button class="text-white hover:text-gray-200 transition duration-200 p-2 rounded-lg hover:bg-white/10">
                            <i class="fas fa-plus mr-1"></i> Tambah AJK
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
                                        <th class="px-4 py-3 font-semibold">Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="bg-white border-b border-gray-200 hover:bg-blue-50 transition-colors">
                                        <td class="px-4 py-3">
                                            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                                <option selected>Pengerusi</option>
                                                <option>Naib Pengerusi</option>
                                                <option>Bendahari</option>
                                                <option>Setiausaha</option>
                                                <option>AJK Biasa</option>
                                            </select>
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="text" value="Ahmad bin Hassan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="text" value="012-345 6789" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        </td>
                                        <td class="px-4 py-3">
                                            <button class="text-red-500 hover:text-red-700 p-1">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b border-gray-200 hover:bg-amber-50 transition-colors">
                                        <td class="px-4 py-3">
                                            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                                <option>Pengerusi</option>
                                                <option selected>Naib Pengerusi</option>
                                                <option>Bendahari</option>
                                                <option>Setiausaha</option>
                                                <option>AJK Biasa</option>
                                            </select>
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="text" value="Siti binti Abdullah" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="text" value="013-456 7890" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        </td>
                                        <td class="px-4 py-3">
                                            <button class="text-red-500 hover:text-red-700 p-1">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b border-gray-200 hover:bg-blue-50 transition-colors">
                                        <td class="px-4 py-3">
                                            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                                <option>Pengerusi</option>
                                                <option>Naib Pengerusi</option>
                                                <option selected>Bendahari</option>
                                                <option>Setiausaha</option>
                                                <option>AJK Biasa</option>
                                            </select>
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="text" value="Mohd Faiz bin Ismail" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="text" value="014-567 8901" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        </td>
                                        <td class="px-4 py-3">
                                            <button class="text-red-500 hover:text-red-700 p-1">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b border-gray-200 hover:bg-amber-50 transition-colors">
                                        <td class="px-4 py-3">
                                            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                                <option>Pengerusi</option>
                                                <option>Naib Pengerusi</option>
                                                <option>Bendahari</option>
                                                <option selected>Setiausaha</option>
                                                <option>AJK Biasa</option>
                                            </select>
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="text" value="Nurul Huda binti Kamal" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="text" value="015-678 9012" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        </td>
                                        <td class="px-4 py-3">
                                            <button class="text-red-500 hover:text-red-700 p-1">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6">
                            <h3 class="font-medium text-gray-700 mb-3 flex items-center">
                                <i class="fas fa-file-alt text-gray-600 mr-2"></i>
                                Dokumen Berkaitan:
                            </h3>
                            <div class="flex flex-wrap gap-3 mb-4">
                                <span class="inline-flex items-center bg-white border border-gray-300 text-gray-800 text-sm font-medium px-4 py-2 rounded-lg hover:bg-blue-50 transition-colors">
                                    <i class="fas fa-file-pdf text-red-500 mr-2"></i> Sijil_Pendaftaran.pdf
                                    <button class="text-red-500 hover:text-red-700 ml-2">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </span>
                                <span class="inline-flex items-center bg-white border border-gray-300 text-gray-800 text-sm font-medium px-4 py-2 rounded-lg hover:bg-amber-50 transition-colors">
                                    <i class="fas fa-file-word text-blue-500 mr-2"></i> Senarai_AJK.docx
                                    <button class="text-red-500 hover:text-red-700 ml-2">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </span>
                                <span class="inline-flex items-center bg-white border border-gray-300 text-gray-800 text-sm font-medium px-4 py-2 rounded-lg hover:bg-blue-50 transition-colors">
                                    <i class="fas fa-file-image text-green-500 mr-2"></i> Gambar_Surau.jpg
                                    <button class="text-red-500 hover:text-red-700 ml-2">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </span>
                            </div>
                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center">
                                <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2"></i>
                                <p class="text-gray-500">Seret fail ke sini atau <label for="file-upload" class="text-blue-500 cursor-pointer hover:underline">pilih fail</label></p>
                                <input id="file-upload" type="file" class="hidden">
                                <p class="text-xs text-gray-400 mt-2">PDF, DOC, JPG, PNG (Maksimum: 5MB)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kanan (Bank + T&C) --}}
            <div class="space-y-8">
                {{-- Bank --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-sky-500 to-blue-500 px-6 py-4">
                        <h2 class="text-xl font-bold text-white">Maklumat Bank</h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Bank</label>
                                <select class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-colors">
                                    <option selected>Bank Islam Malaysia Berhad</option>
                                    <option>Maybank</option>
                                    <option>CIMB Bank</option>
                                    <option>RHB Bank</option>
                                    <option>Bank Muamalat</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Akaun</label>
                                <input type="text" value="Surau Al-Ikhlas" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-colors">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nombor Akaun</label>
                                <input type="text" value="12-345-6789-0" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-colors">
                            </div>
                        </div>
                        <div class="mt-6">
                            <h3 class="font-medium text-gray-700 mb-4 flex items-center justify-center">
                                <i class="fas fa-qrcode text-sky-500 mr-2"></i>
                                QR Code Bank
                            </h3>
                            <div class="bg-gradient-to-br from-sky-50 to-blue-100 p-6 rounded-xl border border-sky-200 text-center">
                                <div class="w-48 h-48 bg-white flex items-center justify-center border-2 border-dashed border-sky-300 rounded-lg mx-auto">
                                    <div class="text-center">
                                        <i class="fas fa-qrcode text-5xl text-sky-400 mb-3"></i>
                                        <p class="text-sm text-sky-600 font-medium">QR Code Bank</p>
                                    </div>
                                </div>
                                <button class="mt-4 bg-gradient-to-r from-sky-500 to-blue-500 hover:from-sky-600 hover:to-blue-600 text-white font-medium py-2.5 px-5 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg w-full">
                                    <i class="fas fa-upload mr-2"></i>Muat Naik QR Code
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Terma & Syarat --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-amber-400 to-orange-400 px-6 py-4">
                        <h2 class="text-xl font-bold text-white">Terma & Syarat</h2>
                    </div>
                    <div class="p-6">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tarikh Kemaskini</label>
                            <input type="date" value="2023-03-15" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-colors">
                        </div>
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
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kandungan Terma & Syarat</label>
                            <textarea rows="10" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-colors">Semua ahli kariah dikehendaki membayar yuran bulanan/tahunan seperti yang ditetapkan.

Pembayaran lewat dikenakan penalti sebanyak RM5 selepas 15 hari tempoh bayaran.

Sila pastikan kebersihan dijaga selepas menggunakan kemudahan surau.

Sebarang kerosakan hendaklah dilaporkan kepada AJK dengan segera.

Surau tidak bertanggungjawab ke atas kehilangan barang peribadi.</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <footer class="bg-gradient-to-r from-gray-50 to-gray-100 border-t border-gray-200 mt-12 p-6 rounded-xl text-center text-gray-500 text-sm">
            <div class="flex items-center justify-center">
                <i class="fas fa-mosque text-yellow-500 mr-2"></i>
                <span>&copy; 2023 Surau Al-Hidayah. Semua hak cipta terpelihara.</span>
            </div>
        </footer>
    </div>

@endsection