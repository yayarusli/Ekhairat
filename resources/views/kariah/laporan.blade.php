@extends ('layouts.app')

@section ('content')

     <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Ahli Kariah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': {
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
                    }
                }
            }
        }
    </script>
    <style>
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .chart-container {
            position: relative;
            height: 20rem;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <div class="bg-primary-500 text-white p-2 rounded-lg mr-3">
                        <i class="fas fa-mosque text-xl"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-900">Laporan Ahli Kariah</h1>
                </div>
                
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-primary-50 text-primary-500 mr-4">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Jumlah Ahli</p>
                        <p class="text-2xl font-bold text-gray-900">1,247</p>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-green-500 flex items-center">
                        <i class="fas fa-arrow-up mr-1"></i> 5.2%
                    </span>
                    <span class="text-gray-500 ml-2">dari bulan lepas</span>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-blue-50 text-blue-500 mr-4">
                        <i class="fas fa-male text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Ahli Lelaki</p>
                        <p class="text-2xl font-bold text-gray-900">642</p>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-green-500 flex items-center">
                        <i class="fas fa-arrow-up mr-1"></i> 2.1%
                    </span>
                    <span class="text-gray-500 ml-2">dari bulan lepas</span>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-pink-50 text-pink-500 mr-4">
                        <i class="fas fa-female text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Ahli Perempuan</p>
                        <p class="text-2xl font-bold text-gray-900">605</p>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-green-500 flex items-center">
                        <i class="fas fa-arrow-up mr-1"></i> 3.8%
                    </span>
                    <span class="text-gray-500 ml-2">dari bulan lepas</span>
                </div>
            </div>
        </div>

        <!-- Charts + Notifications -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Age Distribution -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6 border border-gray-200 card-hover">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-900">Taburan Umur Ahli</h2>
                    <div class="relative">
                        <select class="appearance-none bg-gray-50 border border-gray-300 text-gray-700 py-2 px-4 pr-8 rounded-lg leading-tight focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                            <option>Tahun 2023</option>
                            <option>Tahun 2022</option>
                            <option>Tahun 2021</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                            <i class="fas fa-chevron-down"></i>
                        </div>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="ageChart"></canvas>
                </div>

       
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Age Distribution Chart
            const ageCtx = document.getElementById('ageChart').getContext('2d');
            new Chart(ageCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Kanak-kanak (<18)', 'Belia (18-35)', 'Pertengahan (36-55)', 'Warga Emas (>55)'],
                    datasets: [{
                        data: [320, 450, 280, 197],
                        backgroundColor: [
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(107, 114, 128, 0.8)'
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 15
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { 
                                padding: 20, 
                                usePointStyle: true,
                                font: {
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    cutout: '60%'
                }
            });
           
        });
    </script>
</body>
</html>
@endsection