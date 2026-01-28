@extends ('layouts.app')
@section('title', 'Details Khairat')
@section ('content')

<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: '#1e40af',
                    secondary: '#3b82f6',
                    accent: '#f59e0b',
                    success: '#10b981',
                    warning: '#f59e0b',
                    danger: '#ef4444',
                    light: '#f8fafc',
                    dark: '#1e293b'
                }
            }
        }
    }
</script>

<div class="container mx-auto px-4 py-8">

    <!-- Header dengan navigasi kembali -->
    <header class="mb-8">
        <div class="flex items-center mb-4">
            <a href="/list" class="flex items-center text-primary hover:text-secondary transition-colors mr-4">
                <i class="fas fa-arrow-left mr-2"></i>
                <span>Kembali ke Senarai</span>
            </a>
            <div class="h-6 w-px bg-gray-300 mx-4"></div>
            <h1 class="text-2xl font-bold text-dark">Butiran Keluarga</h1>
        </div>

        <!-- Maklumat Ketua Keluarga -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between">
                <div class="flex items-center mb-4 md:mb-0">
                    <div class="flex-shrink-0 h-16 w-16 bg-gradient-to-r from-primary to-secondary rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-sm mr-4">
                        AM
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">{{ $ahli->nama }}</h2>
                        <p class="text-gray-600">
                            Ketua Keluarga • {{ $ahli->ic_number }} • {{ $ahli->telefon_bimbit }}
                        </p>
                        <p class="text-gray-500 text-sm">{{ $ahli->alamat }}</p>
                    </div>
                </div>
                <div class="bg-green-50 border border-green-200 rounded-lg px-4 py-3">
                    <p class="text-green-800 font-medium">
                        Status Keluarga:
                        <span class="font-bold">{{ $ahli->status ?? 'TIDAK AKTIF' }}</span>
                    </p>
                </div>
                <div class="flex justify-end mt-4 md:mt-0">
                   <a href="{{ route('khairat.manual', $ahli->id) }}"
                        class="inline-flex items-center gap-2 bg-accent hover:bg-warning
                            text-white font-semibold px-5 py-3 rounded-xl shadow transition-all">

                        <i class="fas fa-file-invoice-dollar"></i>
                        Tuntutan Manual
                    </a>

                </div>

           </div>
        </div>
    </header>

     <!-- Progress Payment Table Section -->

    <div class="bg-white rounded-xl shadow-sm mb-8 overflow-hidden">
    <div class="border-b border-gray-200 px-6 py-4">
        <h2 class="text-lg font-semibold text-gray-800">
            Progress Pembayaran Khairat
        </h2>
        <p class="text-sm text-gray-600">
            Senarai tuntutan yang telah diluluskan
        </p>
    </div>
    <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700">Tarikh Kelulusan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700">IC Penerima</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700">Nama Penerima</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700">Dokumen</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700">No Akaun</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700">Jumlah Bayar (RM)</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700">Resit</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700">Tindakan</th>
                </tr>
            </thead>

           <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pembayaran as $bayar)
                    <tr>

                        <td class="px-6 py-4 text-sm">
                            {{ $bayar->tarikh_kelulusan?->format('d/m/Y') ?? '-' }}
                        </td>

                        <td class="px-6 py-4 text-sm">
                            {{ $bayar->ic_penerima ?? '-' }}
                        </td>

                        <td class="px-6 py-4 text-sm">
                            {{ $bayar->nama_penerima ?? '-' }}
                        </td>

                        <td class="px-6 py-4 text-sm">
                            @php $doc = $bayar->tuntutan->dokumen ?? null; @endphp
                            @if($doc)
                                <div class="flex gap-2">
                                    @if($doc->sijil_kematian)
                                        <a href="{{ asset($doc->sijil_kematian) }}" download>📄</a>
                                    @endif
                                    @if($doc->ic_pewaris)
                                        <a href="{{ asset($doc->ic_pewaris) }}" download>📄</a>
                                    @endif
                                    @if($doc->bukti_bank)
                                        <a href="{{ asset($doc->bukti_bank) }}" download>📄</a>
                                    @endif
                                </div>
                            @else
                                -
                            @endif
                        </td>

                        @if($bayar->status === 'PROCESSING')
                        <form action="{{ route('pembayaran.update', $bayar->id) }}"
                            method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                        @endif

                        <td class="px-6 py-4 text-sm">
                            @if($bayar->status === 'PROCESSING')
                                <input type="text" name="no_akaun"
                                    class="border rounded px-2 py-1 w-full"
                                    value="{{ old('no_akaun', $bayar->no_akaun) }}" required>
                            @else
                                {{ $bayar->no_akaun ?? '-' }}
                            @endif
                        </td>

                        <td class="px-6 py-4 text-sm">
                            @if($bayar->status === 'PROCESSING')
                                <input type="number" step="0.01" name="jumlah_bayar"
                                    class="border rounded px-2 py-1 w-full"
                                    value="{{ old('jumlah_bayar', $bayar->jumlah_bayar) }}" required>
                            @else
                                {{ number_format($bayar->jumlah_bayar, 2) }}
                            @endif
                        </td>

                        <td class="px-6 py-4 text-sm">
                            @if($bayar->status === 'PROCESSING')
                                <input type="file" name="resit_bayaran"
                                    accept="image/*,application/pdf" required>
                            @else
                                @if($bayar->resit_bayaran)
                                    <a href="{{ asset($bayar->resit_bayaran) }}" target="_blank">Lihat</a>
                                @else
                                    -
                                @endif
                            @endif
                        </td>

                        <td class="px-6 py-4 text-sm">
                            @if($bayar->status === 'PROCESSING')
                                <button type="submit"
                                        class="bg-green-600 text-white px-4 py-2 rounded">
                                    Simpan
                                </button>
                            @else
                                <span class="text-green-600 font-medium">SELESAI</span>
                            @endif
                        </td>

                        @if($bayar->status === 'PROCESSING')
                        </form>
                        @endif

                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center px-6 py-4 text-gray-500">
                            Tiada rekod pembayaran
                        </td>
                    </tr>
                    @endforelse
            </tbody>


        </table>

    </div>

    </div>

    <h2 class="text-xl font-bold text-dark mb-6">Senarai Ahli Keluarga</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    
    {{-- ================= USER UTAMA ================= --}}
    @php
        if ($ahli->statususer === 'BERKELUARGA') {
            $role = 'Ketua Keluarga';
            $border = 'border-l-4 border-l-blue-500';
            $avatar = 'bg-gradient-to-br from-blue-500 to-blue-600';
            $badge = 'bg-blue-100 text-blue-700';
        } else {
            $role = 'Tunggal';
            $border = 'border-l-4 border-l-blue-500';
            $avatar = 'bg-gradient-to-br from-blue-500 to-blue-600';
            $badge = 'bg-blue-100 text-blue-700';
        }

        $initials = collect(explode(' ', $ahli->nama))
            ->map(fn($n) => strtoupper(substr($n, 0, 1)))
            ->take(2)
            ->implode('');

        $statusAktif = $ahli->status === 'ACTIVE';
        $statusAhli = $tuntutan->status ?? null;
        $isPending = $statusAhli === 'PENDING';
        $isApproved = $statusAhli === 'APPROVED';
        $isRejected = $statusAhli === 'REJECTED';
    @endphp

    <div class="
        bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl
        {{ $border }}
        {{ $isPending ? 'ring-2 ring-red-200 bg-red-50' : '' }}
        {{ $isApproved ? 'opacity-80 grayscale' : '' }}
        {{ $isRejected || !$statusAhli ? '' : '' }}
    ">
        <!-- Header with avatar -->
        <div class="p-5 border-b border-gray-100">
            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-4">
                    <div class="{{ $avatar }} h-14 w-14 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-md">
                        {{ $initials }}
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">{{ $ahli->nama }}</h3>
                        <div class="flex items-center space-x-2 mt-1">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                                {{ $role }}
                            </span>
                            @if($isPending)
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700 animate-pulse">
                                ⚠️ PENDING
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
                
                @if($isApproved)
                <div class="bg-green-50 p-2 rounded-lg">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                @endif
            </div>
        </div>

        <!-- Status Cards -->
        <div class="p-5 space-y-4 {{ $isApproved ? 'text-gray-400' : '' }}">
            <!-- Membership Status -->
          <div class="bg-gradient-to-r from-blue-50 to-white border border-blue-100 rounded-lg p-4
                {{ $isApproved ? 'bg-gray-100 border-gray-200 text-gray-400' : '' }}">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center">
                        <div class="
                            p-2 rounded-lg mr-3
                            {{ $isApproved ? 'bg-gray-200' : 'bg-blue-100' }}">
                            <svg class="
                                w-4 h-4
                                {{ $isApproved ? 'text-gray-500' : 'text-blue-600' }}
                            " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="font-medium {{ $isApproved ? 'text-gray-500' : 'text-gray-700' }}">
                            Tempoh Sah Khairat
                        </span>
                    </div>

                        <span class="
                            px-3 py-1 rounded-full text-xs font-semibold
                            {{ $isApproved
                                ? 'bg-gray-200 text-gray-600'
                                : ($statusAktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600')}}">
                            {{ $statusAktif ? 'AKTIF' : 'TIDAK AKTIF' }}
                        </span>
                    </div>
                    <p class="text-sm ml-11 {{ $isApproved ? 'text-gray-400' : 'text-gray-600' }}">
                        Sehingga:
                        <span class="font-bold {{ $isApproved ? 'text-gray-500' : 'text-blue-700' }}">
                            {{ $ahli->membership_end ? date('d M Y', strtotime($ahli->membership_end)) : '-' }}
                        </span>
                    </p>
                </div>

            <!-- Claim Status -->
            <div class="bg-gradient-to-r from-green-50 to-white border border-green-100 rounded-lg p-4">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center">
                        <div class="p-2 bg-green-100 rounded-lg mr-3">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="font-medium text-gray-700">Status Tuntutan</span>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusAktif ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $statusAktif ? 'LAYAK' : 'TIDAK LAYAK' }}
                    </span>
                </div>
                <p class="text-sm text-gray-600 ml-11">
                    {{ $statusAktif ? 'Boleh membuat tuntutan' : 'Perlu aktifkan keahlian' }}
                </p>
            </div>
        </div>

        <!-- Action Button -->
        <div class="p-5 pt-0">
            @if($isPending)
                <a href="{{ route('ajk.approve', $tuntutan->id) }}"
                   class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold py-3 rounded-xl flex items-center justify-center shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Lihat Borang Tuntutan
                </a>
            @elseif($isApproved)
                <button class="w-full bg-gray-100 text-gray-500 font-semibold py-3 rounded-xl flex items-center justify-center cursor-not-allowed" disabled>
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Tuntutan Telah Diluluskan
                </button>
                  <a href="{{ route('ajk.approve', $tuntutan->id) }}"
                    class="mt-3 w-full bg-white border border-gray-300 text-gray-700 font-medium py-2 rounded-xl flex items-center justify-center hover:bg-gray-50 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Lihat Borang (Rekod)
                </a>
            @else
                @if($statusAktif)
                    <div class="space-y-3">
                        <button class="w-full bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3 rounded-xl flex items-center justify-center shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                            Tiada tuntutan dibuat
                        </button>

                        <a href="{{ route('khairat.manual', $ahli->id) }}"
                            class="w-full text-blue-600 hover:text-blue-800 font-semibold
                                    py-3 rounded-xl flex items-center justify-center
                                    underline hover:no-underline transition-all duration-200">
                                Tuntut Manual
                        </a>
                    </div>
                @else
                    <button class="w-full bg-gray-100 text-gray-500 font-semibold py-3 rounded-xl flex items-center justify-center cursor-not-allowed" disabled>
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Belum Layak
                    </button>
                @endif
            @endif
        </div>
    </div>

    {{-- ================= TANGGUNGAN ================= --}}
    @foreach ($ahli->tanggungan as $t)
        @php
            switch(strtolower($t->hubungan)) {
                case 'isteri':
                    $border = 'border-l-4 border-l-pink-500';
                    $avatar = 'bg-gradient-to-br from-pink-500 to-rose-500';
                    $badge = 'bg-pink-100 text-pink-700';
                    break;
                case 'anak':
                    $border = 'border-l-4 border-l-amber-500';
                    $avatar = 'bg-gradient-to-br from-amber-500 to-orange-500';
                    $badge = 'bg-amber-100 text-amber-700';
                    break;
                default:
                    $border = 'border-l-4 border-l-gray-500';
                    $avatar = 'bg-gradient-to-br from-gray-500 to-gray-600';
                    $badge = 'bg-gray-100 text-gray-700';
            }

            $initials = collect(explode(' ', $t->nama))
                ->map(fn($n) => strtoupper(substr($n, 0, 1)))
                ->take(2)
                ->implode('');

            $tuntutanTanggungan = $t->tuntutan
                ->where('status', '!=', 'DRAFT')
                ->first();

            $statusTuntutan = $tuntutanTanggungan->status ?? null;
            $isPending = $statusTuntutan === 'PENDING';
            $isApproved = $statusTuntutan === 'APPROVED';
            $isRejected = $statusTuntutan === 'REJECTED';
            $isTakLayak = $isApproved;

        @endphp

        <div class="
            bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl
            {{ $border }}
            {{ $isPending ? 'ring-2 ring-red-200 bg-red-50' : '' }}
            {{ $isApproved ? 'opacity-80 grayscale' : '' }}
            {{ $isRejected || !$statusTuntutan ? '' : '' }}
        ">
            <!-- Header with avatar -->
            <div class="p-5 border-b border-gray-100">
                <div class="flex items-start justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="{{ $avatar }} h-14 w-14 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-md">
                            {{ $initials }}
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 text-lg">{{ $t->nama }}</h3>
                            <div class="flex items-center space-x-2 mt-1">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                    {{ ucfirst($t->hubungan) }}
                                </span>
                                @if($t->oku)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 100-2 1 1 0 000 2zm7-1a1 1 0 11-2 0 1 1 0 012 0zm-.464 5.535a1 1 0 10-1.415-1.414 3 3 0 01-4.242 0 1 1 0 00-1.415 1.414 5 5 0 007.072 0z" clip-rule="evenodd"/>
                                    </svg>
                                    OKU
                                </span>
                                @endif
                                @if($isPending)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700 animate-pulse">
                                    ⚠️ PENDING
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    @if($isApproved)
                    <div class="bg-green-50 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Status Cards -->
            <div class="p-5 space-y-4 {{ $isApproved ? 'text-gray-400' : '' }}">
                <!-- Membership Status -->
                <div class="bg-gradient-to-r from-blue-50 to-white border border-blue-100 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center">
                            <div class="p-2 bg-blue-100 rounded-lg mr-3">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <span class="font-medium text-gray-700">Tempoh Sah Khairat</span>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $isTakLayak ? 'bg-red-100 text-red-700' : ($statusAktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600') }}">
                            {{ $isTakLayak ? 'TIDAK AKTIF' : ($statusAktif ? 'AKTIF' : 'TIDAK AKTIF') }}
                        </span>

                    </div>
                    <p class="text-sm text-gray-600 ml-11">
                        @if($isTakLayak)
                            <span class="font-semibold text-red-600">
                                Tuntutan telah diproses
                            </span>
                        @else
                            Sehingga:
                            <span class="font-bold text-blue-700">
                                {{ $ahli->membership_end ? date('d M Y', strtotime($ahli->membership_end)) : '-' }}
                            </span>
                        @endif
                    </p>

                </div>

                <!-- Claim Status -->
                <div class="bg-gradient-to-r from-green-50 to-white border border-green-100 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center">
                            <div class="p-2 bg-green-100 rounded-lg mr-3">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="font-medium text-gray-700">Status Tuntutan</span>
                        </div>
                       <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $isTakLayak ? 'bg-red-100 text-red-700' : ($statusAktif ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700') }}">
                            {{ $isTakLayak ? 'TIDAK AKTIF' : ($statusAktif ? 'LAYAK' : 'TIDAK LAYAK') }}
                        </span>

                    </div>
                    <p class="text-sm text-gray-600 ml-11">
                        {{ $isTakLayak
                            ? 'Tuntutan telah diproses'
                            : ($statusAktif ? 'Boleh membuat tuntutan' : 'Perlu aktifkan keahlian') }}
                    </p>
                </div>
            </div>

            <!-- Action Button -->
            <div class="p-5 pt-0">
                @if($isPending)
                    <a href="{{ route('ajk.approve', $tuntutanTanggungan->id) }}"
                       class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold py-3 rounded-xl flex items-center justify-center shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Lihat Borang Tuntutan
                    </a>
                @elseif($isApproved)
                    <button class="w-full bg-gray-100 text-gray-500 font-semibold py-3 rounded-xl flex items-center justify-center cursor-not-allowed" disabled>
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Tuntutan Telah Diluluskan
                    </button>
                    <a href="{{ route('ajk.approve', $tuntutanTanggungan->id) }}"
                    class="mt-3 w-full bg-white border border-gray-300 text-gray-700 font-medium py-2 rounded-xl flex items-center justify-center hover:bg-gray-50 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Lihat Borang (Rekod)
                    </a>

                @else
                   @if($statusAktif)
                        <div class="space-y-3">
                            <button class="w-full bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3 rounded-xl flex items-center justify-center shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                                Tiada tuntutan dibuat
                            </button>

                            <a href="{{ route('khairat.manual', $t->id) }}"
                                class="w-full text-blue-600 hover:text-blue-800 font-semibold
                                        py-3 rounded-xl flex items-center justify-center
                                        underline hover:no-underline transition-all duration-200">
                                    Tuntut Manual
                            </a>
                        </div>
                    @else
                            <button class="w-full bg-gray-100 text-gray-500 font-semibold py-3 rounded-xl flex items-center justify-center cursor-not-allowed" disabled>
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Belum Layak
                        </button>
                    @endif
                @endif
            </div>
        </div>
    @endforeach
      {{-- WARIS (MASUK GRID YANG SAMA) --}}
    @foreach ($ahli->waris as $w)
        @php
            $border = 'border-l-4 border-l-purple-500';
            $avatar = 'bg-gradient-to-br from-purple-500 to-fuchsia-600';
            $badge  = 'bg-purple-100 text-purple-700';

            $initials = collect(explode(' ', $w->nama))
                ->map(fn($n) => strtoupper(substr($n, 0, 1)))
                ->take(2)
                ->implode('');
        @endphp

        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition
            {{ $border }}">
            
            {{-- HEADER --}}
            <div class="p-5 border-b border-gray-100">
                <div class="flex items-center space-x-4">
                    <div class="{{ $avatar }} h-14 w-14 rounded-xl flex items-center justify-center
                                text-white font-bold text-xl shadow-md">
                        {{ $initials }}
                    </div>

                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">{{ $w->nama }}</h3>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $badge }}">
                            WARIS
                        </span>
                    </div>
                </div>
            </div>

            {{-- BODY --}}
            <div class="p-5 space-y-3 text-sm text-gray-700">
                <div class="flex justify-between">
                    <span class="text-gray-500">No. IC</span>
                    <span class="font-semibold">{{ $w->ic_number }}</span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Telefon</span>
                    <span class="font-semibold">{{ $w->telefon_bimbit ?? '-' }}</span>
                </div>

                <div>
                    <p class="text-gray-500 mb-1">Alamat</p>
                    <p class="font-medium">{{ $w->alamat ?? '-' }}</p>
                </div>
            </div>

            {{-- FOOTER --}}
            <div class="p-5 pt-0">
                <div class="w-full bg-gray-100 text-gray-500 text-sm font-medium py-2 rounded-xl
                            flex items-center justify-center cursor-default">
                    Waris (Maklumat Sahaja)
                </div>
            </div>
        </div>
    @endforeach

                        </div>

</div>

@endsection

