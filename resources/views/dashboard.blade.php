<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - EcoRewards</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        .animate-slide-in-up {
            animation: slideInUp 0.6s ease-out;
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <div class="flex h-screen bg-gray-50 dark:bg-gray-900">
        <x-sidebar />

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header -->
            <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-8 py-6 flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Beranda</h2>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Kelola sampahmu, jaga bumi.</p>
                </div>
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2 bg-gradient-to-r from-yellow-100 to-amber-100 dark:from-yellow-900/20 dark:to-amber-900/20 px-4 py-2 rounded-lg">
                        <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        <span class="font-bold text-gray-900 dark:text-white" id="dashboardPoints">2450 Poin</span>
                    </div>
                    <button class="relative p-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>
                </div>
            </div>

            <!-- Page Content -->
            <main class="flex-1 overflow-auto">
                <div class="p-8">
                    <!-- Welcome Section -->
                    <div class="flex items-center justify-between mb-8 animate-fade-in">
                        <div>
                            <h1 class="text-4xl font-bold text-gray-900 dark:text-white">Selamat Sore, John! 👋</h1>
                            <p class="text-gray-600 dark:text-gray-400 mt-2">Siap untuk berkontribusi pada lingkungan hari ini?</p>
                        </div>
                        <button onclick="window.location.href='{{ route('scan-sampah') }}'" class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12 2a1 1 0 01.894.553l1.348 2.696a1 1 0 00.894.553h2.988a1 1 0 01.894 1.447l-2.411 1.754a1 1 0 00-.365 1.118l.868 2.693a1 1 0 01-1.53 1.122L12 9.69l-2.686 1.952a1 1 0 01-1.53-1.122l.868-2.693a1 1 0 00-.365-1.118L5.276 8.249a1 1 0 01.894-1.447h2.988a1 1 0 00.894-.553l1.348-2.696a1 1 0 01.894-.553z" clip-rule="evenodd"></path>
                            </svg>
                            Setor Sampah Sekarang
                        </button>
                    </div>

                    <!-- Stats Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 animate-slide-in-up">
                        <!-- Stat 1 -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-teal-600">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Total Poin Saya</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2"><span id="statPoints">2,450</span> <span class="text-lg text-gray-500">pts</span></p>
                                </div>
                                <div class="w-12 h-12 bg-teal-100 dark:bg-teal-900/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8.16 2.75a.75.75 0 00-1.32 0l-.478 1.408A.75.75 0 006.25 5h1.5a.75.75 0 00.75-.75v-1.5zm4.08 0a.75.75 0 00-1.32 0l-.478 1.408A.75.75 0 0010.25 5h1.5a.75.75 0 00.75-.75v-1.5zM3.75 4a.75.75 0 00-.75.75v.5h13v-.5a.75.75 0 00-.75-.75h-11.5zM3 6.5v9.75A2.75 2.75 0 005.75 19h8.5A2.75 2.75 0 0017 16.25V6.5H3z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Stat 2 -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-blue-600">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Total Berat Sampah</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">67.2 <span class="text-lg text-gray-500">kg</span></p>
                                </div>
                                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path>
                                        <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Stat 3 -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-green-600">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Jejak Karbon Dicegah</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">158.5 <span class="text-lg text-gray-500">kgCO₂</span></p>
                                </div>
                                <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chart and Recent Section -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Activity Analysis Chart -->
                        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 animate-slide-in-up">
                            <div class="mb-6">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Analisis Aktivitas</h3>
                                <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">Perolehan poin dalam 7 hari terakhir</p>
                            </div>
                            <div style="position: relative; height: 300px;">
                                <canvas id="activityChart"></canvas>
                            </div>
                        </div>

                        <!-- Recent Transactions -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 animate-slide-in-up">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Riwayat Terbaru</h3>
                                <a href="#" class="text-teal-600 dark:text-teal-400 text-sm font-medium hover:underline">Lihat Semua</a>
                            </div>
                            <div class="space-y-4">
                                <!-- Recent Item 1 -->
                                <div class="flex items-center gap-3 pb-4 border-b border-gray-200 dark:border-gray-700 last:border-b-0">
                                    <div class="w-10 h-10 bg-yellow-100 dark:bg-yellow-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <span class="text-sm font-bold text-yellow-600">P</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold text-gray-900 dark:text-white text-sm">Plastik</p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">2023-10-25</p>
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        <p class="font-bold text-teal-600 dark:text-teal-400">+50</p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">0.5 kg</p>
                                    </div>
                                </div>

                                <!-- Recent Item 2 -->
                                <div class="flex items-center gap-3 pb-4 border-b border-gray-200 dark:border-gray-700 last:border-b-0">
                                    <div class="w-10 h-10 bg-gray-200 dark:bg-gray-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <span class="text-sm font-bold text-gray-700 dark:text-gray-300">K</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold text-gray-900 dark:text-white text-sm">Kertas</p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">2023-10-24</p>
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        <p class="font-bold text-teal-600 dark:text-teal-400">+120</p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">1.2 kg</p>
                                    </div>
                                </div>

                                <!-- Recent Item 3 -->
                                <div class="flex items-center gap-3 pb-4 border-b border-gray-200 dark:border-gray-700 last:border-b-0">
                                    <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <span class="text-sm font-bold text-blue-600">L</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold text-gray-900 dark:text-white text-sm">Logam</p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">2023-10-20</p>
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        <p class="font-bold text-teal-600 dark:text-teal-400">+40</p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">0.2 kg</p>
                                    </div>
                                </div>

                                <!-- Recent Item 4 -->
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <span class="text-sm font-bold text-green-600">O</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold text-gray-900 dark:text-white text-sm">Organik</p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">2023-10-18</p>
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        <p class="font-bold text-teal-600 dark:text-teal-400">+150</p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">3.5 kg</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Chart.js Activity Chart
        const ctx = document.getElementById('activityChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(13, 148, 136, 0.2)');
        gradient.addColorStop(1, 'rgba(13, 148, 136, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
                datasets: [{
                    label: 'Poin',
                    data: [240, 320, 280, 380, 520, 650, 480],
                    borderColor: 'rgb(13, 148, 136)',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgb(13, 148, 136)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 800,
                        ticks: {
                            stepSize: 200,
                            color: 'rgb(107, 114, 128)',
                            font: {
                                size: 12,
                            }
                        },
                        grid: {
                            color: 'rgba(229, 231, 235, 0.5)',
                            drawBorder: false,
                        }
                    },
                    x: {
                        ticks: {
                            color: 'rgb(107, 114, 128)',
                            font: {
                                size: 12,
                            }
                        },
                        grid: {
                            display: false,
                            drawBorder: false,
                        }
                    }
                }
            }
        });
    </script>

    <style>
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }

        .dark ::-webkit-scrollbar-thumb {
            background: #4b5563;
        }

        .dark ::-webkit-scrollbar-thumb:hover {
            background: #6b7280;
        }
    </style>

    <script>
        // Initialize and update points from localStorage
        function updatePointsDisplay() {
            const userPoints = parseInt(localStorage.getItem('userPoints')) || 2450;
            const formattedPoints = userPoints.toLocaleString('id-ID');
            
            // Update header poin
            const dashboardPointsEl = document.getElementById('dashboardPoints');
            if (dashboardPointsEl) {
                dashboardPointsEl.textContent = userPoints + ' Poin';
            }
            
            // Update stat card poin
            const statPointsEl = document.getElementById('statPoints');
            if (statPointsEl) {
                statPointsEl.textContent = formattedPoints;
            }
        }

        // Run on page load
        document.addEventListener('DOMContentLoaded', updatePointsDisplay);
        
        // Also run immediately
        updatePointsDisplay();
    </script>
</body>
</html>
