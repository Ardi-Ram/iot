@extends('layouts.app')

@section('title', 'Monitoring Cahaya')

@section('content')
    <div class="max-w-6xl mx-auto p-6 space-y-6">

        <!-- HEADER -->
        <div class="flex items-center gap-3">
            <span class="material-icons-outlined text-green-600 text-4xl">lightbulb</span>
            <h1 class="border-b border-gray-100 font-bold text-green-600">Monitoring Lampu & Cahaya</h1>
        </div>

        <!-- INFO CARDS - IMPROVED -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div
                class="border rounded-2xl p-8 bg-gradient-to-br from-white to-gray-50 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex flex-col items-center justify-center min-h-[200px]">
                    <span id="lampIcon" class="material-icons-outlined text-gray-400 transition-colors duration-300"
                        style="font-size: 96px;">lightbulb_outline</span>
                    <div class="text-sm text-gray-500 font-medium uppercase tracking-wide mt-4 mb-2">Status Lampu</div>
                    <div id="status" class="text-2xl font-bold text-gray-700">-</div>
                </div>
            </div>

            <!-- Intensitas Cahaya Card -->
            <div
                class="border rounded-2xl p-6 bg-gradient-to-br from-yellow-50 to-orange-50 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex flex-col items-center">
                    <div class="bg-yellow-100 rounded-full p-4 mb-4">
                        <span id="luxIcon" class="material-icons-outlined text-yellow-600 text-5xl">wb_sunny</span>
                    </div>
                    <div class="text-xs text-gray-500 font-medium uppercase tracking-wide mb-2">Intensitas Cahaya</div>
                    <div id="lux" class="text-2xl font-bold text-gray-700">- lux</div>
                    <div id="luxCategory"
                        class="mt-3 px-4 py-1.5 bg-white/50 rounded-full text-xl font-semibold text-gray-600">-</div>
                </div>
            </div>

            <!-- Mode Card -->
            <div
                class="border rounded-2xl p-6 bg-gradient-to-br from-blue-50 to-indigo-50 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex flex-col items-center">
                    <div class="bg-blue-100 rounded-full p-4 mb-4">
                        <span id="modeIcon" class="material-icons-outlined text-blue-600 text-5xl">settings</span>
                    </div>
                    <div class="text-xs text-gray-500 font-medium uppercase tracking-wide mb-2">Mode Operasi</div>
                    <div id="mode" class="text-2xl font-bold text-gray-700">-</div>
                    <div id="modeDesc" class="mt-3 text-xs text-gray-500 text-center font-medium">-</div>
                </div>
            </div>
        </div>

        <!-- CONTROL -->
        <div class="border rounded-2xl p-6 space-y-6 bg-white shadow-sm">
            <h2 class="text-xl font-semibold text-green-600 flex items-center gap-2">
                <span class="material-icons-outlined">tune</span>
                Pengaturan Lampu
            </h2>

            <!-- MODE -->
            <div class="flex flex-wrap items-center gap-3">
                <select id="modeSelect"
                    class="border rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <option value="AUTO_LUX">Auto Lux</option>
                    <option value="AUTO_TIME">Auto Time</option>
                    <option value="MANUAL">Manual</option>
                </select>

                <button id="modeBtn" onclick="setMode()"
                    class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    <span id="modeBtnText">Set Mode</span>
                    <span id="modeLoader" class="material-icons-outlined hidden animate-spin">autorenew</span>
                </button>
            </div>

            <!-- AUTO LUX -->
            <div id="luxConfig" class="hidden border rounded-xl p-4 space-y-3 bg-green-50">
                <div class="font-semibold text-green-600 flex items-center gap-2">
                    <span class="material-icons-outlined">wb_twilight</span>
                    Auto Lux (Threshold)
                </div>

                <input id="lux_threshold" type="number" min="0"
                    class="border rounded px-4 py-2 w-full focus:ring-2 focus:ring-green-500 focus:border-green-500"
                    placeholder="Contoh: 50 lux">

                <button id="luxBtn" onclick="updateLux()"
                    class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    <span id="luxBtnText">Simpan Threshold</span>
                    <span id="luxLoader" class="material-icons-outlined hidden animate-spin text-sm">autorenew</span>
                </button>
            </div>

            <!-- AUTO TIME -->
            <div id="timeConfig" class="hidden border rounded-xl p-4 space-y-4 bg-blue-50">
                <div class="font-semibold text-blue-600 flex items-center gap-2">
                    <span class="material-icons-outlined">schedule</span>
                    Auto Time
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs text-gray-600 mb-1 block">Jam Mulai</label>
                        <input id="start_time" type="time"
                            class="border rounded px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="text-xs text-gray-600 mb-1 block">Jam Selesai</label>
                        <input id="end_time" type="time"
                            class="border rounded px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label class="text-xs text-gray-600 mb-2 block">Hari Aktif</label>
                    <div class="grid grid-cols-4 gap-2 text-sm">
                        @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                            <label class="flex items-center gap-1 cursor-pointer hover:text-blue-600">
                                <input type="checkbox" class="dayCheck rounded text-blue-600 focus:ring-blue-500"
                                    value="{{ $day }}">
                                {{ $day }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <button id="timeBtn" onclick="updateTime()"
                    class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    <span id="timeBtnText">Simpan Jadwal</span>
                    <span id="timeLoader" class="material-icons-outlined hidden animate-spin text-sm">autorenew</span>
                </button>
            </div>

            <!-- MANUAL -->
            <div class="border rounded-xl p-4 bg-gray-50">
                <div class="font-semibold text-gray-600 mb-3 flex items-center gap-2">
                    <span class="material-icons-outlined">touch_app</span>
                    Kontrol Manual
                </div>
                <button id="manualBtn" onclick="manualToggle()"
                    class="flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-gray-400 text-white font-semibold hover:opacity-90 transition-all disabled:opacity-50 disabled:cursor-not-allowed min-w-[120px]">
                    <span id="manualBtnText">Loading...</span>
                    <span id="manualLoader" class="material-icons-outlined hidden animate-spin text-sm">autorenew</span>
                </button>
            </div>
        </div>
    </div>

    <link href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined" rel="stylesheet">

    <script>
        let currentStatus = null

        function showConfig(mode) {
            luxConfig.classList.toggle('hidden', mode !== 'AUTO_LUX')
            timeConfig.classList.toggle('hidden', mode !== 'AUTO_TIME')
        }

        function categorizeLux(lux) {
            if (lux <= 10) return ['Gelap', 'dark_mode']
            if (lux <= 50) return ['Remang', 'nights_stay']
            if (lux <= 200) return ['Terang', 'wb_sunny']
            return ['Sangat Terang', 'wb_sunny']
        }

        function getModeDescription(mode) {
            const descriptions = {
                'AUTO_LUX': 'Otomatis berdasarkan cahaya',
                'AUTO_TIME': 'Otomatis berdasarkan jadwal',
                'MANUAL': 'Kontrol manual pengguna'
            }
            return descriptions[mode] || '-'
        }

        function getModeIcon(mode) {
            const icons = {
                'AUTO_LUX': 'wb_twilight',
                'AUTO_TIME': 'schedule',
                'MANUAL': 'touch_app'
            }
            return icons[mode] || 'settings'
        }

        function loadData() {
            fetch("{{ route('cahaya.data') }}")
                .then(r => r.json())
                .then(res => {
                    const u = res.unit
                    const s = res.settings

                    currentStatus = u.lamp_status

                    // Status Lampu
                    // Status Lampu
                    status.innerText = u.lamp_status

                    if (u.lamp_status === 'ON') {
                        lampIcon.className =
                            'material-icons-outlined text-yellow-500 transition-colors duration-300'
                        lampIcon.style.fontSize = '96px'
                        lampIcon.innerText = 'lightbulb'
                    } else {
                        lampIcon.className =
                            'material-icons-outlined text-gray-400 transition-colors duration-300'
                        lampIcon.style.fontSize = '96px'
                        lampIcon.innerText = 'lightbulb'
                    }

                    // Intensitas Cahaya
                    lux.innerText = u.current_lux + ' lux'
                    const [label, icon] = categorizeLux(u.current_lux)
                    luxCategory.innerText = label
                    luxIcon.innerText = icon

                    // Mode
                    mode.innerText = u.mode
                    modeDesc.innerText = getModeDescription(u.mode)
                    modeIcon.innerText = getModeIcon(u.mode)

                    modeSelect.value = u.mode
                    showConfig(u.mode)

                    // isi config dari API
                    if (s?.lux_threshold) lux_threshold.value = s.lux_threshold
                    if (s?.start_time) start_time.value = s.start_time
                    if (s?.end_time) end_time.value = s.end_time
                    if (s?.active_days) {
                        document.querySelectorAll('.dayCheck').forEach(cb => {
                            cb.checked = s.active_days.includes(cb.value)
                        })
                    }

                    // Manual Button
                    manualBtnText.innerText = u.lamp_status === 'ON' ? 'Matikan Lampu' : 'Nyalakan Lampu'
                    manualBtn.className = u.lamp_status === 'ON' ?
                        'flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold transition-all disabled:opacity-50 disabled:cursor-not-allowed min-w-[120px]' :
                        'flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-green-600 hover:bg-green-700 text-white font-semibold transition-all disabled:opacity-50 disabled:cursor-not-allowed min-w-[120px]'
                })
        }

        setInterval(loadData, 5000)
        loadData()

        modeSelect.addEventListener('change', () => showConfig(modeSelect.value))

        function setMode() {
            // Tampilkan loader
            modeLoader.classList.remove('hidden')
            modeBtnText.innerText = 'Mengubah...'
            modeBtn.disabled = true

            fetch("{{ route('cahaya.setMode') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        mode: modeSelect.value
                    })
                })
                .then(r => r.json())
                .then(() => {
                    // Sembunyikan loader
                    modeLoader.classList.add('hidden')
                    modeBtnText.innerText = 'Set Mode'
                    modeBtn.disabled = false

                    // Tampilkan alert
                    alert('✓ Mode berhasil diubah ke ' + modeSelect.value)
                    loadData()
                })
                .catch(() => {
                    // Sembunyikan loader jika error
                    modeLoader.classList.add('hidden')
                    modeBtnText.innerText = 'Set Mode'
                    modeBtn.disabled = false
                    alert('✗ Gagal mengubah mode')
                })
        }

        function updateLux() {
            // Tampilkan loader
            luxLoader.classList.remove('hidden')
            luxBtnText.innerText = 'Menyimpan...'
            luxBtn.disabled = true

            fetch("{{ route('cahaya.updateConfig') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        lux_threshold: lux_threshold.value
                    })
                })
                .then(r => r.json())
                .then(() => {
                    // Sembunyikan loader
                    luxLoader.classList.add('hidden')
                    luxBtnText.innerText = 'Simpan Threshold'
                    luxBtn.disabled = false

                    alert('✓ Threshold cahaya berhasil disimpan: ' + lux_threshold.value + ' lux')
                })
                .catch(() => {
                    // Sembunyikan loader
                    luxLoader.classList.add('hidden')
                    luxBtnText.innerText = 'Simpan Threshold'
                    luxBtn.disabled = false

                    alert('✗ Gagal menyimpan threshold cahaya')
                })
        }

        function updateTime() {
            const days = [...document.querySelectorAll('.dayCheck:checked')]
                .map(d => d.value)

            fetch("{{ route('cahaya.updateConfig') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        start_time: start_time.value,
                        end_time: end_time.value,
                        active_days: days.join(',') // 🔥 FIX
                    })
                })
                .then(r => r.json())
                .then(() => {
                    alert('✓ Jadwal berhasil disimpan')
                    loadData()
                })
        }

        function manualToggle() {
            // Tampilkan loader
            manualLoader.classList.remove('hidden')
            const originalText = manualBtnText.innerText
            manualBtnText.innerText = 'Memproses...'
            manualBtn.disabled = true

            fetch("{{ route('cahaya.manual') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        command: currentStatus === 'ON' ? 'OFF' : 'ON'
                    })
                })
                .then(() => {
                    // Sembunyikan loader
                    manualLoader.classList.add('hidden')
                    manualBtn.disabled = false

                    loadData()
                })
                .catch(() => {
                    // Sembunyikan loader
                    manualLoader.classList.add('hidden')
                    manualBtnText.innerText = originalText
                    manualBtn.disabled = false

                    alert('✗ Gagal mengubah status lampu')
                })
        }
    </script>
@endsection
