@extends('layouts.user')

@section('title', 'Ahli Khairat')

@section('content')

<div class="space-y-8">
    
    <!-- SUMMARY CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex items-center gap-5">
            <div class="p-4 bg-blue-50 rounded-2xl">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Jumlah Ahli</p>
                <p class="text-2xl font-bold text-gray-900">{{ $jumlahAhli }} Orang</p>
            </div>

        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex items-center gap-5">
            <div class="p-4 bg-amber-50 rounded-2xl">
                <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Jumlah Tuntutan</p>
                <p class="text-2xl font-bold text-gray-900">0 Rekod</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex items-center gap-5">
            <div class="p-4 bg-emerald-50 rounded-2xl">
                <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Status Terkini</p>
                <p class="text-lg font-bold text-emerald-600 italic">Tiada Aktif Tuntutan</p>
            </div>
        </div>
    </div>

    <!-- PROFIL -->
    <div class="mb-10">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight">Profil Ahli Keluarga</h2>
            <div class="h-1 w-20 bg-gold-500 rounded-full mt-2 hidden md:block"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- KAD KETUA KELUARGA -->
            <div class="group relative rounded-3xl border border-blue-100 bg-white shadow-xl shadow-blue-900/5 overflow-hidden transition-all duration-300 hover:-translate-y-2">
                <div class="absolute top-0 left-0 w-full h-2 bg-blue-500"></div>
                <div class="p-6">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="h-16 w-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center text-white font-bold text-xl shadow-lg ring-4 ring-blue-50">
                            AY
                        </div>
                        <div>
                    
                            <span class="inline-block mt-1 px-3 py-1 bg-blue-100 text-blue-700 text-[10px] font-bold rounded-full uppercase">
                                Ketua Keluarga
                            </span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex justify-between text-xs">
                            <span class="text-gray-400 uppercase">No. MyKad</span>
                            <span class="font-bold">
                                {{ $user->ahliKariah->ic ?? '-' }}
                            </span>
                        </div>

                        <div class="flex justify-between text-xs border-t pt-2">
                            <span class="text-gray-400 uppercase">Umur</span>
                            <span class="font-bold">
                                {{ $user->ahliKariah->umur ?? '-' }} Tahun
                            </span>
                        </div>


                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100">
                            <div class="flex justify-between mb-1">
                                <span class="text-[10px] font-bold text-emerald-600 uppercase">Sah Sehingga</span>
                                <span class="px-2 py-0.5 bg-emerald-200 text-emerald-800 text-[9px] font-black rounded-md">
                                    AKTIF
                                </span>
                            </div>
                            <p class="text-sm font-extrabold text-gray-800">31 Dis 2025</p>
                        </div>

                        @if($statusKetua === 'PENDING')
                            <div class="p-4 rounded-2xl bg-yellow-50 border border-yellow-200">
                                <span class="text-xs font-bold text-yellow-700">Tuntutan Sedang Diproses</span>
                            </div>

                        @elseif($statusKetua === 'APPROVED')
                            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200">
                                <span class="text-xs font-bold text-emerald-700">Tuntutan Diluluskan</span>
                            </div>

                        @elseif($statusKetua === 'REJECTED')
                            <div class="p-4 rounded-2xl bg-red-50 border border-red-200">
                                <span class="text-xs font-bold text-red-700">Tuntutan Ditolak</span>
                            </div>

                        @else
                            <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200">
                                <span class="text-xs font-bold text-gray-600">Tiada Tuntutan Dibuat</span>
                            </div>
                        @endif
                    </div>
                 @if($bolehMohonKetua)
                    <a href="{{ route('tuntutan.form', ['ahli_id' => $user->id]) }}"
                    class="mt-6 w-full py-3 rounded-2xl bg-gray-900 text-white text-xs font-bold uppercase tracking-widest text-center inline-block">
                        Mohon Tuntutan
                    </a>
                 @else
                    <div class="mt-6 w-full py-3 rounded-2xl bg-gray-200 text-gray-600 text-xs font-bold uppercase tracking-widest text-center">
                        Tuntutan Telah Dibuat
                    </div>
                 @endif

                </div>
            </div>

            <!-- CONTOH TANGGUNGAN -->
        @foreach($tanggungan as $t)
            <div class="group relative rounded-3xl border border-gray-100 bg-white shadow-lg overflow-hidden transition-all duration-300 hover:-translate-y-2">

                <div class="absolute top-0 left-0 w-full h-2
                    {{ $t->layak ? 'bg-emerald-400' : 'bg-red-400' }}"></div>

                <div class="p-6">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="h-16 w-16 bg-gradient-to-br
                            {{ $t->hubungan === 'ISTERI' || $t->hubungan === 'SUAMI'
                                ? 'from-pink-400 to-pink-600'
                                : 'from-blue-400 to-blue-600' }}
                            rounded-2xl flex items-center justify-center text-white font-bold text-xl shadow-lg ring-4 ring-gray-50">

                            {{ strtoupper(substr($t->nama,0,1)) }}{{ strtoupper(substr(strstr($t->nama,' '),1,1)) }}
                        </div>

                        <div>
                            <h3 class="font-bold text-gray-900 uppercase text-sm">{{ $t->nama }}</h3>
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-700 text-[10px] font-bold rounded-md uppercase">
                                {{ $t->hubungan }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between text-xs">
                            <span class="text-gray-400 uppercase">No. MyKad</span>
                            <span class="font-bold">{{ $t->ic_number }}</span>
                        </div>
                        <div class="flex justify-between text-xs border-t pt-2">
                            <span class="text-gray-400 uppercase">Umur</span>
                            <span class="font-bold">{{ $t->umur }} Tahun</span>
                        </div>

                          <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100">
                            <div class="flex justify-between mb-1">
                                <span class="text-[10px] font-bold text-emerald-600 uppercase">Sah Sehingga</span>
                                <span class="px-2 py-0.5 bg-emerald-200 text-emerald-800 text-[9px] font-black rounded-md">
                                    AKTIF
                                </span>
                            </div>
                            <p class="text-sm font-extrabold text-gray-800">31 Dis 2025</p>
                        </div>

                        @if($t->statusTuntutan === 'PENDING')
                            <div class="p-4 rounded-2xl bg-yellow-50 border border-yellow-200">
                                <span class="text-xs font-bold text-yellow-700">
                                    Tuntutan Sedang Diproses
                                </span>
                            </div>

                        @elseif($t->statusTuntutan === 'APPROVED')
                            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200">
                                <span class="text-xs font-bold text-emerald-700">
                                    Tuntutan Diluluskan
                                </span>
                            </div>

                        @elseif($t->statusTuntutan === 'REJECTED')
                            <div class="p-4 rounded-2xl bg-red-50 border border-red-200">
                                <span class="text-xs font-bold text-red-700">
                                    Tuntutan Ditolak
                                </span>
                            </div>

                        @else
                            <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200">
                                <span class="text-xs font-bold text-gray-600">
                                    Tiada Tuntutan Dibuat
                                </span>
                            </div>
                        @endif
                    </div>
                    @if($t->bolehMohon)
                        <a href="{{ route('tuntutan.form', ['ahli_id' => $t->id]) }}"
                        class="mt-6 w-full py-3 rounded-2xl bg-gray-900 text-white text-xs font-bold text-center block">
                            Mohon Tuntutan
                        </a>
                    @else
                        <div class="mt-6 w-full py-3 rounded-2xl bg-gray-200 text-gray-600 text-xs font-bold text-center">
                            Tuntutan Telah Dibuat
                        </div>
                    @endif
                </div>
            </div>
        @endforeach


        </div>
    </div>
</div>

@endsection