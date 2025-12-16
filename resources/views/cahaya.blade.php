@extends('layouts.app')

@section('title', 'Monitoring Intensitas Cahaya')

@section('content')
    <!-- Header -->
    <div class="flex items-center gap-3 mb-6">
        <div class="p-2 rounded-xl bg-[var(--base-color-light)]">
            <span class="material-symbols-outlined text-4xl" style="color: var(--base-color);">
                wb_sunny
            </span>
        </div>
        <div>
            <h1 class="text-3xl font-bold text-base-color leading-tight">
                Monitoring Intensitas Cahaya
            </h1>
            <p class="text-gray-600 text-sm">
                Pantau intensitas cahaya ruangan secara <strong>real-time</strong>.
            </p>
        </div>
    </div>

    <div class="w-24 h-1 mb-8 rounded-full" style="background-color: var(--base-color);"></div>

    <!-- Grid Utama -->
    <div class="grid md:grid-cols-2 gap-6 max-w-5xl mx-auto">

        <!-- Kiri: Status Cahaya -->
        <div class="bg-white p-6 rounded-2xl shadow-md border text-center flex flex-col justify-center"
            style="border-color: var(--base-color-light); min-height: 22rem;">

            <!-- ICON OUTLINE -->
            <span id="ikonCahaya" class="material-symbols-outlined text-7xl mb-4 text-yellow-500">
                light_mode
            </span>

            <!-- STATUS -->
            <h2 id="statusCahaya" class="text-2xl font-bold text-gray-700 mb-2">Memuat...</h2>

            <!-- NILAI INTENSITAS -->
            <p id="intensitasCahaya" class="text-lg text-gray-600 mb-4">---</p>

            <!-- BAR INDIKATOR -->
            <div class="w-full bg-gray-200 rounded-full h-4 mt-2 overflow-hidden">
                <div id="barIntensitas" class="h-4 rounded-full" style="background-color: var(--base-color); width: 0%;">
                </div>
            </div>

        </div>

        <!-- Kanan: Info Box -->
        <div class="grid grid-cols-1 gap-4">

            <!-- Info Ruangan -->
            <div class="bg-white p-5 rounded-2xl shadow-md border flex items-center gap-4"
                style="border-color: var(--base-color-light);">
                <span class="material-symbols-outlined text-4xl text-base-color">home</span>
                <div>
                    <p class="text-gray-600 text-sm">Ruangan</p>
                    <p class="text-xl font-semibold text-base-color">Ruang Kerja</p>
                </div>
            </div>

            <!-- Status Sensor -->
            <div class="bg-white p-5 rounded-2xl shadow-md border flex items-center gap-4"
                style="border-color: var(--base-color-light);">
                <span class="material-symbols-outlined text-4xl text-base-color">sensors</span>
                <div>
                    <p class="text-gray-600 text-sm">Status Sensor</p>
                    <p id="statusSensor" class="text-xl font-semibold text-base-color">Aktif</p>
                </div>
            </div>

            <!-- Last Update -->
            <div class="bg-white p-5 rounded-2xl shadow-md border flex items-center gap-4"
                style="border-color: var(--base-color-light);">
                <span class="material-symbols-outlined text-4xl text-base-color">schedule</span>
                <div>
                    <p class="text-gray-600 text-sm">Terakhir Update</p>
                    <p id="lastUpdate" class="text-xl font-semibold text-base-color">--:--</p>
                </div>
            </div>

        </div>

    </div>

    <!-- Grafik Riwayat -->
    <div class="bg-white p-6 rounded-2xl shadow-md border max-w-5xl mx-auto mt-8"
        style="border-color: var(--base-color-light);">

        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold flex items-center gap-2 text-base-color">
                <span class="material-symbols-outlined">show_chart</span>
                Riwayat Intensitas Cahaya
            </h2>

            <button id="filterBtn" class="px-4 py-2 rounded-lg text-white font-semibold text-sm"
                style="background-color: var(--base-color);">
                Filter
            </button>
        </div>

        <canvas id="chartCahaya" height="120"></canvas>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const apiUrl = "{{ route('cahaya.data') }}";
        let chartCahaya;

        async function ambilData() {
            try {
                const res = await fetch(apiUrl);
                const data = await res.json();

                const intensitas = data.intensitas ?? 0;
                const riwayat = data.riwayat ?? [150, 200, 250, 220, 300, 280, 270];

                // DOM
                const ikon = document.getElementById("ikonCahaya");
                const status = document.getElementById("statusCahaya");
                const intensEl = document.getElementById("intensitasCahaya");
                const bar = document.getElementById("barIntensitas");
                const update = document.getElementById("lastUpdate");

                intensEl.textContent = `${intensitas} lux`;

                // Status Cahaya + Icon Outline
                if (intensitas < 200) {
                    status.textContent = "Gelap";
                    status.className = "text-2xl font-bold text-blue-600 mb-2";
                    ikon.textContent = "dark_mode";
                    ikon.classList.add("text-blue-600");
                } else {
                    status.textContent = "Terang";
                    status.className = "text-2xl font-bold text-yellow-600 mb-2";
                    ikon.textContent = "light_mode";
                    ikon.classList.add("text-yellow-500");
                }

                // BAR PROGRESS (0–100%)
                const persen = Math.min(100, Math.max(0, intensitas / 4));
                bar.style.width = persen + "%";

                update.textContent = new Date().toLocaleTimeString("id-ID");

                updateChart(riwayat);

            } catch (err) {
                console.error("Gagal ambil data cahaya:", err);
            }
        }

        // CHART
        function updateChart(riwayat) {
            const ctx = document.getElementById("chartCahaya").getContext("2d");
            const baseColor = getComputedStyle(document.documentElement)
                .getPropertyValue('--base-color').trim();

            if (chartCahaya) chartCahaya.destroy();

            chartCahaya = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                    datasets: [{
                        data: riwayat,
                        borderColor: baseColor,
                        backgroundColor: baseColor + "22",
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            display: false
                        },
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        ambilData();
        setInterval(ambilData, 8000);
    </script>
@endsection
