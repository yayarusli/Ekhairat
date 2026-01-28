@extends ('layouts.app')
@section('title', 'Tuntutan Khairat')
@section ('content')

<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: '#1e40af',
                    secondary: '#3b82f6',
                    accent: '#f59e0b',
                    light: '#f8fafc',
                    dark: '#1e293b'
                }
            }
        }
    }
</script>

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <header class="mb-8">
        <h1 class="text-3xl font-bold text-dark mb-2">Senarai Ahli Kariah</h1>
        <p class="text-gray-600">Senarai lengkap ahli kariah dengan maklumat terperinci</p>
    </header>

    <!-- Filter Section -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-wrap gap-4 items-center">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 mb-1">Cari Ahli</label>
                <div class="relative">
                    <input type="text" id="search" placeholder="Nama atau alamat..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select id="status-filter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                    <option value="all">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                    <option value="Meninggal">Meninggal</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jantina</label>
                <select id="gender-filter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                    <option value="all">Semua</option>
                    <option value="Lelaki">Lelaki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>


            <div class="flex items-end">
                <button id="reset-filters" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                    <i class="fas fa-redo-alt mr-2"></i>Set Semula
                </button>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4 flex items-center">
            <div class="rounded-full bg-blue-100 p-3 mr-4">
                <i class="fas fa-users text-primary text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Jumlah Ahli</p>
                <p class="text-2xl font-bold text-dark">{{ $jumlahAhli ?? 0 }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4 flex items-center">
            <div class="rounded-full bg-green-100 p-3 mr-4">
                <i class="fas fa-user-check text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Aktif</p>
                <p class="text-2xl font-bold text-dark">{{ $aktif }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4 flex items-center">
            <div class="rounded-full bg-red-100 p-3 mr-4">
                <i class="fas fa-user-times text-red-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Tidak Aktif</p>
                <p class="text-2xl font-bold text-dark">{{ $takAktif }}</p>
            </div>
        </div>
    </div>


    <!-- Members List -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="members-table-body">
                    @forelse($ahli as $member)
                    <tr class="hover:bg-gray-50 transition-colors cursor-pointer member-row" data-id="{{ $member->id }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-4">
                                <!-- Initial -->
                                <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-r from-primary to-secondary rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-sm">
                                    {{ strtoupper(substr($member->nama, 0, 1) . substr(explode(' ', $member->nama)[1] ?? '', 0, 1)) }}
                                </div>

                                <!-- Nama penuh -->
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">
                                        {{ $member->nama }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 member-address">{{ $member->alamat }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                        {{ $member->jenis == 'BERKELUARGA' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $member->jenis }}
                            </span>
                        </td>
                        <!-- Status -->
                        <td class="px-6 py-4 whitespace-nowrap status-cell">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                        {{ $member->status === 'Aktif'
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-red-100 text-red-800' }}">
                                {{ $member->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('butiran.ahli', $member->id) }}" class="text-gray-400 hover:text-primary transition-colors transform hover:scale-110 inline-block">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-gray-500">Tiada ahli dijumpai.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- No Results Message -->
        <div id="no-results" class="hidden p-8 text-center">
            <div class="text-gray-400 mb-4">
                <i class="fas fa-search text-4xl mb-3"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Tiada keputusan dijumpai</h3>
            <p class="text-gray-500">Tiada ahli yang sepadan dengan carian anda</p>
        </div>

        <!-- Pagination -->
        <div class="bg-white px-6 py-4 flex items-center justify-between border-t border-gray-200">
            <div class="flex-1 flex justify-between sm:hidden">
                <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Sebelumnya
                </a>
                <a href="#" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Seterusnya
                </a>
            </div>
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-700">
                        Menunjukkan
                        <span class="font-medium">{{ $ahli->firstItem() }}</span>
                        hingga
                        <span class="font-medium">{{ $ahli->lastItem() }}</span>
                        daripada
                        <span class="font-medium">{{ $ahli->total() }}</span>
                        keputusan
                    </p>

                </div>
                <div>
                    <nav class="relative z-0 inline-flex rounded-lg shadow-sm -space-x-px" aria-label="Pagination">

                        {{-- Previous Button --}}
                        @if ($ahli->onFirstPage())
                        <span class="px-3 py-2 rounded-l-lg border border-gray-300 bg-gray-100 text-gray-400">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                        @else
                        <a href="{{ $ahli->previousPageUrl() }}"
                            class="px-3 py-2 rounded-l-lg border border-gray-300 bg-white hover:bg-gray-50 transition-colors">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        @endif

                        {{-- Page Numbers --}}
                        @foreach ($ahli->getUrlRange(1, $ahli->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                            class="px-4 py-2 border text-sm font-medium
                                {{ $page == $ahli->currentPage() 
                                        ? 'bg-primary text-white border-primary' 
                                        : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
                            {{ $page }}
                        </a>
                        @endforeach

                        {{-- Next Button --}}
                        @if ($ahli->hasMorePages())
                        <a href="{{ $ahli->nextPageUrl() }}"
                            class="px-3 py-2 rounded-r-lg border border-gray-300 bg-white hover:bg-gray-50 transition-colors">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                        @else
                        <span class="px-3 py-2 rounded-r-lg border border-gray-300 bg-gray-100 text-gray-400">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                        @endif

                    </nav>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection