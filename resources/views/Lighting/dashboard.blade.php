<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Lighting Controller - Unit {{ $unit_id }}</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }

        .card {
            border-radius: 12px;
        }

        .lux-value {
            font-size: 40px;
            font-weight: bold;
        }

        .lamp-on {
            color: green;
            font-weight: bold;
        }

        .lamp-off {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="container py-4">

        <h2 class="mb-4 fw-bold">Lighting Unit #{{ $unit_id }}</h2>

        <div class="mb-3">
            <h5>Waktu Sekarang:
                <span id="current-time" class="fw-bold text-primary"></span>
            </h5>
        </div>

        <div class="row g-3">

            <!-- STATUS -->
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <h5 class="fw-bold mb-2">Status Sensor</h5>
                    <div class="lux-value" id="luxValue">--</div>

                    <div id="lampStatus" class="mt-2 fw-bold"></div>

                    <div class="mt-3">
                        Mode:
                        <span id="modeValue" class="fw-bold text-primary"></span>
                    </div>
                </div>
            </div>

            <!-- MANUAL CONTROL -->
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <h5 class="fw-bold mb-3">Manual Control</h5>

                    <button class="btn btn-success w-100 mb-2" onclick="sendManual('ON')">
                        Turn ON
                    </button>

                    <button class="btn btn-danger w-100" onclick="sendManual('OFF')">
                        Turn OFF
                    </button>
                </div>
            </div>

            <!-- MODE -->
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <h5 class="fw-bold mb-2">Change Mode</h5>

                    <!-- MODE AKTIF DARI DATABASE -->
                    <p class="text-muted mb-2">
                        Current Mode: <span id="currentModeLabel" class="fw-bold">-</span>
                    </p>

                    <!-- FORM PEMILIHAN MODE -->
                    <select id="modeSelect" class="form-select mb-3">
                        <option value="AUTO_LUX">AUTO_LUX</option>
                        <option value="AUTO_TIME">AUTO_TIME</option>
                        <option value="MANUAL">MANUAL</option>
                    </select>

                    <button class="btn btn-primary w-100" onclick="changeMode()">
                        Apply Mode
                    </button>
                </div>
            </div>
        </div>

        <!-- CONFIGURATION -->
        <div class="card p-3 shadow-sm mt-4">
            <h5 class="fw-bold mb-3">Configuration</h5>

            <div class="row g-3">

                <div class="col-md-3">
                    <label class="form-label">Lux Threshold</label>
                    <input id="threshold" class="form-control" type="number"
                        value="{{ $settings->lux_threshold ?? '' }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Auto ON Delay (sec) {{ $settings->auto_on_delay_sec }}</label>
                    <input id="onDelay" class="form-control" type="number"
                        value="{{ $settings->auto_on_delay_sec ?? '' }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Auto OFF Delay (sec)</label>
                    <input id="offDelay" class="form-control" type="number"
                        value="{{ $settings->auto_off_delay_sec ?? '' }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Active Days</label>
                    <input id="days" class="form-control" value="{{ $settings->active_days ?? '' }}"
                        placeholder="Mon,Tue,Wed,...">
                </div>

                <div class="col-md-3">
                    <label class="form-label">On Time</label>
                    <input id="onTime" class="form-control" type="time" value="{{ $settings->on_time ?? '' }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Off Time</label>
                    <input id="offTime" class="form-control" type="time" value="{{ $settings->off_time ?? '' }}">
                </div>

            </div>

            <button class="btn btn-warning mt-3" onclick="saveConfig()">Save Config</button>
        </div>


    </div>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <script>
        const unit = "{{ $unit_id }}";

        // ==================== LOAD STATUS ====================
        function loadStatus() {
            $.get(`/api/lighting/${unit}/status`, function(res) {

                // Update LUX
                $("#luxValue").text(res.lux + " lx");

                // Update label mode aktif (bukan dropdown)
                $("#modeValue").text(res.mode); // jika ini dipakai di UI
                $("#currentModeLabel").text(res.mode); // kalau pakai label baru

                // HAPUS auto-select dropdown (biarin user yang pilih)
                // $("#modeSelect").val(res.mode);   ❌ JANGAN

                // Update lampu
                if (res.lamp_status === "ON") {
                    $("#lampStatus").html(`<span class="lamp-on">Lamp: ON</span>`);
                } else {
                    $("#lampStatus").html(`<span class="lamp-off">Lamp: OFF</span>`);
                }
            });
        }


        function loadConfig() {
            $.get(`/api/lighting/${unit}/config`, function(res) {
                if (!res) return;

                $("#threshold").val(res.lux_threshold);
                $("#onDelay").val(res.auto_on_delay_sec);
                $("#offDelay").val(res.auto_off_delay_sec);
                $("#onTime").val(res.on_time);
                $("#offTime").val(res.off_time);
                $("#days").val(res.active_days);
            });
        }


        // Auto refresh tiap 1 detik
        setInterval(loadStatus, 1000);
        loadStatus();
        loadConfig();


        // ==================== MANUAL CONTROL ====================
        function sendManual(cmd) {
            $.post(`/api/lighting/${unit}/manual`, {
                command: cmd,
                _token: $('meta[name="csrf-token"]').attr('content')
            });
        }


        // ==================== CHANGE MODE ====================
        function changeMode() {
            const mode = $("#modeSelect").val();

            $.post(`/api/lighting/${unit}/mode`, {
                mode: mode,
                _token: $('meta[name="csrf-token"]').attr('content')
            }, function() {
                alert("Mode updated!");
                loadStatus(); // refresh biar label mode aktif ikut berubah
            });
        }



        // ==================== SAVE CONFIG ====================
        function saveConfig() {
            $.post(`/api/lighting/${unit}/config`, {
                    lux_threshold: $("#threshold").val(),
                    auto_on_delay_sec: $("#onDelay").val(),
                    auto_off_delay_sec: $("#offDelay").val(),
                    on_time: $("#onTime").val(),
                    off_time: $("#offTime").val(),
                    active_days: $("#days").val(),
                    _token: $('meta[name="csrf-token"]').attr('content')
                })
                .done(() => alert("Config saved!"))
                .fail((xhr) => alert("Failed: " + xhr.responseText));
        }


        // ==================== CLOCK ====================
        function updateClock() {
            const now = new Date();

            document.getElementById("current-time").textContent =
                now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
        }

        setInterval(updateClock, 1000);
        updateClock();
    </script>

</body>

</html>
