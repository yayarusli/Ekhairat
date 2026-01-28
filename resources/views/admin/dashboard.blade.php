@extends ('layouts.admin')

@section('title', 'Dashboard - e-Khairat')

@section('content')

<div class="min-h-screen bg-gray-50 p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Senarai Permohonan Masjid (Pending)</h2>
            <p class="text-gray-600">Uruskan permohonan pendaftaran AJK yang sedang menunggu kelulusan</p>
        </div>

        <!-- Table Container -->
        <div class="  overflow-hidden  ">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

                <div class="bg-white p-5 rounded-xl shadow border">
                    <p class="text-gray-500 text-sm">Jumlah Masjid/Surau berdaftar</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $total }}</p>
                </div>

                <div class="bg-yellow-50 p-5 rounded-xl shadow border border-yellow-200">
                    <p class="text-yellow-600 text-sm">Pending</p>
                    <p class="text-3xl font-bold text-yellow-700">{{ $pending }}</p>
                </div>

                <div class="bg-green-50 p-5 rounded-xl shadow border border-green-200">
                    <p class="text-green-600 text-sm">Approved</p>
                    <p class="text-3xl font-bold text-green-700">{{ $approved }}</p>
                </div>

                <div class="bg-red-50 p-5 rounded-xl shadow border border-red-200">
                    <p class="text-red-600 text-sm">Rejected</p>
                    <p class="text-3xl font-bold text-red-700">{{ $rejected }}</p>
                </div>

            </div>
            <table class="w-full">

                <div class="mb-4  ">
                    <form method="GET" id="filterForm">
                        <select name="status"
                            id="statusFilter"
                            class="border rounded-lg px-4 py-2 font-medium
                            @if(request('status') === '0') bg-yellow-50 text-yellow-700 border-yellow-400
                            @elseif(request('status') === '1') bg-green-50 text-green-700 border-green-400
                            @elseif(request('status') === '2') bg-red-50 text-red-700 border-red-400
                            @else bg-white text-gray-700 border-gray-300
                            @endif">

                            <option value="">Semua Status</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Pending</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Approved</option>
                            <option value="2" {{ request('status') === '2' ? 'selected' : '' }}>Rejected</option>
                        </select>

                        <a href="{{ route('admin.dashboard') }}"
                            class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                            Reset
                        </a>
                    </form>
                </div>


                <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 ">
                    <tr>
                        <th class="py-4 px-6 text-left font-bold text-gray-700 border-b border-gray-200">#</th>
                        <th class="py-4 px-6 text-left font-bold text-gray-700 border-b border-gray-200">Nama Masjid</th>
                        <th class="py-4 px-6 text-left font-bold text-gray-700 border-b border-gray-200">Email</th>
                        <th class="py-4 px-6 text-left font-bold text-gray-700 border-b border-gray-200">No Telefon</th>
                        <th class="py-4 px-6 text-left font-bold text-gray-700 border-b border-gray-200">Tarikh Mohon</th>
                        <th class="py-4 px-6 text-left font-bold text-gray-700 border-b border-gray-200">Status</th>
                        <th class="py-4 px-6 text-left font-bold text-gray-700 border-b border-gray-200">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($applications as $app)
                    <tr class="hover:bg-gray-50 transition-colors duration-200 group">
                        <td class="py-4 px-6 text-gray-700">{{ $loop->iteration }}</td>
                        <td class="py-4 px-6 font-medium text-gray-900 group-hover:text-blue-700">{{ $app->nama_masjid }}</td>
                        <td class="py-4 px-6 text-gray-700">{{ $app->email }}</td>
                        <td class="py-4 px-6 text-gray-700">{{ $app->notel ?? '-' }}</td>
                        <td class="py-4 px-6 text-gray-700">{{ $app->created_at->format('d/m/Y') }}</td>
                        <td class="py-4 px-6 text-gray-700">
                            @if ($app->status === 0)
                            <span class="text-yellow-600 font-semibold">Pending</span>
                            @elseif ($app->status === 1)
                            <span class="text-green-600 font-semibold">Approved</span>
                            @elseif ($app->status === 2)
                            <span class="text-red-600 font-semibold">Rejected</span>
                            @else
                            -
                            @endif
                        </td>

                        <td class="py-4 px-6">
                            <a href="{{ route('admin.view', $app->id) }}"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-all duration-200 shadow-sm hover:shadow-md">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Lihat
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.getElementById('statusFilter').addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
</script>

@endsection