@extends('layouts.app')

@section('content')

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
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4 flex items-center">
            <div class="rounded-full bg-blue-100 p-3 mr-4">
                <i class="fas fa-users text-primary text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Jumlah Ahli</p>
                <p class="text-2xl font-bold text-dark">1,247</p>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 flex items-center">
            <div class="rounded-full bg-green-100 p-3 mr-4">
                <i class="fas fa-user-check text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Aktif</p>
                <p class="text-2xl font-bold text-dark">1,120</p>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 flex items-center">
            <div class="rounded-full bg-red-100 p-3 mr-4">
                <i class="fas fa-user-times text-red-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Tidak Aktif</p>
                <p class="text-2xl font-bold text-dark">85</p>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 flex items-center">
            <div class="rounded-full bg-gray-100 p-3 mr-4">
                <i class="fas fa-home text-gray-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Keluarga</p>
                <p class="text-2xl font-bold text-dark">312</p>
            </div>
        </div>
    </div>

    <!-- Members Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table id="members-table" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Telefon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <!-- Sample Data Rows -->
                    <tr class="member-row hover:bg-gray-50 transition-colors" data-id="1">
                        <td class="px-6 py-4 whitespace-nowrap name-cell">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-primary rounded-full flex items-center justify-center text-white font-bold">
                                    AM
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">Ahmad bin Mahmud</div>
                                    <div class="text-sm text-gray-500">Lelaki • 45 tahun</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap address-cell">
                            <div class="text-sm text-gray-900">No. 12, Jalan Merak 5, Taman Seri Indah</div>
                            <div class="text-sm text-gray-500">43000 Kajang, Selangor</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 phone-cell">
                            012-3456789
                        </td>
                         <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border-2 border-green-200 bg-green-50 text-green-700">
                                Aktif
                            </span>
                        </td>
                    </tr>
                    
                    <tr class="member-row hover:bg-gray-50 transition-colors" data-id="2">
                        <td class="px-6 py-4 whitespace-nowrap name-cell">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-pink-500 rounded-full flex items-center justify-center text-white font-bold">
                                    SM
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">Siti binti Mohd</div>
                                    <div class="text-sm text-gray-500">Perempuan • 38 tahun</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap address-cell">
                            <div class="text-sm text-gray-900">No. 24, Jalan Mawar 2, Taman Mewah</div>
                            <div class="text-sm text-gray-500">43000 Kajang, Selangor</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 phone-cell">
                            013-9876543
                        </td>
                       <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border-2 border-green-200 bg-green-50 text-green-700">
                                Aktif
                            </span>
                    </tr>
                    
                    <tr class="member-row hover:bg-gray-50 transition-colors" data-id="3">
                        <td class="px-6 py-4 whitespace-nowrap name-cell">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-primary rounded-full flex items-center justify-center text-white font-bold">
                                    KJ
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">Kamal bin Jamil</div>
                                    <div class="text-sm text-gray-500">Lelaki • 62 tahun</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap address-cell">
                            <div class="text-sm text-gray-900">No. 8, Jalan Anggerik, Taman Desa</div>
                            <div class="text-sm text-gray-500">43000 Kajang, Selangor</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 phone-cell">
                            019-4561230
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border-2 border-red-200 bg-red-50 text-red-700">
                                Meninggal
                            </span>
                        </td>
                    </tr>
                    
                    <tr class="member-row hover:bg-gray-50 transition-colors" data-id="4">
                        <td class="px-6 py-4 whitespace-nowrap name-cell">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-pink-500 rounded-full flex items-center justify-center text-white font-bold">
                                    NH
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">Norhayati binti Hassan</div>
                                    <div class="text-sm text-gray-500">Perempuan • 55 tahun</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap address-cell">
                            <div class="text-sm text-gray-900">No. 15, Jalan Cempaka 3, Taman Mutiara</div>
                            <div class="text-sm text-gray-500">43000 Kajang, Selangor</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 phone-cell">
                            011-2233445
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border-2 border-yellow-200 bg-yellow-50 text-yellow-700">
                                Tidak Aktif
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
            <div class="flex-1 flex justify-between sm:hidden">
                <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Sebelumnya
                </a>
                <a href="#" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Seterusnya
                </a>
            </div>
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                <div>
                    <p id="pagination-info" class="text-sm text-gray-700">
                        Menunjukkan
                        <span id="start-count" class="font-medium">1</span>
                        hingga
                        <span id="end-count" class="font-medium">4</span>
                        daripada
                        <span id="total-count" class="font-medium">1,247</span>
                        keputusan
                    </p>
                </div>
                <div>
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                        <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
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
                        <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <span class="sr-only">Seterusnya</span>
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Member Details -->
<div id="member-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900">Butiran Ahli Kariah</h3>
            <button id="close-modal" class="text-gray-400 hover:text-gray-500">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="px-6 py-4">
            <!-- Modal content will be loaded here -->
            <div id="modal-content">
                <!-- Content will be dynamically inserted -->
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-2">
            <a href="/halaman-lain" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                Tuntutan
            </a>

            <button id="close-modal-btn" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition-colors">
                 Tutup
             </button>
        </div>
    </div>
