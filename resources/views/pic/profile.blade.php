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
                    <h1 class="text-2xl font-bold text-gray-800">
                        {{ optional(auth()->user()->masjid)->nama ?? 'Masjid belum ditetapkan' }}
                    </h1>
                    <p class="text-gray-500 mt-2">{{ auth()->user()->alamat }}, {{ auth()->user()->alamat2 }}</p>
                </div>
                <a href="/pic/editprofile">
                    <button class="bg-gradient-to-r from-yellow-500 to-amber-500 hover:from-yellow-600 hover:to-amber-600 text-white font-medium py-2.5 px-5 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg">
                        <i class="fas fa-cog mr-2"></i>Edit Profile
                    </button>
                </a>
            </div>
        </header>

        {{-- Tabs --}}
        <div x-data="{ tab: 'user' }" class="bg-white rounded-xl shadow-sm border border-gray-100">
            {{-- Tab buttons --}}
            <div class="flex border-b border-gray-200">
                <button 
                    @click="tab = 'user'" 
                    :class="tab === 'user' ? 'border-b-2 border-yellow-500 text-yellow-500' : 'text-gray-500'"
                    class="px-6 py-3 font-medium text-gray-500 hover:text-yellow-500 transition">
                    Manage User
                </button>
                <button 
                    @click="tab = 'masjid'" 
                    :class="tab === 'masjid' ? 'border-b-2 border-yellow-500 text-yellow-500' : 'text-gray-500'"
                    class="px-6 py-3 font-medium text-gray-500 hover:text-yellow-500 transition">
                    Masjid
                </button>
            </div>

            {{-- Tab content --}}
            <div class="p-6">
                {{-- Manage User Tab --}}
                <div x-show="tab === 'user'">
                    <h2 class="text-xl font-bold mb-4">Maklumat User</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-gray-600">Nama:</p>
                            <p class="font-medium">{{ auth()->user()->nama }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Email:</p>
                            <p class="font-medium">{{ auth()->user()->email }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">IC Number:</p>
                            <p class="font-medium">{{ auth()->user()->ic_number }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Telefon:</p>
                            <p class="font-medium">{{ auth()->user()->telefon_bimbit ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Masjid Tab --}}
                <div x-show="tab === 'masjid'">
                    <h2 class="text-xl font-bold mb-4">Maklumat Masjid</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-gray-600">Nama Masjid:</p>
                            <p class="font-medium">{{ optional(auth()->user()->masjid)->nama ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Alamat:</p>
                            <p class="font-medium">{{ auth()->user()->alamat }}, {{ auth()->user()->alamat2 }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Yuran Tahunan:</p>
                            <p class="font-medium">RM {{ number_format($harga->bayaran_tahunan ?? 0, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Yuran Pendaftaran:</p>
                            <p class="font-medium">RM {{ number_format($harga->yuran_pendaftaran ?? 0, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Bank:</p>
                            <p class="font-medium">{{ $bank->nama_bank ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Nama Akaun:</p>
                            <p class="font-medium">{{ $bank->nama_akaun ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">No Akaun:</p>
                            <p class="font-medium">{{ $bank->no_akaun ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Alpine.js untuk toggle tab --}}
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection
