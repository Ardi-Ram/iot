@extends('layouts.app')

@section('content')
    <div class=" max-w-4xl mx-auto space-y-6">

        <!-- Judul -->
        <h1 class=" font-bold border-b border-gray-100 text-green-600 flex items-center gap-2 mb-6 p-3">
            <span class="material-icons-outlined text-green-500 text-4xl animate-pulse">thermostat</span>
            Monitoring Suhu & Kelembapan
        </h1>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

            <!-- Container Suhu & Kelembapan -->
            <div class="grid grid-cols-2 gap-6">

                <!-- Suhu -->
                <div
                    class="bg-white dark:bg-gray-800
                   border border-gray
                   rounded-lg
                   p-6
                   text-center
                   shadow-sm">

                    <span id="iconSuhu" class="material-icons-outlined text-red-500 text-5xl mb-2">
                        device_thermostat
                    </span>

                    <div class="text-sm text-gray-500">
                        Suhu
                    </div>

                    <!-- ❗ ID TETAP -->
                    <div id="suhu" class="text-2xl font-bold text-red-600 mt-1">
                        - °C
                    </div>

                    <!-- ❗ ID TETAP -->
                    <div id="suhuCategory"
                        class="mt-2 text-xs px-3 py-1 rounded-md
                       border border-gray-300
                       text-red-600 font-medium">
                        -
                    </div>
                </div>

                <!-- Kelembapan -->
                <div
                    class="bg-white dark:bg-gray-800
                   border border-gray
                   rounded-lg
                   p-6
                   text-center
                   shadow-sm">

                    <span class="material-icons-outlined text-blue-500 text-5xl mb-2">
                        water_drop
                    </span>

                    <div class="text-sm text-gray-500">
                        Kelembapan
                    </div>

                    <!-- ❗ ID TETAP -->
                    <div id="humidity" class="text-2xl font-bold text-blue-600 mt-1">
                        - %
                    </div>
                </div>
            </div>

            <!-- Info -->
            <div
                class="bg-white dark:bg-gray-800
               border border-gray
               rounded-lg
               p-6
               shadow-sm">

                <div class="flex items-center gap-2 mb-4">
                    <span class="material-icons-outlined text-green-600 text-4xl">
                        info
                    </span>
                    <h3 class="text-lg font-semibold">
                        Informasi Sistem
                    </h3>
                </div>

                <div class="space-y-2 text-sm">
                    <div>
                        <span class="font-medium">Status:</span>
                        <!-- ❗ ID TETAP -->
                        <span id="status" class="text-green-600 font-bold">-</span>
                    </div>

                    <div>
                        <span class="font-medium">Kondisi:</span>
                        <span>Monitoring Normal</span>
                    </div>

                    <div>
                        <span class="font-medium">Update Terakhir:</span>
                        <span id="lastUpdate">-</span>
                    </div>
                </div>
            </div>

        </div>







        <!-- Grafik Real-Time Suhu -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-5 border border-gray">
            <h2 class="text-xl font-semibold text-green-600 mb-4 flex items-center gap-2">
                <span class="material-icons-outlined">show_chart</span>
                Grafik Suhu Real-Time
            </h2>
            <canvas id="suhuChart" class="w-full h-64"></canvas>
        </div>
    </div>

    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const maxDataPoints = 20;
        let suhuData = [];
        let waktuLabels = [];
        const ctx = document.getElementById('suhuChart').getContext('2d');

        // Chart real-time line hijau
        const gradient = ctx.createLinearGradient(0, 0, 0, 200);
        gradient.addColorStop(0, 'rgba(16,185,129,0.2)');
        gradient.addColorStop(1, 'rgba(16,185,129,0)');

        const suhuChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: waktuLabels,
                datasets: [{
                    label: 'Suhu (°C)',
                    data: suhuData,
                    fill: true,
                    backgroundColor: gradient,
                    borderColor: 'rgba(16,185,129,1)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                animation: {
                    duration: 500
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Waktu'
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Suhu (°C)'
                        },
                        beginAtZero: false,
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    }
                }
            }
        });

        function categorizeSuhu(temp) {
            if (temp < 18) return {
                label: 'Dingin',
                color: 'bg-blue-100 text-blue-800 dark:bg-blue-700 dark:text-blue-200'
            };
            if (temp <= 25) return {
                label: 'Nyaman',
                color: 'bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-200'
            };
            return {
                label: 'Panas',
                color: 'bg-red-100 text-red-800 dark:bg-red-700 dark:text-red-200'
            };
        }

        function loadSuhu() {
            fetch("{{ route('suhu.data') }}")
                .then(res => res.json())
                .then(res => {
                    if (!res.data || res.data.room_temperature_c === undefined) {
                        document.getElementById('suhu').innerText = 'Data suhu tidak tersedia';
                        document.getElementById('humidity').innerText = '';
                        document.getElementById('status').innerText = '';
                        return;
                    }

                    const temp = res.data.room_temperature_c;
                    document.getElementById('suhu').innerText = temp + ' °C';
                    document.getElementById('humidity').innerText = res.data.room_humidity_percent + ' %';
                    document.getElementById('status').innerText = res.data.comfort_status;

                    const category = categorizeSuhu(temp);
                    const suhuBadge = document.getElementById('suhuCategory');
                    suhuBadge.innerText = category.label;
                    suhuBadge.className = `text-xs mt-2 px-3 py-1 rounded-full font-semibold ${category.color}`;

                    // Icon animasi saat update
                    const icon = document.getElementById('iconSuhu');
                    icon.classList.remove('animate-bounce');
                    void icon.offsetWidth;
                    icon.classList.add('animate-bounce');

                    // Update chart
                    const now = new Date().toLocaleTimeString();
                    waktuLabels.push(now);
                    suhuData.push(temp);
                    if (suhuData.length > maxDataPoints) {
                        suhuData.shift();
                        waktuLabels.shift();
                    }
                    suhuChart.update();
                })
                .catch(() => {
                    document.getElementById('suhu').innerText = 'Gagal ambil data';
                });
        }

        loadSuhu();
        setInterval(loadSuhu, 5000);
    </script>
@endsection
