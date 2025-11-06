@extends('layouts.app')

@section('title', 'Expenses Overview')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50">
    <div class="px-8 py-6 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Expenses Overview</h1>
                <p class="text-gray-600 mt-2">Laporan Perbelanjaan Masjid & Khairat</p>
            </div>

            <select id="monthSelect" class="border border-gray-300 rounded-lg px-4 py-2 text-gray-700 focus:ring-2 focus:ring-indigo-500 bg-white">
                <option value="January">January</option>
                <option value="February">February</option>
                <option value="March">March</option>
                <option value="April">April</option>
                <option value="May">May</option>
                <option value="June">June</option>
                <option value="July">July</option>
                <option value="August">August</option>
                <option value="September">September</option>
                <option value="October" selected>October</option>
                <option value="November">November</option>
                <option value="December">December</option>
            </select>
        </div>

        <!-- Main Grid -->
        <div class="grid grid-cols-3 gap-8">
            <!-- Left Column - Doughnut Chart & Legend -->
            <div class="col-span-1">
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <!-- Doughnut Chart -->
                    <div class="flex justify-center mb-6">
                        <div class="relative">
                            <canvas id="expenseChart" width="280" height="280"></canvas>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div id="chartLegend" class="space-y-3">
                        <!-- Legend items will be generated here -->
                    </div>
                </div>
            </div>

            <!-- Right Column - Transactions -->
            <div class="col-span-2">
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-semibold text-gray-800">Rekod Transaksi</h3>
                        
                    </div>

                    <!-- Transactions List -->
                    <div id="transactionsList" class="space-y-4">
                        <!-- Transactions will be generated here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

   <script>
const expensesData = {
    "January": {
        total: 1980.75,
        categories: [
            { name: "Tuntutan Khairat", amount: 480, color: "#6366f1", icon: "fa-hand-holding-heart" },
            { name: "Program Masjid", amount: 600, color: "#ec4899", icon: "fa-mosque" },
            { name: "Penyelenggaraan", amount: 320, color: "#f59e0b", icon: "fa-tools" },
            { name: "Bil Utiliti", amount: 420, color: "#10b981", icon: "fa-bolt" },
            { name: "Sumbangan Asnaf", amount: 160, color: "#3b82f6", icon: "fa-hands-helping" },
        ],
        transactions: [
            { id: 1, description: "Derma Umum", amount: 200, category: "Sumbangan Asnaf", date: "2 Jan 2025", type: "income" },
            { id: 2, description: "Khairat Kematian - Ahmad", amount: 200, category: "Tuntutan Khairat", date: "15 Jan 2025", type: "expense" },
            { id: 3, description: "Program Maulidur Rasul", amount: 350, category: "Program Masjid", date: "10 Jan 2025", type: "expense" },
            { id: 4, description: "Bil Elektrik", amount: 220, category: "Bil Utiliti", date: "5 Jan 2025", type: "expense" },
        ]
    },
    "October": {
        total: 2340.50,
        categories: [
            { name: "Tuntutan Khairat", amount: 600, color: "#6366f1", icon: "fa-hand-holding-heart" },
            { name: "Program Masjid", amount: 720, color: "#ec4899", icon: "fa-mosque" },
            { name: "Penyelenggaraan", amount: 300, color: "#f59e0b", icon: "fa-tools" },
            { name: "Bil Utiliti", amount: 520, color: "#10b981", icon: "fa-bolt" },
            { name: "Sumbangan Asnaf", amount: 200, color: "#3b82f6", icon: "fa-hands-helping" },
        ],
        transactions: [
            { id: 1, description: "Khairat Kematian - Ali", amount: 300, category: "Tuntutan Khairat", date: "20 Oct 2025", type: "expense" },
            { id: 2, description: "Derma Umum", amount: 250, category: "Sumbangan Asnaf", date: "18 Oct 2025", type: "income" },
            { id: 3, description: "Program Hari Raya", amount: 400, category: "Program Masjid", date: "15 Oct 2025", type: "expense" },
            { id: 4, description: "Pembaikan Tandas", amount: 150, category: "Penyelenggaraan", date: "12 Oct 2025", type: "expense" },
            { id: 5, description: "Bil Elektrik & Internet", amount: 260, category: "Bil Utiliti", date: "10 Oct 2025", type: "expense" },
            { id: 6, description: "Sumbangan Luar", amount: 500, category: "Sumbangan Asnaf", date: "8 Oct 2025", type: "income" },
            { id: 7, description: "Pembelian Peralatan Solat", amount: 320, category: "Program Masjid", date: "3 Oct 2025", type: "expense" },
        ]
    }
};

