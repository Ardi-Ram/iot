@extends('layouts.app')

@section('title', 'Monitoring Tinggi Air')

@section('content')
    <div class="p-6 space-y-6">

        <!-- Header -->
        <h1 class="text-2xl font-bold text-green-600 flex items-center gap-2">
            <span class="material-symbols-outlined text-green-600">water</span>
            Monitoring Tinggi Air
        </h1>

        <!-- Info Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Level Air -->
            <div class="rounded-full border-4 border-green-500 p-8 text-center">
                <div class="text-sm text-gray-500 mb-1">Level Air</div>
                <div id="waterLevel" class="text-4xl font-bold text-green-600">- %</div>
                <div id="waterCategory" class="text-sm text-gray-400 mt-1">-</div>
            </div>

            <!-- Status Pompa -->
            <div class="rounded-full border-4 border-green-400 p-8 text-center">
                <div class="text-sm text-gray-500 mb-1">Status Pompa</div>
                <div id="pumpStatus" class="text-2xl font-semibold text-green-600">-</div>
            </div>

            <!-- Mode -->
            <div class="rounded-full border-4 border-green-300 p-8 text-center">
                <div class="text-sm text-gray-500 mb-1">Mode</div>
                <div id="mode" class="text-2xl font-semibold text-green-600">-</div>
            </div>

        </div>

        <!-- Pengaturan -->
        <div class="bg-white border rounded-xl p-6">
            <h2 class="text-lg font-semibold text-green-600 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">settings</span>
                Pengaturan Tank
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input id="minLevel" type="number" placeholder="Min Level (%)"
                    class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 outline-none">

                <input id="maxLevel" type="number" placeholder="Max Level (%)"
                    class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 outline-none">

                <input id="tankHeight" type="number" placeholder="Tinggi Tank (cm)"
                    class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <button onclick="saveConfig()"
                class="mt-5 px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">save</span>
                Simpan Konfigurasi
            </button>
        </div>

    </div>

    <script>
        function loadTank() {
            fetch("{{ route('tinggi-air.data') }}")
                .then(res => res.json())
                .then(res => {

                    const level = res.water_level_percent ?? 0;

                    document.getElementById('waterLevel').innerText = level + ' %';
                    document.getElementById('pumpStatus').innerText = res.pump_status ?? '-';
                    document.getElementById('mode').innerText = res.auto_mode ? 'AUTO' : 'MANUAL';

                    // kategori
                    let category = 'Normal';
                    if (level < 30) category = 'Rendah';
                    if (level > 80) category = 'Penuh';

                    document.getElementById('waterCategory').innerText = category;
                })
                .catch(() => {
                    document.getElementById('waterLevel').innerText = 'Error';
                });
        }

        function saveConfig() {
            fetch("{{ route('tinggi-air.config') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    min_level: document.getElementById('minLevel').value,
                    max_level: document.getElementById('maxLevel').value,
                    tank_height: document.getElementById('tankHeight').value
                })
            });
        }

        loadTank();
        setInterval(loadTank, 5000);
    </script>
@endsection