</div>

<script>
    // ---------- Sample data for demonstration ----------
    const membersData = {
        1: {
            name: "Ahmad bin Mahmud",
            gender: "Lelaki",
            age: 45,
            address: "No. 12, Jalan Merak 5, Taman Seri Indah, 43000 Kajang, Selangor",
            phone: "012-3456789",
            status: "Aktif",
            role: "Ketua Keluarga",
            ic: "750101-01-1234",
            occupation: "Pegawai Bank",
            email: "ahmad.mahmud@example.com",
            family: [
                { name: "Siti binti Mohd", relationship: "Isteri", age: 38, status: "Aktif" },
                { name: "Ali bin Ahmad", relationship: "Anak", age: 16, status: "Aktif" },
                { name: "Aishah binti Ahmad", relationship: "Anak", age: 12, status: "Aktif" }
            ]
        },
        2: {
            name: "Siti binti Mohd",
            gender: "Perempuan",
            age: 38,
            address: "No. 24, Jalan Mawar 2, Taman Mewah, 43000 Kajang, Selangor",
            phone: "013-9876543",
            status: "Aktif",
            role: "Ahli Keluarga",
            ic: "820315-08-5678",
            occupation: "Guru",
            email: "siti.mohd@example.com",
            family: [
                { name: "Ahmad bin Mahmud", relationship: "Suami", age: 45, status: "Aktif" },
                { name: "Ali bin Ahmad", relationship: "Anak", age: 16, status: "Aktif" },
                { name: "Aishah binti Ahmad", relationship: "Anak", age: 12, status: "Aktif" }
            ]
        },
        3: {
            name: "Kamal bin Jamil",
            gender: "Lelaki",
            age: 62,
            address: "No. 8, Jalan Anggerik, Taman Desa, 43000 Kajang, Selangor",
            phone: "019-4561230",
            status: "Meninggal",
            role: "Ketua Keluarga",
            ic: "620201-03-9999",
            occupation: "Pesara",
            email: "kamal.jamil@example.com",
            family: []
        },
        4: {
            name: "Norhayati binti Hassan",
            gender: "Perempuan",
            age: 55,
            address: "No. 15, Jalan Cempaka 3, Taman Mutiara, 43000 Kajang, Selangor",
            phone: "011-2233445",
            status: "Tidak Aktif",
            role: "Ahli Keluarga",
            ic: "700712-06-2222",
            occupation: "Surirumah",
            email: "norhayati.hassan@example.com",
            family: []
        }
    };

    // ---------- Utility helpers ----------
    const qs = (sel, ctx = document) => ctx.querySelector(sel);
    const qsa = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

    // Wait DOM
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = qs('#search');
        const statusFilter = qs('#status-filter');
        const genderFilter = qs('#gender-filter');
        const roleFilter = qs('#role-filter');
        const resetBtn = qs('#reset-filters');
        const membersTable = qs('#members-table tbody');
        const memberRows = qsa('.member-row');
        const modal = qs('#member-modal');
        const modalContent = qs('#modal-content');
        const closeModalBtn = qs('#close-modal-btn');
        const closeModalX = qs('#close-modal');

        // view-details event (event delegation to tbody)
        membersTable.addEventListener('click', function(e) {
            const btn = e.target.closest('.view-details');
            if (!btn) return;

            const memberId = btn.getAttribute('data-id');
            const member = membersData[memberId];

            if (!member) return;

            // Build modal content
            let html = `
                <div class="mb-6">
                    <div class="flex items-center mb-4">
                        <div class="h-16 w-16 ${member.gender === 'Lelaki' ? 'bg-primary' : 'bg-pink-500'} rounded-full flex items-center justify-center text-white font-bold text-xl mr-4">
                            ${member.name.split(' ').map(n => n[0]).join('')}
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-gray-900">${member.name}</h4>
                            <p class="text-gray-600">${member.gender} • ${member.age} tahun</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <h5 class="font-medium text-gray-700 mb-1">No. Kad Pengenalan</h5>
                            <p class="text-gray-900">${member.ic || '-'}</p>
                        </div>
                        <div>
                            <h5 class="font-medium text-gray-700 mb-1">No. Telefon</h5>
                            <p class="text-gray-900">${member.phone || '-'}</p>
                        </div>
                        <div>
                            <h5 class="font-medium text-gray-700 mb-1">Pekerjaan</h5>
                            <p class="text-gray-900">${member.occupation || '-'}</p>
                        </div>
                        <div>
                            <h5 class="font-medium text-gray-700 mb-1">Emel</h5>
                            <p class="text-gray-900">${member.email || '-'}</p>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="font-medium text-gray-700 mb-1">Alamat</h5>
                        <p class="text-gray-900">${member.address || '-'}</p>
                    </div>
                    
                    <div class="flex gap-2 mb-6">
                        <span class="px-3 py-1 ${member.status === 'Aktif' ? 'bg-green-100 text-green-800' : member.status === 'Meninggal' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'} rounded-full text-sm font-medium">
                            ${member.status}
                        </span>
                        <span class="px-3 py-1 ${member.role === 'Ketua Keluarga' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800'} rounded-full text-sm font-medium">
                            ${member.role}
                        </span>
                    </div>
                </div>
            `;

            html += `<div>
                        <h5 class="font-medium text-gray-700 mb-3">Ahli Keluarga</h5>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Hubungan</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Umur</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">`;

            if (member.family && member.family.length > 0) {
                member.family.forEach(fam => {
                    html += `
                        <tr>
                            <td class="px-4 py-2 text-sm text-gray-900">${fam.name}</td>
                            <td class="px-4 py-2 text-sm text-gray-500">${fam.relationship}</td>
                            <td class="px-4 py-2 text-sm text-gray-500">${fam.age} tahun</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 text-xs ${fam.status === 'Aktif' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'} rounded-full">
                                    ${fam.status}
                                </span>
                            </td>
                        </tr>`;
                });
            } else {
                html += `<tr><td class="px-4 py-2 text-sm text-gray-900" colspan="4">Tiada ahli keluarga direkodkan.</td></tr>`;
            }

            html += `</tbody></table></div></div></div>`;

            modalContent.innerHTML = html;

            // show modal
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            // put focus for accessibility
            closeModalBtn.focus();
        });

        // Close modal function
        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modalContent.innerHTML = ''; // clear content
        };

        closeModalBtn.addEventListener('click', closeModal);
        closeModalX.addEventListener('click', closeModal);

        // Close modal on outside click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        // Close modal on ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        // ---------- Filtering logic ----------
        function textMatch(value, query) {
            return value.toLowerCase().includes(query.toLowerCase());
        }

        function getRowData(row) {
            const name = (row.querySelector('.name-cell .text-sm.font-medium')?.textContent || '').trim();
            const sub = (row.querySelector('.name-cell .text-sm.text-gray-500')?.textContent || '').trim(); // contains "Lelaki • 45 tahun"
            const address = (row.querySelector('.address-cell .text-sm.text-gray-900')?.textContent || '').trim();
            const phone = (row.querySelector('.phone-cell')?.textContent || '').trim();
            const status = (row.querySelector('.status-cell')?.textContent || '').trim();
            const role = (row.querySelector('.role-cell')?.textContent || '').trim();
            // attempt to derive gender from sub text (e.g. "Lelaki • 45 tahun")
            const gender = (sub.split('•')[0] || '').trim();
            return { name, sub, address, phone, status, role, gender };
        }

        function applyFilters() {
            const q = searchInput.value.trim().toLowerCase();
            const statusVal = statusFilter.value;
            const genderVal = genderFilter.value;
            const roleVal = roleFilter.value;

            const rows = qsa('.member-row');

            let visibleCount = 0;
            rows.forEach(row => {
                const d = getRowData(row);
                let visible = true;

                // Search: check name, address, phone, role
                if (q) {
                    const inName = textMatch(d.name, q);
                    const inAddress = textMatch(d.address, q);
                    const inPhone = textMatch(d.phone, q);
                    const inRole = textMatch(d.role, q);
                    const inSub = textMatch(d.sub, q);
                    visible = visible && (inName || inAddress || inPhone || inRole || inSub);
                }

                // Status filter
                if (statusVal !== 'all') {
                    visible = visible && (d.status.indexOf(statusVal) !== -1);
                }

                // Gender filter
                if (genderVal !== 'all') {
                    visible = visible && (d.gender === genderVal);
                }

                // Role filter
                if (roleVal !== 'all') {
                    visible = visible && (d.role.indexOf(roleVal) !== -1);
                }

                if (visible) {
                    row.classList.remove('hidden');
                    visibleCount++;
                } else {
                    row.classList.add('hidden');
                }
            });

            // Update pagination info counts (simple: show visible count)
            const total = qsa('.member-row').length;
            qs('#total-count').textContent = total; // keep original total number (could be dynamic)
            qs('#start-count').textContent = visibleCount > 0 ? 1 : 0;
            qs('#end-count').textContent = visibleCount;
        }

        // Event listeners for filters (debounce search)
        let searchTimer = null;
        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => applyFilters(), 200);
        });
        statusFilter.addEventListener('change', applyFilters);
        genderFilter.addEventListener('change', applyFilters);
        roleFilter.addEventListener('change', applyFilters);

        // Reset filters
        resetBtn.addEventListener('click', () => {
            searchInput.value = '';
            statusFilter.value = 'all';
            genderFilter.value = 'all';
            roleFilter.value = 'all';
            applyFilters();
        });

        // Initial apply (in case you have server-side rows)
        applyFilters();
    });
</script>

@endsection
