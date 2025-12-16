@extends('layouts.app')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="px-6 py-4 bg-gradient-to-br from-green-50 to-white min-h-screen">
        <h2 class="text-3xl font-bold text-green-700 mb-1">Monitoring Suhu & Kelembapan Ruangan</h2>
        <p class="text-gray-600 mb-6">Pantau kondisi ruangan Anda secara real-time dengan sensor DHT11</p>

        <!-- GRID UTAMA -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- KOLOM KIRI: SUHU & KELEMBAPAN -->
            <div class="lg:col-span-2 space-y-6">

                <!-- CARD SUHU & KELEMBAPAN -->
                <div class="bg-white border border-green-200 rounded-2xl shadow-lg p-6 min-h-[450px]">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">Temperature & Humidity</h3>
                        <span class="material-symbols-outlined text-green-600 text-4xl">device_thermostat</span>
                    </div>

                    <!-- DISPLAY SUHU & KELEMBAPAN -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                        <!-- SUHU -->
                        <div class="text-center">
                            <div
                                class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl p-6 border border-orange-200">
                                <div class="flex justify-center items-center mb-3">
                                    <span class="material-symbols-outlined text-orange-500 text-5xl">thermostat</span>
                                </div>
                                <p class="text-gray-600 text-sm mb-2">Suhu Ruangan</p>
                                <p id="suhuValue" class="text-6xl font-bold text-orange-600 mb-2">-- °C</p>
                                <div id="suhuRange"
                                    class="inline-block px-4 py-1 bg-white rounded-full text-sm font-semibold">
                                    Normal: 22-28°C
                                </div>
                            </div>
                        </div>

                        <!-- KELEMBAPAN -->
                        <div class="text-center">
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6 border border-blue-200">
                                <div class="flex justify-center items-center mb-3">
                                    <span class="material-symbols-outlined text-blue-500 text-5xl">water_drop</span>
                                </div>
                                <p class="text-gray-600 text-sm mb-2">Kelembapan</p>
                                <p id="humidityValue" class="text-6xl font-bold text-blue-600 mb-2">-- %</p>
                                <div id="humidityRange"
                                    class="inline-block px-4 py-1 bg-white rounded-full text-sm font-semibold">
                                    Normal: 40-65%
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- COMFORT STATUS -->
                    <div class="text-center">
                        <div id="comfortCard"
                            class="bg-green-50 border-2 border-green-300 rounded-xl p-4 transition-all duration-500">
                            <p class="text-gray-600 text-sm mb-2">Status Kenyamanan Ruangan</p>
                            <div class="flex items-center justify-center gap-3">
                                <span id="comfortIcon"
                                    class="material-symbols-outlined text-4xl text-green-600">sentiment_satisfied</span>
                                <p id="comfortStatus" class="text-3xl font-bold text-green-600">NYAMAN</p>
                            </div>
                            <p id="comfortDesc" class="text-sm text-gray-600 mt-2">Kondisi ruangan dalam keadaan ideal</p>
                        </div>
                    </div>
                </div>

                <!-- CARD GRAFIK HISTORIS -->
                <div class="bg-white border border-green-200 rounded-2xl shadow-lg p-6 min-h-[400px]">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">Grafik Real-time</h3>
                        <span class="material-symbols-outlined text-green-600 text-3xl">show_chart</span>
                    </div>

                    <!-- Tab Selector -->
                    <div class="flex gap-2 mb-4">
                        <button onclick="switchChart('temperature')" id="btnTemp"
                            class="flex-1 px-4 py-2 bg-orange-500 text-white rounded-lg font-semibold transition-all">
                            <span class="material-symbols-outlined text-sm">thermostat</span> Suhu
                        </button>
                        <button onclick="switchChart('humidity')" id="btnHumid"
                            class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold transition-all">
                            <span class="material-symbols-outlined text-sm">water_drop</span> Kelembapan
                        </button>
                    </div>

                    <!-- Container Chart -->
                    <div class="relative w-full" style="height: 280px;">
                        <canvas id="chartTempHumid"></canvas>
                    </div>
                </div>

            </div>

            <!-- KOLOM KANAN: STATUS & ALERTS -->
            <div class="space-y-6">

                <!-- CARD ROOM STATUS -->
                <div class="bg-white border border-green-200 rounded-2xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">Status Ruangan</h3>
                        <span class="material-symbols-outlined text-green-600 text-3xl">home</span>
                    </div>

                    <div class="text-center py-4">
                        <div id="roomStatusIndicator"
                            class="w-24 h-24 mx-auto rounded-full flex items-center justify-center mb-3 transition-all duration-500 bg-green-100">
                            <span class="material-symbols-outlined text-5xl text-green-600">check_circle</span>
                        </div>
                        <p id="roomStatusText" class="text-2xl font-bold text-green-600 mb-1">NORMAL</p>
                        <p id="roomStatusDesc" class="text-sm text-gray-600">Semua kondisi baik</p>
                    </div>

                    <!-- Info Box -->
                    <div class="space-y-3 mt-4">
                        <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg">
                            <span class="material-symbols-outlined text-green-600">location_on</span>
                            <div>
                                <p class="text-xs text-gray-600">Lokasi</p>
                                <p class="text-sm font-semibold text-gray-800">Ruang Kerja</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-blue-50 rounded-lg">
                            <span class="material-symbols-outlined text-blue-600">sensors</span>
                            <div>
                                <p class="text-xs text-gray-600">Sensor</p>
                                <p id="sensorStatus" class="text-sm font-semibold text-gray-800">DHT11 - Online</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-purple-50 rounded-lg">
                            <span class="material-symbols-outlined text-purple-600">schedule</span>
                            <div>
                                <p class="text-xs text-gray-600">Last Update</p>
                                <p id="lastUpdate" class="text-sm font-semibold text-gray-800">--:--:--</p>
                            </div>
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
                        <!-- Alert High Temperature -->
                        <div id="alertHighTemp" class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 transition-all">
                            <span class="material-symbols-outlined text-gray-400">local_fire_department</span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-700">Suhu Terlalu Tinggi</p>
                                <p class="text-xs text-gray-500">Normal (< 32°C)</p>
                            </div>
                        </div>

                        <!-- Alert High Humidity -->
                        <div id="alertHighHumidity"
                            class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 transition-all">
                            <span class="material-symbols-outlined text-gray-400">water_drop</span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-700">Kelembapan Tinggi</p>
                                <p class="text-xs text-gray-500">Normal (< 80%)</p>
                            </div>
                        </div>

                        <!-- Alert Low Humidity -->
                        <div id="alertLowHumidity"
                            class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 transition-all">
                            <span class="material-symbols-outlined text-gray-400">air</span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-700">Kelembapan Rendah</p>
                                <p class="text-xs text-gray-500">Normal (> 25%)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD GUIDELINES -->
                <div
                    class="bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 rounded-2xl shadow-lg p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="material-symbols-outlined text-green-600 text-2xl">lightbulb</span>
                        <h4 class="text-lg font-semibold text-gray-800">Panduan Kenyamanan</h4>
                    </div>
                    <div class="space-y-2 text-sm text-gray-700">
                        <div class="flex items-start gap-2">
                            <span class="text-green-600">✓</span>
                            <p><strong>Nyaman:</strong> 22-28°C, 40-65% RH</p>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-orange-500">⚠</span>
                            <p><strong>Panas:</strong> > 30°C</p>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-blue-500">⚠</span>
                            <p><strong>Lembab:</strong> > 70% RH</p>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="text-amber-500">⚠</span>
                            <p><strong>Kering:</strong>
                                < 30% RH</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        const apiUrl = "{{ route('suhu.data') }}";

        let chart = null;
        let riwayatTemp = [];
        let riwayatHumid = [];
        let currentChartType = 'temperature';

        // CHART FUNCTION
        function updateChart() {
            const ctx = document.getElementById('chartTempHumid').getContext('2d');

            if (chart) chart.destroy();

            const isTemp = currentChartType === 'temperature';
            const data = isTemp ? riwayatTemp : riwayatHumid;
            const color = isTemp ? 'rgba(251, 146, 60, 1)' : 'rgba(59, 130, 246, 1)'; // Orange / Blue
            const bgColor = isTemp ? 'rgba(251, 146, 60, 0.2)' : 'rgba(59, 130, 246, 0.2)';
            const label = isTemp ? 'Suhu (°C)' : 'Kelembapan (%)';

            chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.map((_, i) => `T-${data.length - i}`),
                    datasets: [{
                        label: label,
                        data: data,
                        borderColor: color,
                        backgroundColor: bgColor,
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: color,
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
                            beginAtZero: isTemp ? false : true,
                            min: isTemp ? 15 : 0,
                            max: isTemp ? 40 : 100,
                        }
                    }
                }
            });
        }

        // SWITCH CHART
        function switchChart(type) {
            currentChartType = type;

            const btnTemp = document.getElementById('btnTemp');
            const btnHumid = document.getElementById('btnHumid');

            if (type === 'temperature') {
                btnTemp.className = 'flex-1 px-4 py-2 bg-orange-500 text-white rounded-lg font-semibold transition-all';
                btnHumid.className = 'flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold transition-all';
            } else {
                btnTemp.className = 'flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold transition-all';
                btnHumid.className = 'flex-1 px-4 py-2 bg-blue-500 text-white rounded-lg font-semibold transition-all';
            }

            updateChart();
        }

        // UPDATE ALERT UI
        function updateAlert(elementId, isActive, message) {
            const el = document.getElementById(elementId);
            const icon = el.querySelector('.material-symbols-outlined');
            const desc = el.querySelectorAll('p')[1];

            if (isActive) {
                el.className = 'flex items-center gap-3 p-3 rounded-lg bg-red-100 border border-red-300 transition-all';
                icon.classList.remove('text-gray-400');
                icon.classList.add('text-red-600');
                desc.textContent = message;
                desc.className = 'text-xs text-red-600 font-semibold';
            } else {
                el.className = 'flex items-center gap-3 p-3 rounded-lg bg-gray-50 transition-all';
                icon.classList.remove('text-red-600');
                icon.classList.add('text-gray-400');
                desc.textContent = message;
                desc.className = 'text-xs text-gray-500';
            }
        }

        // UPDATE COMFORT STATUS UI
        function updateComfortStatus(status) {
            const card = document.getElementById('comfortCard');
            const icon = document.getElementById('comfortIcon');
            const text = document.getElementById('comfortStatus');
            const desc = document.getElementById('comfortDesc');

            switch (status) {
                case 'comfortable':
                    card.className = 'bg-green-50 border-2 border-green-300 rounded-xl p-4 transition-all duration-500';
                    icon.textContent = 'sentiment_satisfied';
                    icon.className = 'material-symbols-outlined text-4xl text-green-600';
                    text.textContent = 'NYAMAN';
                    text.className = 'text-3xl font-bold text-green-600';
                    desc.textContent = 'Kondisi ruangan dalam keadaan ideal';
                    desc.className = 'text-sm text-green-700 mt-2';
                    break;
                case 'hot':
                    card.className = 'bg-orange-50 border-2 border-orange-300 rounded-xl p-4 transition-all duration-500';
                    icon.textContent = 'local_fire_department';
                    icon.className = 'material-symbols-outlined text-4xl text-orange-600';
                    text.textContent = 'PANAS';
                    text.className = 'text-3xl font-bold text-orange-600';
                    desc.textContent = 'Suhu ruangan terlalu tinggi';
                    desc.className = 'text-sm text-orange-700 mt-2';
                    break;
                case 'humid':
                    card.className = 'bg-blue-50 border-2 border-blue-300 rounded-xl p-4 transition-all duration-500';
                    icon.textContent = 'water_drop';
                    icon.className = 'material-symbols-outlined text-4xl text-blue-600';
                    text.textContent = 'LEMBAB';
                    text.className = 'text-3xl font-bold text-blue-600';
                    desc.textContent = 'Kelembapan terlalu tinggi';
                    desc.className = 'text-sm text-blue-700 mt-2';
                    break;
                case 'dry':
                    card.className = 'bg-amber-50 border-2 border-amber-300 rounded-xl p-4 transition-all duration-500';
                    icon.textContent = 'air';
                    icon.className = 'material-symbols-outlined text-4xl text-amber-600';
                    text.textContent = 'KERING';
                    text.className = 'text-3xl font-bold text-amber-600';
                    desc.textContent = 'Kelembapan terlalu rendah';
                    desc.className = 'text-sm text-amber-700 mt-2';
                    break;
            }
        }

        // AMBIL DATA API
        async function ambilData() {
            try {
                const res = await fetch(apiUrl);
                const data = await res.json();

                const temperature = data.realtime.room_temperature_c;
                const humidity = data.realtime.room_humidity_percent;
                const comfortStatus = data.realtime.comfort_status;
                const roomStatus = data.room_status;
                const alerts = data.alerts;

                // UPDATE DISPLAY SUHU & KELEMBAPAN
                document.getElementById('suhuValue').textContent = temperature.toFixed(1) + ' °C';
                document.getElementById('humidityValue').textContent = humidity.toFixed(1) + ' %';

                // UPDATE COMFORT STATUS
                updateComfortStatus(comfortStatus);

                // UPDATE ROOM STATUS
                const roomIndicator = document.getElementById('roomStatusIndicator');
                const roomText = document.getElementById('roomStatusText');
                const roomDesc = document.getElementById('roomStatusDesc');

                if (roomStatus === 'alert') {
                    roomIndicator.className =
                        'w-24 h-24 mx-auto rounded-full flex items-center justify-center mb-3 transition-all duration-500 bg-red-100 animate-pulse';
                    roomIndicator.querySelector('span').textContent = 'warning';
                    roomIndicator.querySelector('span').className = 'material-symbols-outlined text-5xl text-red-600';
                    roomText.textContent = 'ALERT';
                    roomText.className = 'text-2xl font-bold text-red-600 mb-1';
                    roomDesc.textContent = 'Ada kondisi tidak normal';
                    roomDesc.className = 'text-sm text-red-600';
                } else {
                    roomIndicator.className =
                        'w-24 h-24 mx-auto rounded-full flex items-center justify-center mb-3 transition-all duration-500 bg-green-100';
                    roomIndicator.querySelector('span').textContent = 'check_circle';
                    roomIndicator.querySelector('span').className = 'material-symbols-outlined text-5xl text-green-600';
                    roomText.textContent = 'NORMAL';
                    roomText.className = 'text-2xl font-bold text-green-600 mb-1';
                    roomDesc.textContent = 'Semua kondisi baik';
                    roomDesc.className = 'text-sm text-gray-600';
                }

                // UPDATE ALERTS
                updateAlert('alertHighTemp', alerts.high_temp, alerts.high_temp ? '⚠️ Suhu > 32°C!' :
                'Normal (< 32°C)');
                updateAlert('alertHighHumidity', alerts.high_humidity, alerts.high_humidity ? '⚠️ RH > 80%!' :
                    'Normal (< 80%)');
                updateAlert('alertLowHumidity', alerts.low_humidity, alerts.low_humidity ? '⚠️ RH < 25%!' :
                    'Normal (> 25%)');

                // UPDATE SENSOR STATUS
                document.getElementById('sensorStatus').textContent = 'DHT11 - Online';
                document.getElementById('lastUpdate').textContent = new Date().toLocaleTimeString('id-ID');

                // UPDATE GRAFIK
                riwayatTemp.push(temperature);
                riwayatHumid.push(humidity);

                if (riwayatTemp.length > 20) riwayatTemp.shift();
                if (riwayatHumid.length > 20) riwayatHumid.shift();

                updateChart();

            } catch (e) {
                console.error('Error:', e);
                document.getElementById('sensorStatus').textContent = 'DHT11 - Offline';
            }
        }

        // Jalankan
        ambilData();
        setInterval(ambilData, 3000); // setiap 3 detik
    </script>
@endsection
