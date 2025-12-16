@extends('layouts.app')

@section('title', 'Kendali Perangkat')

@section('content')
    <!-- Header -->
    <div class="flex items-center gap-3 mb-6">
        <div class="p-2 rounded-xl bg-[var(--base-color-light)]">
            <span class="material-symbols-outlined text-4xl" style="color: var(--base-color);">
                devices
            </span>
        </div>
        <div>
            <h1 class="text-3xl font-bold text-base-color leading-tight">
                Kendali Perangkat IoT
            </h1>
            <p class="text-gray-600 text-sm">
                Perangkat yang terhubung ke sistem.
            </p>
        </div>
    </div>

    <div class="w-24 h-1 mb-8 rounded-full" style="background-color: var(--base-color);"></div>

    <!-- LIST PERANGKAT -->
    <div class="bg-white p-6 rounded-2xl shadow-md border" style="border-color: var(--base-color-light);">

        <h2 class="text-xl font-semibold mb-4 text-base-color flex items-center gap-2">
            <span class="material-symbols-outlined" style="color: var(--base-color);">toggle_on</span>
            Kendali Perangkat
        </h2>

        <div id="daftarPerangkat" class="space-y-4"></div>

    </div>
@endsection


@section('scripts')
    <script>
        // ============================
        // PERANGKAT DEFAULT (TANPA DB)
        // ============================
        let perangkat = [{
                id: 1,
                nama: "Lampu Ruangan",
                status: "off"
            },
            {
                id: 2,
                nama: "Kipas Angin",
                status: "off"
            },
            {
                id: 3,
                nama: "AC",
                status: "off"
            }
        ];

        // Toggle perangkat
        function togglePerangkat(id) {
            perangkat = perangkat.map(p => {
                if (p.id === id) {
                    p.status = p.status === "on" ? "off" : "on";
                }
                return p;
            });
            renderPerangkat();
        }

        // Render perangkat
        function renderPerangkat() {
            const container = document.getElementById("daftarPerangkat");
            container.innerHTML = "";

            perangkat.forEach(p => {
                const div = document.createElement("div");
                div.className = "p-4 border rounded-xl flex justify-between items-center shadow-sm bg-white";
                div.style.borderColor = "var(--base-color-light)";

                div.innerHTML = `
                <div>
                    <p class="font-semibold text-gray-700 text-lg">${p.nama}</p>
                    <span class="text-sm ${p.status === 'on' ? 'text-green-600' : 'text-red-600'}">
                        Status: ${p.status.toUpperCase()}
                    </span>
                </div>

                <button 
                    onclick="togglePerangkat(${p.id})"
                    class="px-4 py-2 rounded-lg text-white font-medium"
                    style="background-color: ${p.status === 'on' ? 'var(--base-color-dark)' : 'var(--base-color)'};">
                    ${p.status === 'on' ? 'Matikan' : 'Hidupkan'}
                </button>
            `;

                container.appendChild(div);
            });
        }

        renderPerangkat();
    </script>
@endsection
