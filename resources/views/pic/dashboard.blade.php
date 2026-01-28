@extends('layouts.app')

@section('title', 'Dashboard - e-Khairat')

@section('content')

{{-- Flash message yang ringkas --}}
<div class="container mx-auto px-6 mt-6 max-w-7xl">
    @if(session('success'))
        <div class="bg-emerald-500 text-white px-6 py-3 rounded-lg shadow-sm mb-4 text-sm font-medium">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif
</div>

<div class="min-h-screen bg-gray-50 font-sans pb-12">
    <div class="container mx-auto px-6 py-5 max-w-7xl">
        
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Ringkasan Sistem</h1>
            <a href="/pic/IDlist" class="flex items-center gap-2 bg-white px-4 py-2 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 transition shadow-sm">
                <i class="fas fa-users-cog text-gray-400"></i>
                <span class="text-sm font-semibold">Pengurusan AJK</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            
            <div class="bg-slate-700 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-slate-300 text-xs font-bold uppercase tracking-widest mb-1">Jumlah Ahli</p>
                    <h3 class="text-4xl font-bold">{{ $jumlahAhli ?? 0 }}</h3>
                    <div class="flex gap-4 mt-4 text-xs font-medium opacity-90">
                        <span><i class="fas fa-male mr-1 text-blue-300"></i> {{ $jumlahLelaki ?? 0 }} Lelaki</span>
                        <span><i class="fas fa-female mr-1 text-pink-300"></i> {{ $jumlahPerempuan ?? 0 }} Wanita</span>
                    </div>
                </div>
                <i class="fas fa-users absolute -bottom-4 -right-2 text-8xl opacity-10 rotate-12"></i>
                <a href="/senaraiahli" class="block mt-6 text-xs font-bold text-slate-300 hover:text-white transition uppercase tracking-tighter">
                    Lihat Senarai <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            <div class="bg-[#F9D949] rounded-2xl p-6 text-[#443C20] shadow-lg relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-[#86762E] text-xs font-bold uppercase tracking-widest mb-1">Dana Terkumpul</p>
                    <h3 class="text-4xl font-bold">RM 0</h3>
                    <p class="text-[#86762E] text-[10px] mt-4 font-bold uppercase tracking-tight">Kutipan Tahun 2024</p>
                </div>
                <i class="fas fa-chart-line absolute -bottom-4 -right-2 text-8xl opacity-20 rotate-12"></i>
                <a href="/finance" class="block mt-6 text-xs font-bold text-[#86762E] hover:text-[#443C20] transition uppercase tracking-tighter">
                    Laporan Kewangan <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            <div class="bg-emerald-600 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-emerald-100 text-xs font-bold uppercase tracking-widest mb-1">Tuntutan Pending</p>
                    <h3 class="text-4xl font-bold">{{ $jumlahTuntutanPending }}</h3>
                    <p class="text-emerald-100 text-xs mt-4 font-medium italic">Perlu kelulusan segera</p>
                </div>
                <i class="fas fa-hand-holding-heart absolute -bottom-4 -right-2 text-8xl opacity-10 rotate-12"></i>
                <a href="/ajk/tuntutan" class="block mt-6 text-xs font-bold text-emerald-100 hover:text-white transition uppercase tracking-tighter">
                    Semak Sekarang <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
            <div class="lg:col-span-2 bg-white rounded-3xl border border-gray-100 p-8 shadow-sm">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-xl font-extrabold text-gray-800 tracking-tight">Tindakan Pantas</h2>
                    <div class="flex space-x-1">
                        <div class="h-1.5 w-1.5 bg-gray-200 rounded-full"></div>
                        <div class="h-1.5 w-6 bg-gray-200 rounded-full"></div>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-5">
                    <a href="/register" class="group flex flex-col items-center justify-center p-8 rounded-2xl bg-slate-100 hover:bg-slate-700 transition-all duration-300 shadow-sm hover:shadow-xl hover:-translate-y-1">
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-sm group-hover:scale-90 transition-transform duration-300">
                            <i class="fas fa-user-plus text-slate-600 text-xl"></i>
                        </div>
                        <span class="text-sm font-black text-slate-700 group-hover:text-white tracking-wide transition-colors">Tambah Ahli</span>
                    </a>

                    <a href="/ajk/profile" class="group flex flex-col items-center justify-center p-8 rounded-2xl bg-[#FEF3C7] hover:bg-[#F9D949] transition-all duration-300 shadow-sm hover:shadow-xl hover:-translate-y-1">
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-sm group-hover:scale-90 transition-transform duration-300">
                            <i class="fas fa-mosque text-amber-600 text-xl"></i>
                        </div>
                        <span class="text-sm font-black text-amber-900 tracking-wide transition-colors">Profil Surau</span>
                    </a>

                    <a href="/yuran" class="group flex flex-col items-center justify-center p-8 rounded-2xl bg-emerald-50 hover:bg-emerald-600 transition-all duration-300 shadow-sm hover:shadow-xl hover:-translate-y-1">
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-sm group-hover:scale-90 transition-transform duration-300">
                            <i class="fas fa-money-bill-wave text-emerald-600 text-xl"></i>
                        </div>
                        <span class="text-sm font-black text-emerald-900 group-hover:text-white tracking-wide transition-colors">Kutipan</span>
                    </a>

                    <a href="/report" class="group flex flex-col items-center justify-center p-8 rounded-2xl bg-blue-50 hover:bg-blue-600 transition-all duration-300 shadow-sm hover:shadow-xl hover:-translate-y-1">
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-sm group-hover:scale-90 transition-transform duration-300">
                            <i class="fas fa-chart-bar text-blue-600 text-xl"></i>
                        </div>
                        <span class="text-sm font-black text-blue-900 group-hover:text-white tracking-wide transition-colors">Laporan</span>
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-800 mb-6">Notifikasi</h2>
                    <div class="space-y-5">
                        <div class="flex gap-3">
                            <span class="w-2 h-2 bg-red-500 rounded-full mt-2 flex-shrink-0"></span>
                            <div>
                                <p class="text-sm font-bold text-gray-800">Tuntutan Baru</p>
                                <p class="text-xs text-gray-500 leading-tight">Ahmad Abdullah telah menghantar borang tuntutan.</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="w-2 h-2 bg-blue-500 rounded-full mt-2 flex-shrink-0"></span>
                            <div>
                                <p class="text-sm font-bold text-gray-800">Yuran Diterima</p>
                                <p class="text-xs text-gray-500 leading-tight">Kutipan sebanyak RM500 disahkan hari ini.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <button class="w-full mt-8 py-2 bg-gray-50 text-gray-500 text-xs font-bold rounded-lg hover:bg-gray-100 transition uppercase tracking-wider">
                    LIHAT SEMUA
                </button>
            </div>

        </div>
    </div>
</div>

@endsection