@extends('layouts.app')

@section('title', 'Urus Tuntutan Khairat - e-Khairat')

@section('content')
<div class="bg-gradient-to-br from-white to-gray-50 min-h-screen font-sans">
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        <!-- Header -->

        @if(!isset($tuntutan))
            <div class="bg-red-100 text-red-800 p-4 rounded">
                ❌ Data tuntutan tidak dihantar dari controller
            </div>
        @endif
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif


        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Urus Tuntutan Khairat</h1>
                <p class="text-gray-600 mt-2">Kelulusan dan pengesahan tuntutan ahli</p>
            </div>
            <div class="flex items-center space-x-4 mt-4 md:mt-0">
                <div class="bg-amber-100 text-amber-800 px-4 py-2 rounded-full font-medium">
                    <i class="fas fa-clock mr-2"></i>{{ $tuntutan->count() }} Tuntutan Menunggu
                </div>
            </div>
        </div>
        <!-- Tuntutan Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

@foreach($tuntutan as $item)

<div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-all duration-300">

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-red-500 to-red-600 p-4">
        <div class="flex justify-between items-center">
            <span class="text-white font-semibold">
                Tuntutan #T{{ str_pad($item->id, 6, '0', STR_PAD_LEFT) }}
            </span>

            <span class="bg-red-800 text-white text-xs px-2 py-1 rounded-full">
                {{ $item->status }}
            </span>
        </div>
    </div>

    <div class="p-6">

        {{-- MAKLUMAT PEMOHON --}}
        <div class="mb-6">
            <h3 class="font-bold text-gray-900 text-lg mb-3">Maklumat Pemohon</h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">Nama:</span>
                    <span class="font-semibold">{{ $item->nama_pewaris }}</span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-600">No. IC:</span>
                    <span class="font-semibold">{{ $item->ic_pewaris }}</span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-600">Telefon:</span>
                    <span class="font-semibold">{{ $item->telefon }}</span>
                </div>
            </div>
        </div>

        {{-- BUTIRAN TUNTUTAN --}}
        <div class="mb-6">
            <h3 class="font-bold text-gray-900 text-lg mb-3">Butiran Tuntutan</h3>
            <div class="space-y-2">

                <div class="flex justify-between">
                    <span class="text-gray-600">Nama Si Mati:</span>
                    <span class="font-semibold">{{ $item->nama_ahli }}</span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-600">Hubungan:</span>
                    <span class="font-semibold">
                        @if ($item->tanggungan && $item->tanggungan->hubungan === 'Ketua Keluarga')
                            Ahli Utama
                        @elseif ($item->tanggungan)
                            {{ $item->tanggungan->hubungan }}
                        @else
                            -
                        @endif
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-600">Tarikh Kematian:</span>
                    <span class="font-semibold">
                        {{ \Carbon\Carbon::parse($item->tarikh_meninggal)->format('d M Y') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- BUTTON (INI YANG KAU NAK) --}}
        <div class="flex space-x-3">
            <a href="{{ route('butiran.ahli', $item->user_id) }}"
               class="flex-1 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white py-3 rounded-xl font-semibold flex items-center justify-center gap-2">
                <i class="fas fa-check-circle"></i>
                Lihat Butiran Keluarga
            </a>
        </div>

    </div>
</div>

@endforeach

</div>

    </div>
</div>

@endsection