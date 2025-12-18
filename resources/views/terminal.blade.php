@extends('layouts.app')

@section('content')
    <div class="p-6 max-w-4xl mx-auto">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-green-600 flex items-center gap-2">
                <span class="material-icons-outlined">power</span>
                Kontrol Terminal
            </h1>
            <div class="text-sm text-gray-500">
                ID: {{ $terminalCode }}
            </div>
        </div>

        <!-- Card -->
        <div class="bg-white border border-green-300 rounded-2xl p-6 shadow-sm">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Relay 1 -->
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-medium">Relay 1</div>
                        <div class="text-xs text-gray-500">Output utama</div>
                    </div>

                    <button onclick="toggleRelay(1)" id="relay1"
                        class="relative w-14 h-8 bg-gray-300 rounded-full transition">
                        <span class="absolute top-1 left-1 w-6 h-6 bg-white rounded-full transition"></span>
                    </button>
                </div>

                <!-- Relay 2 -->
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-medium">Relay 2</div>
                        <div class="text-xs text-gray-500">Output cadangan</div>
                    </div>

                    <button onclick="toggleRelay(2)" id="relay2"
                        class="relative w-14 h-8 bg-gray-300 rounded-full transition">
                        <span class="absolute top-1 left-1 w-6 h-6 bg-white rounded-full transition"></span>
                    </button>
                </div>
            </div>

            <!-- Info -->
            <div class="mt-6 pt-4 border-t border-gray-200 text-sm text-gray-600 space-y-1">
                <div>Mode: <span class="font-medium text-green-600">Manual</span></div>
                <div>Last Update: <span id="lastUpdate">-</span></div>
            </div>
        </div>
    </div>

    <script>
        let relayState = {
            1: 0,
            2: 0
        };

        function applySwitch(channel) {
            const btn = document.getElementById('relay' + channel);
            const knob = btn.querySelector('span');

            if (relayState[channel]) {
                btn.classList.remove('bg-gray-300');
                btn.classList.add('bg-green-500');
                knob.style.transform = 'translateX(24px)';
            } else {
                btn.classList.add('bg-gray-300');
                btn.classList.remove('bg-green-500');
                knob.style.transform = 'translateX(0)';
            }
        }

        function toggleRelay(channel) {
            relayState[channel] = relayState[channel] ? 0 : 1;

            fetch("{{ route('terminal.control', $terminalCode) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        is_on1: relayState[1],
                        is_on2: relayState[2]
                    })
                })
                .then(res => res.json())
                .then(res => {
                    if (res.status) {
                        applySwitch(channel);
                        document.getElementById('lastUpdate').innerText =
                            new Date().toLocaleTimeString();
                    }
                });
        }

        // initial load
        fetch("{{ route('terminal.status', $terminalCode) }}")
            .then(res => res.json())
            .then(res => {
                if (res.status) {
                    relayState[1] = res.data.is_on1;
                    relayState[2] = res.data.is_on2;
                    applySwitch(1);
                    applySwitch(2);
                    document.getElementById('lastUpdate').innerText = res.data.updated_at;
                }
            });
    </script>
@endsection