const ctx = document.getElementById('expenseChart').getContext('2d');
let expenseChart;

// Center Text Plugin
const centerTextPlugin = {
    id: 'centerText',
    beforeDraw(chart) {
        const { width, height, ctx } = chart;
        const total = chart.config.data.datasets[0].data.reduce((a, b) => a + b, 0);
        const month = document.getElementById('monthSelect').value;

        ctx.save();
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.font = 'bold 22px sans-serif';
        ctx.fillStyle = '#111827';
        ctx.fillText('RM ' + total.toFixed(2), width / 2, height / 2 - 15);

        ctx.font = '14px sans-serif';
        ctx.fillStyle = '#6b7280';
        ctx.fillText(month + ' 2025', width / 2, height / 2 + 15);
        ctx.restore();
    }
};

function updateChartAndList(month) {
    const data = expensesData[month];
    if (!data) return;

    // Chart
    const labels = data.categories.map(c => c.name);
    const values = data.categories.map(c => c.amount);
    const colors = data.categories.map(c => c.color);

    if (expenseChart) expenseChart.destroy();

    expenseChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: colors,
                borderWidth: 0,
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            cutout: '68%',
        },
        plugins: [centerTextPlugin]
    });

    // Legend
    const legend = document.getElementById('chartLegend');
    legend.innerHTML = "";
    const total = data.total;

    data.categories.forEach(c => {
        const percent = ((c.amount / total) * 100).toFixed(1);
        const legendItem = document.createElement('div');
        legendItem.className = "flex items-center justify-between p-3 bg-gray-50 rounded-lg";
        legendItem.innerHTML = `
            <div class="flex items-center space-x-3">
                <div class="w-3 h-3 rounded-full" style="background-color:${c.color}"></div>
                <span class="text-sm font-medium text-gray-700">${c.name}</span>
            </div>
            <div class="text-right">
                <p class="text-sm font-semibold text-gray-800">RM ${c.amount.toFixed(2)}</p>
                <p class="text-xs text-gray-500">${percent}%</p>
            </div>
        `;
        legend.appendChild(legendItem);
    });

    // Transactions
    const transactionsList = document.getElementById('transactionsList');
    transactionsList.innerHTML = "";

    data.transactions.forEach(t => {
        const category = data.categories.find(c => c.name === t.category);
        const color = t.type === 'income' ? 'text-green-600' : 'text-red-600';
        const sign = t.type === 'income' ? '+' : '-';

        const transactionItem = document.createElement('div');
        transactionItem.className = "flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors";

        transactionItem.innerHTML = `
            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 flex items-center justify-center rounded-lg" style="background-color:${category?.color || '#ccc'}20">
                    <i class="fa-solid ${category?.icon || 'fa-circle'} text-sm" style="color:${category?.color || '#ccc'}"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-800">${t.description}</p>
                    <p class="text-xs text-gray-500">${t.date}</p>
                    <p class="text-xs text-gray-400">${t.category}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-semibold ${color}">${sign} RM ${t.amount.toFixed(2)}</p>
            </div>
        `;
        transactionsList.appendChild(transactionItem);
    });
}

document.getElementById('monthSelect').addEventListener('change', (e) => {
    updateChartAndList(e.target.value);
});

// Init
updateChartAndList('October');
</script>


</body>
</html>
@endsection