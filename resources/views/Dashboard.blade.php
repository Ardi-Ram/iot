@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <h2 class="text-2xl font-semibold mb-6 text-base-dark">Dashboard Sensor</h2>

    <!-- Sensor Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Kartu Tinggi Air -->
        <div class="bg-base/10 p-6 rounded-2xl text-center shadow-md hover:shadow-lg transition">
            <p class="text-base font-medium">Tinggi Air</p>
            <h3 id="tinggi-air" class="text-4xl font-bold text-base-dark mt-2">--</h3>
        </div>

        <!-- Kartu Status Lampu -->
        <div class="bg-white p-6 rounded-2xl text-center shadow-md hover:shadow-lg transition border border-base/20">
            <p class="text-base font-medium">Status Lampu</p>
            <button id="status-lampu"
                class="bg-gray-400 text-white px-4 py-2 rounded-lg mt-3 cursor-default transition">--</button>
        </div>

        <!-- Kartu Suhu Ruangan -->
        <div class="bg-base/10 p-6 rounded-2xl text-center shadow-md hover:shadow-lg transition">
            <p class="text-base font-medium">Suhu Ruangan</p>
            <h3 id="suhu-ruangan" class="text-4xl font-bold text-base-dark mt-2">--</h3>
        </div>
    </div>

    <!-- Grafik -->
    <div class="mt-10 bg-white p-6 rounded-2xl shadow-md border border-base/20">
        <h3 class="text-xl font-semibold mb-4 text-base-dark">Grafik Data Sensor</h3>
        <canvas id="grafikSensor" class="w-full h-60"></canvas>
    </div>

    <!-- Script API & Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const apiUrl = "{{ url('/sensor') }}";

        async function loadData() {
            try {
                const response = await fetch(apiUrl);
                const data = await response.json();

                document.getElementById("tinggi-air").textContent = data.tinggi_air + " cm";
                document.getElementById("suhu-ruangan").textContent = data.suhu + "°C";

                const lampuBtn = document.getElementById("status-lampu");
                lampuBtn.textContent = data.lampu;
                lampuBtn.className =
                    "px-4 py-2 rounded-lg mt-3 text-white font-semibold transition " +
                    (data.lampu === "ON" ?
                        "bg-base-light hover:bg-base" :
                        "bg-gray-400 hover:bg-gray-500");

                updateChart(data.riwayat);

            } catch (error) {
                console.error("Gagal memuat data:", error);
            }
        }

        let chart;

        function updateChart(riwayat) {
            const ctx = document.getElementById("grafikSensor").getContext("2d");
            if (chart) chart.destroy();

            // Ambil warna langsung dari CSS variable
            const baseColor = getComputedStyle(document.documentElement).getPropertyValue('--base-color').trim();
            const baseColorLight = getComputedStyle(document.documentElement).getPropertyValue('--base-color-light').trim();
            const baseColorDark = getComputedStyle(document.documentElement).getPropertyValue('--base-color-dark').trim();

            chart = new Chart(ctx, {
                type: "line",
                data: {
                    labels: riwayat.map((_, i) => `Data ${i + 1}`),
                    datasets: [{
                        label: "Suhu Ruangan (°C)",
                        data: riwayat,
                        borderColor: baseColor,
                        backgroundColor: baseColorLight + "20", // sedikit transparan
                        fill: true,
                        tension: 0.3,
                        borderWidth: 2,
                        pointBackgroundColor: baseColorDark
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: "rgba(0,0,0,0.05)"
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            labels: {
                                color: baseColorDark
                            }
                        }
                    }
                }
            });
        }

        loadData();
        setInterval(loadData, 10000);
    </script>
@endsection
