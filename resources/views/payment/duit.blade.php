@extends ('layouts.app')

@section('content')

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'gold': {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            200: '#fde68a',
                            300: '#fcd34d',
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                            700: '#b45309',
                            800: '#92400e',
                            900: '#78350f',
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'pulse-slow': 'pulse 3s infinite',
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .hover-lift {
            transition: all 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-left: 4px solid;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        

        <!-- Main Content -->
        <main class="flex-grow container mx-auto px-4 py-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="stat-card border-gold-500 rounded-xl p-5 shadow-sm hover-lift animate-fade-in">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Kutipan Bulanan</p>
                            <h3 class="text-2xl font-bold text-gray-800 mt-2">RM 5,420</h3>
                            <div class="flex items-center mt-2">
                                <span class="text-green-500 text-sm font-medium flex items-center">
                                    <i class="fas fa-arrow-up mr-1"></i> 12%
                                </span>
                                <span class="text-gray-500 text-sm ml-2">dari bulan lepas</span>
                            </div>
                        </div>
                        <div class="w-12 h-12 bg-gold-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-gold-600 text-lg"></i>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card border-gray-400 rounded-xl p-5 shadow-sm hover-lift animate-fade-in" style="animation-delay: 0.1s;">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Kutipan Tahunan</p>
                            <h3 class="text-2xl font-bold text-gray-800 mt-2">RM 64,800</h3>
                            <div class="flex items-center mt-2">
                                <span class="text-green-500 text-sm font-medium flex items-center">
                                    <i class="fas fa-arrow-up mr-1"></i> 8%
                                </span>
                                <span class="text-gray-500 text-sm ml-2">dari tahun lepas</span>
                            </div>
                        </div>
                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-chart-line text-gray-600 text-lg"></i>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card border-gold-400 rounded-xl p-5 shadow-sm hover-lift animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Infaq & Sumbangan</p>
                            <h3 class="text-2xl font-bold text-gray-800 mt-2">RM 12,350</h3>
                            <div class="flex items-center mt-2">
                                <span class="text-green-500 text-sm font-medium flex items-center">
                                    <i class="fas fa-arrow-up mr-1"></i> 15%
                                </span>
                                <span class="text-gray-500 text-sm ml-2">dari tahun lepas</span>
                            </div>
                        </div>
                        <div class="w-12 h-12 bg-gold-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-hand-holding-heart text-gold-600 text-lg"></i>
                        </div>
                    </div>
                </div>
                

            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Monthly Collection Chart -->
                <div class="bg-white rounded-2xl shadow-sm p-6 animate-slide-up">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-gray-800">Kutipan Bulanan</h2>
                        <div class="flex space-x-2">
                            <button class="px-3 py-1 bg-gold-100 text-gold-700 rounded-lg text-sm font-medium">2023</button>
                            <button class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium">2022</button>
                        </div>
                    </div>
                    <div class="h-80">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>
                
                <!-- Collection Distribution -->
                <div class="bg-white rounded-2xl shadow-sm p-6 animate-slide-up" style="animation-delay: 0.1s;">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-gray-800">Taburan Kutipan</h2>
                        <button class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium flex items-center">
                            <i class="fas fa-filter mr-2"></i> Filter
                        </button>
                    </div>
                    <div class="h-80">
                        <canvas id="distributionChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions and Members -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Transactions -->

                
                <!-- Members with Transfers -->
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden animate-slide-up" style="animation-delay: 0.3s;">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <h2 class="text-xl font-bold text-gray-800">Ahli dengan Transfer</h2>
                        <button class="text-gold-500 hover:text-gold-600 transition-colors">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                    </div>
                    <div class="divide-y divide-gray-100">
                        <div class="p-4 hover:bg-gray-50 transition-colors cursor-pointer">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center mr-3">
                                        <span class="font-semibold text-gold-700">AH</span>
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-gray-800">Ahmad Hassan</h3>
                                        <p class="text-sm text-gray-500">ahmad@example.com</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-800">RM 150.00</p>
                                    <p class="text-sm text-gray-500">15 Okt</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4 hover:bg-gray-50 transition-colors cursor-pointer">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                        <span class="font-semibold text-purple-700">SM</span>
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-gray-800">Siti Maimunah</h3>
                                        <p class="text-sm text-gray-500">siti@example.com</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-800">RM 200.00</p>
                                    <p class="text-sm text-gray-500">12 Okt</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4 hover:bg-gray-50 transition-colors cursor-pointer">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                        <span class="font-semibold text-blue-700">MJ</span>
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-gray-800">Mohammad Jamil</h3>
                                        <p class="text-sm text-gray-500">mjamil@example.com</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-800">RM 100.00</p>
                                    <p class="text-sm text-gray-500">10 Okt</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-6 py-4 border-t border-gray-100 text-center">
                        <button class="text-gold-500 font-medium hover:text-gold-600 transition-colors flex items-center justify-center w-full">
                            <i class="fas fa-users mr-2"></i> Lihat Semua Ahli
                        </button>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 py-6 px-4 md:px-8 mt-8">
            <div class="container mx-auto flex flex-col md:flex-row justify-between items-center">
                <div class="text-gray-600 text-sm mb-4 md:mb-0">
                    &copy; 2023 Finansia. Hak Cipta Terpelihara.
                </div>
                
            </div>
        </footer>
    </div>

    <script>
        // Monthly Collection Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyChart = new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mac', 'Apr', 'Mei', 'Jun', 'Jul', 'Ogos', 'Sept', 'Okt'],
                datasets: [{
                    label: 'Kutipan (RM)',
                    data: [4200, 4800, 5100, 5800, 5200, 6100, 5900, 6300, 5800, 5420],
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#f59e0b',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.7)',
                        titleFont: {
                            size: 14
                        },
                        bodyFont: {
                            size: 13
                        },
                        padding: 10,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false
                        },
                        ticks: {
                            callback: function(value) {
                                return 'RM ' + value;
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Distribution Chart
        const distributionCtx = document.getElementById('distributionChart').getContext('2d');
        const distributionChart = new Chart(distributionCtx, {
            type: 'doughnut',
            data: {
                labels: ['Yuran Bulanan', 'Infaq', 'Sumbangan', 'Lain-lain'],
                datasets: [{
                    data: [65, 20, 10, 5],
                    backgroundColor: [
                        '#f59e0b',
                        '#8b5cf6',
                        '#10b981',
                        '#6b7280'
                    ],
                    borderWidth: 0,
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    }
                }
            }
        });

        // Add hover effects to cards
        document.querySelectorAll('.hover-lift').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>
@endsection