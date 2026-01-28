@extends('layouts.user')

@section('title', 'Tuntutan Khairat')

@section('content')
<div class="container mx-auto ">

    <div class="  min-h-screen">
        <div class="relative mb-4">
            <div class="grid grid-cols-2 gap-4 rounded-3xl overflow-hidden shadow-lg  p-4">
                <!-- HEADER DALAM CARD -->
                    <div class="col-span-1 relative bg-gradient-to-r from-[#2c7a7b] to-[#fbd38d] rounded-3xl shadow-xl p-6 overflow-hidden border border-white/10">

                        <div class="relative z-10"> <div class="relative flex flex-col md:flex-row md:justify-between md:items-start gap-4">
                            
                            <div class="flex-1">
                                <h1 class="text-2xl md:text-4xl font-extrabold tracking-tight text-white drop-shadow-sm">
                                    Selamat Datang,
                                </h1>
                                
                                <p class="text-lg md:text-xl mt-1 text-white/90">
                                    <span class="font-bold border-b-2 border-white/50 pb-0.5 capitalize">
                                        {{ strtolower($user->nama) }}
                                    </span>
                                </p>

                                <div class="mt-6">
                                    <p class="text-xs md:text-sm font-medium uppercase tracking-[0.2em] text-white/70">
                                        Pendaftaran Di Bawah:
                                    </p>
                                    
                                    <div class="mt-2 inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-md rounded-2xl border border-white/30">
                                        <svg class="w-4 h-4 mr-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                        <span class="text-sm md:text-base font-bold text-white tracking-wide">
                                            @if($user->ahliKariah?->masjid)
                                                {{ strtoupper($user->ahliKariah->masjid->nama) }}
                                            @else
                                                TIADA REKOD MASJID
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="absolute top-[-30px] right-[-40px] opacity-40 md:opacity-100 group-hover:scale-110 transition-transform duration-500">
                                <img src="https://www.pngall.com/wp-content/uploads/4/Islam-Mosque-PNG-Pic.png" alt="Mosque Icon"
                                    class="w-48 h-48 md:w-56 md:h-56 object-contain drop-shadow-2xl brightness-110">
                            </div>
                        </div>
                    </div>
                </div>




                <!-- CONTENT -->
              <div class="col-span-1 relative bg-gradient-to-r from-[#2c7a7b] to-[#fbd38d] rounded-3xl shadow-lg text-white p-6 overflow-hidden border border-white/10">

                <div class="relative z-10 flex flex-col md:flex-row md:justify-between md:items-center gap-4">

                    <div class="flex-1">
                        <p class="text-xs uppercase tracking-[0.2em] text-white/70 font-bold mb-1">
                            Status Keahlian
                        </p>

                        <div class="flex items-center gap-3 mb-6">
                            <span class="text-4xl md:text-5xl font-extrabold tracking-tighter drop-shadow-md
                                {{ Auth::guard('web')->user()->status === 'ACTIVE'
                                    ? 'text-emerald-300'
                                    : 'text-red-300' }}">
                                {{ Auth::guard('web')->user()->status }}
                            </span>
                        </div>

                        @php
                            $start = new DateTime($user->membership_start);
                            $end = new DateTime($user->membership_end);
                            $today = new DateTime();

                            if ($today < $start) {
                                $percent = 0;
                                $daysLeft = $start->diff($end)->days;
                            } elseif ($today > $end) {
                                $percent = 100;
                                $daysLeft = 0;
                            } else {
                                $totalDays = $start->diff($end)->days;
                                $passedDays = $start->diff($today)->days;
                                $percent = round(($passedDays / max($totalDays, 1)) * 100);
                                $daysLeft = $today->diff($end)->days;
                            }
                        @endphp

                        <div class="mb-2 flex items-center justify-between text-xs font-bold text-white/90 w-72 tracking-wide">
                            <span class="bg-black/10 px-2 py-0.5 rounded">{{ $start->format('d M Y') }}</span>
                            <span class="bg-black/10 px-2 py-0.5 rounded">{{ $end->format('d M Y') }}</span>
                        </div>

                        <div class="w-72 bg-black/20 rounded-full h-3 p-[2px] backdrop-blur-sm">
                            <div class="bg-gradient-to-r from-emerald-400 to-green-300 h-full rounded-full transition-all duration-700 shadow-[0_0_10px_rgba(52,211,153,0.5)]"
                                style="width: {{ $percent }}%;"></div>
                        </div>

                        <p class="text-sm mt-2 font-bold flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span class="text-white">
                                @if($daysLeft === 0)
                                    <span class="text-red-200">Tempoh telah tamat</span>
                                @else
                                    <span class="text-white">{{ $daysLeft }}</span> <span class="text-white/80 font-medium">Hari lagi</span>
                                @endif
                            </span>
                        </p> 
                    </div>

                    <div class="absolute top-[-20px] right-[-30px] pointer-events-none">
                        <img src="{{ asset('images/jam.png') }}"
                            alt="Header Image"
                            class="w-52 h-52 object-cover drop-shadow-2xl brightness-110">
                    </div>

                </div>
            </div>
            </div>
          <!-- SECTION: 4 CARD INFO -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">

                <!-- LEFT: 4 CARD (2x2) -->
                <div class="lg:col-span-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- CARD 1: Jumlah Ahli -->
                          <div class="bg-gradient-to-br from-amber-50 to-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-amber-100 flex flex-col justify-between h-full">
    
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <p class="text-sm text-amber-700 font-bold uppercase tracking-wider">Tempoh Berdaftar</p>
                            </div>
                            <div class="p-2 bg-amber-100 rounded-xl shadow-inner">
                                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h3 class="text-4xl font-extrabold text-gray-800 tracking-tight">
                                2 <span class="text-xl font-semibold text-gray-500">Tahun</span>
                            </h3>
                        </div>

                        <div class="pt-4 border-t border-amber-100/50">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></div>
                                <p class="text-xs font-medium text-gray-500 uppercase tracking-tighter">Tarikh Tamat Keahlian:</p>
                            </div>
                            
                            @if($user->membership_end)
                                <div class="mt-1 flex items-center gap-1.5">
                                    <span class="text-sm font-bold text-gray-700">
                                        {{ date('d', strtotime($user->membership_end)) }}
                                    </span>
                                    <span class="text-sm font-semibold text-gray-600">
                                        {{ date('M Y', strtotime($user->membership_end)) }}
                                    </span>
                                    <span class="text-[10px] px-1.5 py-0.5 bg-gray-100 text-gray-500 rounded font-medium">
                                        {{ date('l', strtotime($user->membership_end)) }}
                                    </span>
                                </div>
                            @else
                                <div class="mt-1">
                                    <span class="text-sm font-medium text-gray-400 italic">Tiada rekod tamat</span>
                                </div>
                            @endif
                        </div>
                    </div>

                        <!-- CARD 2: Status Khairat -->
                        <div class="bg-gradient-to-br from-blue-50 to-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-blue-100">
                                <div class="flex items-center justify-between mb-2">
                                    <p class="text-sm text-gray-600 font-medium">Jumlah Ahli</p>
                                    <div class="p-2 bg-blue-100 rounded-lg">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <h3 class="text-3xl font-bold text-gray-800">
                                    {{ ($user->tanggungan ? $user->tanggungan->count() + 1 : 1) }}
                                </h3>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="text-center p-3 bg-gradient-to-br from-emerald-50 to-white rounded-xl border border-emerald-100">
                                        <div class="text-2xl font-bold text-emerald-700">1</div>
                                        <div class="text-xs text-gray-600 mt-1">Ketua</div>
                                    </div>
                                    <div class="text-center p-3 bg-gradient-to-br from-blue-50 to-white rounded-xl border border-blue-100">
                                        <div class="text-2xl font-bold text-blue-700">{{ $user->tanggungan ? $user->tanggungan->count() : 0 }}</div>
                                        <div class="text-xs text-gray-600 mt-1">Tanggungan</div>
                                    </div>
                                </div>
                                <div class="pt-3 border-t border-emerald-100/50 flex justify-end">
                                    <a href="/ahli-keluarga" class="text-[11px] font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1 group transition-colors">
                                        KLIK UNTUK INFO LANJUT
                                        <svg class="w-3 h-3 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                        </svg>
                                    </a>
                                </div>
                        </div>

                        <!-- CARD 3: Status keahlian -->
                        <div class="bg-gradient-to-br from-emerald-50 to-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-emerald-100 flex flex-col justify-between h-full relative overflow-hidden">
    
                            <div class="absolute -right-4 -top-4 w-20 h-20 bg-emerald-500/5 rounded-full"></div>
                                <div class="flex items-center justify-between mb-4">
                                    <p class="text-sm text-emerald-700 font-bold uppercase tracking-wider">Status Bayaran Khairat</p>
                                    <div class="p-2 {{ $statusAktif ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-600' }} rounded-xl">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-tighter">Tahun</p>
                                    <h3 class="text-3xl font-extrabold text-gray-800 leading-tight">2026</h3>
                                    
                                    <div class="mt-2 inline-flex items-center gap-1.5 px-3 py-1 rounded-lg {{ $statusAktif ? 'bg-emerald-500 text-white' : 'bg-red-500 text-white' }} text-xs font-bold shadow-sm">
                                        {{ $statusAktif ? 'SELESAI' : 'TERTUNGGAK' }}
                                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-emerald-100/50 flex justify-end">
                                    <a href="#" class="text-[11px] font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1 group transition-colors">
                                        KLIK UNTUK INFO LANJUT
                                        <svg class="w-3 h-3 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                        </svg>
                                    </a>
                                </div>
                        </div>
                        <!-- CARD 4: Tuntutan -->
                        <div class="bg-gradient-to-br from-purple-50 to-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-purple-100">
                            <div class="flex items-center justify-between mb-2">
                                <p class="text-sm text-gray-600 font-medium">Status Tuntutan</p>
                                <div class="p-2 bg-purple-100 rounded-lg">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                </div>
                            </div>
                            
                            @if($tuntutanAhli)
                                <div class="flex items-center justify-between">
                                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold
                                        @if($tuntutanAhli->status === 'PENDING')
                                            bg-gradient-to-r from-amber-100 to-amber-50 text-amber-700 border border-amber-200
                                        @elseif($tuntutanAhli->status === 'APPROVED')
                                            bg-gradient-to-r from-emerald-100 to-emerald-50 text-emerald-700 border border-emerald-200
                                        @elseif($tuntutanAhli->status === 'REJECTED')
                                            bg-gradient-to-r from-red-100 to-red-50 text-red-700 border border-red-200
                                        @endif shadow-sm">
                                        <span class="w-2 h-2 rounded-full 
                                            @if($tuntutanAhli->status === 'PENDING') bg-amber-500
                                            @elseif($tuntutanAhli->status === 'APPROVED') bg-emerald-500
                                            @else bg-red-500 @endif"></span>
                                        {{ ucfirst(strtolower($tuntutanAhli->status)) }}
                                    </span>
                                    <span class="text-xs text-gray-500">{{ date('d/m', strtotime($tuntutanAhli->created_at)) }}</span>
                                </div>
                            @else
                                <div class="flex items-center justify-between">
                                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold bg-gradient-to-r from-gray-100 to-gray-50 text-gray-600 border border-gray-200 shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6"></path>
                                        </svg>
                                        Tiada Tuntutan
                                    </span>
                                </div>
                            @endif
                            <div class="mt-4 pt-4">
                                <a href="/senaraiahli"
                                class="text-sm text-amber-600 font-medium hover:text-amber-700 hover:underline transition-colors duration-200 flex items-center justify-end">
                                    Klik untuk buat tuntutan
                                    <i class="fas fa-arrow-right ml-1 text-xs"></i>
                                </a>
                            </div>
                        </div>
                </div>
            </div>

                <!-- RIGHT: RUMUSAN AKAUN -->
                <div class="bg-gradient-to-br from-white to-gray-50 rounded-3xl shadow-xl p-6 h-[500px] border border-gray-200 flex flex-col">
                    <div class="flex items-center justify-between mb-6 flex-shrink-0">
                        <h3 class="text-xl font-bold text-gray-800">Rumusan Aktiviti</h3>
                        <div class="p-2 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="overflow-y-auto pr-2 space-y-6 custom-scrollbar">
                        
                        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                            <p class="text-xs font-semibold text-blue-600 uppercase tracking-wider mb-2">Info Keluarga</p>
                            <div class="space-y-1">
                                <h4 class="text-sm font-bold text-gray-700">Ketua Keluarga: <span class="font-normal text-gray-600">Ahmad bin Zulkifli</span></h4>
                                <div class="text-sm text-gray-700 font-bold">
                                    Tanggungan:
                                    <ul class="list-disc list-inside font-normal text-gray-600 ml-2 mt-1">
                                        <li>Siti Aminah (Isteri)</li>
                                        <li>Muhammad Ali (Anak)</li>
                                        <li>Nur Fatimah (Anak)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <hr class="border-gray-100">

                        <div class="space-y-3">
                            <p class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Aktiviti ACC</p>
                            
                            <div class="flex items-center p-3 bg-blue-50 rounded-xl border border-blue-100">
                                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white mr-4">1</div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">Bengkel Kemahiran IT</p>
                                    <p class="text-xs text-gray-500">15 Jan 2024 • Selesai</p>
                                </div>
                            </div>

                            <div class="flex items-center p-3 bg-white rounded-xl border border-gray-100 shadow-sm">
                                <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 mr-4">2</div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">Sumbangan Bakul Makanan</p>
                                    <p class="text-xs text-gray-500">10 Feb 2024 • Dalam Proses</p>
                                </div>
                            </div>

                            <div class="flex items-center p-3 bg-white rounded-xl border border-gray-100 shadow-sm">
                                <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 mr-4">3</div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">Program Motivasi Pelajar</p>
                                    <p class="text-xs text-gray-500">22 Feb 2024 • Akan Datang</p>
                                </div>
                            </div>

                            <div class="flex items-center p-3 bg-white rounded-xl border border-gray-100 shadow-sm opacity-60">
                                <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 mr-4">4</div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">Saringan Kesihatan Komuniti</p>
                                    <p class="text-xs text-gray-500">Mac 2024 • Perancangan</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@endsection