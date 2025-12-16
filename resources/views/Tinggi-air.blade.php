@extends('layouts.app')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="px-6 py-4 bg-gradient-to-br from-green-50 to-white min-h-screen">
        <h2 class="text-3xl font-bold text-green-700 mb-1">Monitoring Tangki Air</h2>
        <p class="text-gray-600 mb-6">Pantau level air dan status pompa secara real-time</p>

        <!-- GRID UTAMA -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- KOLOM KIRI: LEVEL AIR & GRAFIK -->
            <div class="lg:col-span-2 space-y-6">

                <!-- CARD LEVEL AIR -->
                <div class="bg-white border border-green-200 rounded-2xl shadow-lg p-6 min-h-[400px]">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">Level Air Tangki</h3>
                        <span class="material-symbols-outlined text-green-600 text-4xl">water_drop</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- VISUAL TANGKI -->
                        <div class="flex flex-col items-center justify-center">
                            <div
                                class="relative w-40 h-64 bg-gradient-to-b from-gray-100 to-gray-200 rounded-2xl border-4 border-gray-400 overflow-hidden">
                                <!-- Air dalam tangki -->
                                <div id="waterTank"
                                    class="absolute bottom-0 w-full bg-gradient-to-t from-blue-500 to-blue-300 transition-all duration-1000 ease-out flex items-end justify-center pb-2">
                                    <span id="waterPercent" class="text-white font-bold text-2xl drop-shadow-lg">0%</span>
                                </div>
                                <!-- Garis batas min/max -->
                                <div id="minLine"
                                    class="absolute w-full h-0.5 bg-red-500 border-t-2 border-dashed border-red-600"
                                    style="bottom: 20%;">
                                    <span class="absolute -right-12 -top-2 text-xs text-red-600 font-semibold">MIN</span>
                                </div>
                                <div id="maxLine"
                                    class="absolute w-full h-0.5 bg-green-500 border-t-2 border-dashed border-green-600"
                                    style="bottom: 80%;">
                                    <span class="absolute -right-12 -top-2 text-xs text-green-600 font-semibold">MAX</span>
                                </div>
                            </div>
                        </div>

                        <!-- DATA NUMERIK -->
                        <div class="space-y-4">
                            <div class="bg-green-50 p-4 rounded-xl">
                                <p class="text-gray-600 text-sm mb-1">Level Air (cm)</p>
                                <p id="waterLevelCm" class="text-3xl font-bold text-green-700">-- cm</p>
                            </div>
                            <div class="bg-blue-50 p-4 rounded-xl">
                                <p class="text-gray-600 text-sm mb-1">Jarak Sensor (cm)</p>
                                <p id="distanceCm" class="text-2xl font-semibold text-blue-700">-- cm</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-xl">
                                <p class="text-gray-600 text-sm mb-1">Persentase Level</p>
                                <p id="waterLevelPercent" class="text-2xl font-semibold text-purple-700">--%</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD GRAFIK HISTORIS -->
                <div class="bg-white border border-green-200 rounded-2xl shadow-lg p-6 min-h-[350px]">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">Grafik Level Air</h3>
                        <span class="material-symbols-outlined text-green-600 text-3xl">show_chart</span>
                    </div>
                    <!-- Container dengan height tetap -->
                    <div class="relative w-full" style="height: 250px;">
                        <canvas id="chartLevel"></canvas>
                    </div>
                </div>

                <!-- CARD FLOW RATE -->
                <div class="bg-white border border-green-200 rounded-2xl shadow-lg p-6 min-h-[200px]">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">Debit Air & Total Volume</h3>
                        <span class="material-symbols-outlined text-green-600 text-3xl">speed</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-gradient-to-br from-cyan-50 to-cyan-100 p-5 rounded-xl border border-cyan-200">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="material-symbols-outlined text-cyan-600">water</span>
                                <p class="text-gray-600 text-sm">Debit Air</p>
                            </div>
                            <p id="flowRate" class="text-2xl font-bold text-cyan-700">-- L/m</p>
                            <p id="flowStatus" class="text-xs mt-1 font-semibold">Menunggu...</p>
                        </div>

                        <div class="bg-gradient-to-br from-teal-50 to-teal-100 p-5 rounded-xl border border-teal-200">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="material-symbols-outlined text-teal-600">today</span>
                                <p class="text-gray-600 text-sm">Total Hari Ini</p>
                            </div>
                            <p id="totalToday" class="text-2xl font-bold text-teal-700">-- L</p>
                        </div>

                        <div
                            class="bg-gradient-to-br from-emerald-50 to-emerald-100 p-5 rounded-xl border border-emerald-200">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="material-symbols-outlined text-emerald-600">all_inclusive</span>
                                <p class="text-gray-600 text-sm">Total Keseluruhan</p>
                            </div>
                            <p id="totalAlltime" class="text-2xl font-bold text-emerald-700">-- L</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: STATUS & KONTROL -->
            <div class="space-y-6">

                <!-- CARD STATUS POMPA -->
                <div class="bg-white border border-green-200 rounded-2xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">Status Pompa</h3>
                        <span class="material-symbols-outlined text-green-600 text-3xl">settings</span>
                    </div>

                    <!-- Indikator Pompa -->
                    <div class="flex flex-col items-center py-6">
                        <div id="pumpIndicator"
                            class="w-32 h-32 rounded-full flex items-center justify-center mb-4 transition-all duration-500 bg-gray-300">
                            <span class="material-symbols-outlined text-6xl text-white">power_settings_new</span>
                        </div>
                        <p id="pumpStatusText" class="text-2xl font-bold text-gray-600 mb-1">MATI</p>
                        <p id="pumpStatusDesc" class="text-sm text-gray-500">Pompa tidak aktif</p>
                    </div>

                    <!-- Mode Otomatis -->
                    <div class="bg-green-50 p-4 rounded-xl mb-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-green-600">autorenew</span>
                                <span class="font-semibold text-gray-700">Mode Otomatis</span>
                            </div>
                            <div id="autoModeStatus"
                                class="px-3 py-1 bg-green-600 text-white rounded-full text-sm font-semibold">
                                AKTIF
                            </div>
                        </div>
                        <p class="text-xs text-gray-600 mt-2">Pompa akan otomatis ON/OFF berdasarkan level air</p>
                    </div>

                    <!-- Batas Otomatis -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-red-50 p-3 rounded-lg border border-red-200">
                            <p class="text-xs text-gray-600 mb-1">Min Level</p>
                            <p id="minLevel" class="text-lg font-bold text-red-600">20%</p>
                        </div>
                        <div class="bg-green-50 p-3 rounded-lg border border-green-200">
                            <p class="text-xs text-gray-600 mb-1">Max Level</p>
                            <p id="maxLevel" class="text-lg font-bold text-green-600">80%</p>
                        </div>
                    </div>
                </div>

                <!-- CARD ALERT SYSTEM -->
                <div class="bg-white border border-green-200 rounded-2xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">Alert System</h3>
                        <span class="material-symbols-outlined text-amber-500 text-3xl">notifications_active</span>
                    </div>

                    <div class="space-y-3">
                        <!-- Alert Low Water -->
                        <div id="alertLowWater" class="flex items-center gap-3 p-3 rounded-lg bg-gray-50">
                            <span class="material-symbols-outlined text-gray-400">arrow_downward</span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-700">Air Terlalu Rendah</p>
                                <p class="text-xs text-gray-500">Normal</p>
                            </div>
                        </div>

                        <!-- Alert High Water -->
                        <div id="alertHighWater" class="flex items-center gap-3 p-3 rounded-lg bg-gray-50">
                            <span class="material-symbols-outlined text-gray-400">arrow_upward</span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-700">Air Terlalu Tinggi</p>
                                <p class="text-xs text-gray-500">Normal</p>
                            </div>
                        </div>

                        <!-- Alert Pump Long Run -->
                        <div id="alertPumpLongRun" class="flex items-center gap-3 p-3 rounded-lg bg-gray-50">
                            <span class="material-symbols-outlined text-gray-400">timer</span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-700">Pompa Lama Menyala</p>
                                <p class="text-xs text-gray-500">Normal</p>
                            </div>
                        </div>

                        <!-- Alert No Flow -->
                        <div id="alertNoFlow" class="flex items-center gap-3 p-3 rounded-lg bg-gray-50">
                            <span class="material-symbols-outlined text-gray-400">block</span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-700">Tidak Ada Aliran</p>
                                <p class="text-xs text-gray-500">Normal</p>
                            </div>
                        </div>

                        <!-- Alert Pump Overheat -->
                        <div id="alertPumpOverheat" class="flex items-center gap-3 p-3 rounded-lg bg-gray-50">
                            <span class="material-symbols-outlined text-gray-400">local_fire_department</span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-700">Pompa Overheat</p>
                                <p class="text-xs text-gray-500">Normal</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD INFO SISTEM -->
                <div class="bg-white border border-green-200 rounded-2xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">Informasi Sistem</h3>
                        <span class="material-symbols-outlined text-green-600 text-3xl">info</span>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg">
                            <span class="material-symbols-outlined text-green-600">home</span>
                            <div>
                                <p class="text-xs text-gray-600">Lokasi</p>
                                <p class="text-sm font-semibold text-gray-800">Tangki Utama</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-blue-50 rounded-lg">
                            <span class="material-symbols-outlined text-blue-600">sensors</span>
                            <div>
                                <p class="text-xs text-gray-600">Status Sensor</p>
                                <p id="sensorStatus" class="text-sm font-semibold text-gray-800">Online</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-purple-50 rounded-lg">
                            <span class="material-symbols-outlined text-purple-600">schedule</span>
                            <div>
                                <p class="text-xs text-gray-600">Terakhir Update</p>
                                <p id="lastUpdate" class="text-sm font-semibold text-gray-800">--:--:--</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        const apiUrl = "{{ route('suhu.data') }}"; // Sesuaikan dengan route Anda

        let chart = null;
        let riwayatLevel = [];

        // CHART FUNCTION
        function updateChart() {
            const ctx = document.getElementById('chartLevel').getContext('2d');

            if (chart) chart.destroy();

            chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: riwayatLevel.map((_, i) => `T-${riwayatLevel.length - i}`),
                    datasets: [{
                        label: "Level Air (%)",
                        data: riwayatLevel,
                        borderColor: "rgba(34, 197, 94, 1)",
                        backgroundColor: "rgba(34, 197, 94, 0.2)",
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: "rgba(34, 197, 94, 1)",
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                callback: function(value) {
                                    return value + '%';
                                }
                            }
                        }
                    }
                }
            });
        }

        // UPDATE ALERT UI
        function updateAlert(elementId, isActive, message) {
            const el = document.getElementById(elementId);
            const icon = el.querySelector('.material-symbols-outlined');
            const desc = el.querySelector('.text-xs');

            if (isActive) {
                el.classList.remove('bg-gray-50');
                el.classList.add('bg-red-100', 'border', 'border-red-300');
                icon.classList.remove('text-gray-400');
                icon.classList.add('text-red-600');
                desc.textContent = message;
                desc.classList.remove('text-gray-500');
                desc.classList.add('text-red-600', 'font-semibold');
            } else {
                el.classList.remove('bg-red-100', 'border', 'border-red-300');
                el.classList.add('bg-gray-50');
                icon.classList.remove('text-red-600');
                icon.classList.add('text-gray-400');
                desc.textContent = 'Normal';
                desc.classList.remove('text-red-600', 'font-semibold');
                desc.classList.add('text-gray-500');
            }
        }

        // AMBIL DATA API
        async function ambilData() {
            try {
                const res = await fetch(apiUrl);
                const data = await res.json();

                // DATA DUMMY SESUAI STRUKTUR DATABASE
                const waterLevelCm = Math.random() * 150; // 0-150 cm
                const distanceCm = 150 - waterLevelCm; // Tinggi tangki 150cm
                const waterLevelPercent = (waterLevelCm / 150) * 100;
                const flowRate = Math.random() * 5; // 0-5 L/m
                const totalToday = Math.random() * 100; // 0-100 L
                const totalAlltime = 500 + Math.random() * 500; // 500-1000 L
                const isWaterFlowing = flowRate > 0.5;
                const pumpStatus = data.status_pompa === 'on';
                const autoMode = true;
                const minLevelPercent = 20;
                const maxLevelPercent = 80;

                // ALERTS
                const alertLowWater = waterLevelPercent < minLevelPercent;
                const alertHighWater = waterLevelPercent > maxLevelPercent;
                const alertPumpLongRun = false; // dummy
                const alertNoFlow = pumpStatus && !isWaterFlowing;
                const alertPumpOverheat = false; // dummy

                // UPDATE UI - LEVEL AIR
                document.getElementById('waterLevelCm').textContent = waterLevelCm.toFixed(1) + ' cm';
                document.getElementById('distanceCm').textContent = distanceCm.toFixed(1) + ' cm';
                document.getElementById('waterLevelPercent').textContent = waterLevelPercent.toFixed(1) + '%';
                document.getElementById('waterPercent').textContent = Math.round(waterLevelPercent) + '%';

                // Animasi tangki
                const tankEl = document.getElementById('waterTank');
                tankEl.style.height = waterLevelPercent + '%';

                // UPDATE UI - FLOW RATE
                document.getElementById('flowRate').textContent = flowRate.toFixed(2) + ' L/m';
                document.getElementById('totalToday').textContent = totalToday.toFixed(1) + ' L';
                document.getElementById('totalAlltime').textContent = totalAlltime.toFixed(1) + ' L';

                const flowStatusEl = document.getElementById('flowStatus');
                if (isWaterFlowing) {
                    flowStatusEl.textContent = '💧 Air Mengalir';
                    flowStatusEl.className = 'text-xs mt-1 font-semibold text-cyan-600';
                } else {
                    flowStatusEl.textContent = '⏸ Tidak Mengalir';
                    flowStatusEl.className = 'text-xs mt-1 font-semibold text-gray-500';
                }

                // UPDATE UI - POMPA
                const pumpIndicator = document.getElementById('pumpIndicator');
                const pumpStatusText = document.getElementById('pumpStatusText');
                const pumpStatusDesc = document.getElementById('pumpStatusDesc');

                if (pumpStatus) {
                    pumpIndicator.className =
                        'w-32 h-32 rounded-full flex items-center justify-center mb-4 transition-all duration-500 bg-green-500 shadow-lg shadow-green-300 animate-pulse';
                    pumpStatusText.textContent = 'HIDUP';
                    pumpStatusText.className = 'text-2xl font-bold text-green-600 mb-1';
                    pumpStatusDesc.textContent = 'Pompa sedang aktif';
                    pumpStatusDesc.className = 'text-sm text-green-600';
                } else {
                    pumpIndicator.className =
                        'w-32 h-32 rounded-full flex items-center justify-center mb-4 transition-all duration-500 bg-gray-300';
                    pumpStatusText.textContent = 'MATI';
                    pumpStatusText.className = 'text-2xl font-bold text-gray-600 mb-1';
                    pumpStatusDesc.textContent = 'Pompa tidak aktif';
                    pumpStatusDesc.className = 'text-sm text-gray-500';
                }

                // UPDATE UI - AUTO MODE
                document.getElementById('autoModeStatus').textContent = autoMode ? 'AKTIF' : 'NONAKTIF';
                document.getElementById('autoModeStatus').className = autoMode ?
                    'px-3 py-1 bg-green-600 text-white rounded-full text-sm font-semibold' :
                    'px-3 py-1 bg-gray-400 text-white rounded-full text-sm font-semibold';

                document.getElementById('minLevel').textContent = minLevelPercent + '%';
                document.getElementById('maxLevel').textContent = maxLevelPercent + '%';

                // UPDATE UI - ALERTS
                updateAlert('alertLowWater', alertLowWater, '⚠️ Level di bawah minimum!');
                updateAlert('alertHighWater', alertHighWater, '⚠️ Level di atas maksimum!');
                updateAlert('alertPumpLongRun', alertPumpLongRun, '⚠️ Pompa menyala terlalu lama!');
                updateAlert('alertNoFlow', alertNoFlow, '⚠️ Pompa ON tapi tidak ada aliran!');
                updateAlert('alertPumpOverheat', alertPumpOverheat, '🔥 Pompa terlalu panas!');

                // UPDATE UI - INFO SISTEM
                document.getElementById('sensorStatus').textContent = 'Online';
                document.getElementById('lastUpdate').textContent = new Date().toLocaleTimeString('id-ID');

                // UPDATE GRAFIK
                riwayatLevel.push(waterLevelPercent);
                if (riwayatLevel.length > 20) {
                    riwayatLevel.shift();
                }
                updateChart();

            } catch (e) {
                console.error('Error:', e);
                document.getElementById('sensorStatus').textContent = 'Offline';
            }
        }

        // Jalankan
        ambilData();
        setInterval(ambilData, 3000); // setiap 3 detik
    </script>
@endsection
