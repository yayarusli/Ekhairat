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
        <header class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-dark mb-2">Senarai Ahli Kariah</h1>
            <p class="text-gray-600">Maklumat ahli kariah yang berdaftar</p>
        </header>

        <!-- Search and Filter Section -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
            <div class="flex flex-col md:flex-row gap-4 items-center">
                <div class="flex-1 w-full">
                    <div class="relative">
                        <input type="text" id="search" placeholder="Cari nama atau alamat..." 
                               class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                        <i class="fas fa-search absolute left-4 top-3.5 text-gray-400"></i>
                    </div>
                </div>
                
                <div class="flex gap-3 w-full md:w-auto">
                    <button id="filter-toggle" class="flex items-center gap-2 px-4 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors">
                        <i class="fas fa-filter"></i>
                        <span>Tapisan</span>
                    </button>
                    
                </div>
            </div>

            <!-- Filter Options (Hidden by default) -->
            <div id="filter-options" class="mt-4 p-4 bg-gray-50 rounded-lg hidden">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Ahli</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                            <option value="all">Semua</option>
                            <option value="single">Tunggal</option>
                            <option value="family">Berkeluarga</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kawasan</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                            <option value="all">Semua Kawasan</option>
                            <option value="taman-seri-indah">Taman Seri Indah</option>
                            <option value="taman-mewah">Taman Mewah</option>
                            <option value="taman-desa">Taman Desa</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end mt-4">
                    <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors mr-2">
                        Set Semula
                    </button>
                    <button class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition-colors">
                        Gunakan Tapisan
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
       

        <!-- Members List -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <!-- Sample Data Rows -->
                        <tr class="hover:bg-gray-50 transition-colors cursor-pointer member-row" data-id="1">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-r from-primary to-secondary rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-sm">
                                        AM
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-900">Ahmad bin Mahmud</div>
                                        <div class="text-sm text-gray-500">012-3456789</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">No. 12, Jalan Merak 5</div>
                                <div class="text-sm text-gray-500">Taman Seri Indah, 43000 Kajang</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    Berkeluarga
                                </span>
                            </td>
                           
                           <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="/fam1" class="text-gray-400 hover:text-gray-600 transition-colors">
                                    <i class="fas fa-chevron-right"></i>
                                 </a>
                            </td>
                        </tr>
                        
                        <tr class="hover:bg-gray-50 transition-colors cursor-pointer member-row" data-id="2">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-r from-pink-500 to-purple-500 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-sm">
                                        SM
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-900">Siti binti Mohd</div>
                                        <div class="text-sm text-gray-500">013-9876543</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">No. 24, Jalan Mawar 2</div>
                                <div class="text-sm text-gray-500">Taman Mewah, 43000 Kajang</div>
                            </td>
                             <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    Tunggal
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="/butiran" class="text-gray-400 hover:text-gray-600 transition-colors">
                                    <i class="fas fa-chevron-right"></i>
                                 </a>
                            </td>
                        </tr>
                        
                        <tr class="hover:bg-gray-50 transition-colors cursor-pointer member-row" data-id="3">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-sm">
                                        KJ
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-900">Kamal bin Jamil</div>
                                        <div class="text-sm text-gray-500">019-4561230</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">No. 8, Jalan Anggerik</div>
                                <div class="text-sm text-gray-500">Taman Desa, 43000 Kajang</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    
                                    Berkeluarga
                                </span>
                            </td>
                          
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="/butiran" class="text-gray-400 hover:text-gray-600 transition-colors">
                                    <i class="fas fa-chevron-right"></i>
                                 </a>
                            </td>
                        </tr>
                        
                        <tr class="hover:bg-gray-50 transition-colors cursor-pointer member-row" data-id="4">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-sm">
                                        NH
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-900">Norhayati binti Hassan</div>
                                        <div class="text-sm text-gray-500">011-2233445</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">No. 15, Jalan Cempaka 3</div>
                                <div class="text-sm text-gray-500">Taman Mutiara, 43000 Kajang</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    Tunggal
                                </span>
                            </td>
                           
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="/butiran" class="text-gray-400 hover:text-gray-600 transition-colors">
                                    <i class="fas fa-chevron-right"></i>
                                 </a>
                            </td>

                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="bg-white px-6 py-4 flex items-center justify-between border-t border-gray-200">
                <div class="flex-1 flex justify-between sm:hidden">
                    <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                        Sebelumnya
                    </a>
                    <a href="#" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                        Seterusnya
                    </a>
                </div>
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Menunjukkan
                            <span class="font-medium">1</span>
                            hingga
                            <span class="font-medium">4</span>
                            daripada
                            <span class="font-medium">1,247</span>
                            keputusan
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-lg shadow-sm -space-x-px" aria-label="Pagination">
                            <a href="#" class="relative inline-flex items-center px-3 py-2 rounded-l-lg border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <span class="sr-only">Sebelumnya</span>
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                                1
                            </a>
                            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                                2
                            </a>
                            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                                3
                            </a>
                            <a href="#" class="relative inline-flex items-center px-3 py-2 rounded-r-lg border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <span class="sr-only">Seterusnya</span>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle filter options
        document.getElementById('filter-toggle').addEventListener('click', function() {
            const filterOptions = document.getElementById('filter-options');
            filterOptions.classList.toggle('hidden');
        });

        // Search functionality
        document.getElementById('search').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('.member-row');
            
            rows.forEach(row => {
                const name = row.querySelector('td:first-child .text-sm.font-semibold').textContent.toLowerCase();
                const address = row.querySelector('td:nth-child(2) .text-sm.text-gray-900').textContent.toLowerCase();
                
                if (name.includes(searchTerm) || address.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Navigate to member details
        
    </script>
@endsection