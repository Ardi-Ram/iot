<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IoT Monitoring')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"
        rel="stylesheet" />

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --base-color: #16a34a;
            --base-color-light: #22c55e;
            --base-color-dark: #15803d;
        }

        .bg-base {
            background-color: var(--base-color) !important;
        }

        .bg-base-dark {
            background-color: var(--base-color-dark) !important;
        }

        .bg-base-light {
            background-color: var(--base-color-light) !important;
        }

        .text-base {
            color: var(--base-color) !important;
        }
    </style>


</head>

<body class="min-h-screen flex flex-col font-sans ">

    <!-- NAVBAR -->
    <header class="bg-base text-white border-b border-white  sticky top-0 z-50 h-16">
        <div class="max-w-7xl mx-auto px-4 h-full flex justify-between items-center">

            <h1 class="text-xl font-bold flex items-center gap-2 text-white">
                <span class="material-symbols-outlined">sensors</span>
                IoT Monitoring
            </h1>

            <nav class="flex items-center gap-3">
                @if (session()->has('iot_token'))
                    <span class="text-white/90 font-medium px-4 py-2">
                        Logged In
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition font-medium shadow-sm">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="bg-white text-base px-4 py-2 rounded-lg hover:bg-base-light hover:text-white transition font-medium shadow-sm">
                        Login
                    </a>
                @endif
            </nav>
        </div>
    </header>

    <!-- MAIN -->
    <div class="flex flex-col lg:flex-row flex-1 max-w-full mx-auto w-full gap-6">

        <!-- SIDEBAR -->
        <aside
            class="bg-base text-white shadow-md  p-4 lg:w-1/5
                   sticky top-16 h-[calc(100vh-4rem)] overflow-y-auto self-start">



            <ul class="divide-y divide-white/20">

                <li>
                    <a href="{{ route('device.index') }}"
                        class="flex items-center gap-3 p-3 rounded-lg
                               hover:bg-base-dark transition">
                        <span class="material-symbols-outlined text-white">add_circle</span>
                        <span class="font-medium">Device</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('cahaya.index') }}"
                        class="flex items-center gap-3 p-3 rounded-lg
                               hover:bg-base-dark transition">
                        <span class="material-symbols-outlined text-white">lightbulb</span>
                        <span class="font-medium">Monitoring Lampu</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('suhu.index') }}"
                        class="flex items-center gap-3 p-3 rounded-lg
                               hover:bg-base-dark transition">
                        <span class="material-symbols-outlined text-white">device_thermostat</span>
                        <span class="font-medium">Monitoring Suhu</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('tinggi-air.index') }}"
                        class="flex items-center gap-3 p-3 rounded-lg
                               hover:bg-base-dark transition">
                        <span class="material-symbols-outlined text-white">water_drop</span>
                        <span class="font-medium">Monitoring Tinggi Air</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('terminal.index', 'terminal-T001') }}"
                        class="flex items-center gap-3 p-3 rounded-lg
                               hover:bg-base-dark transition">
                        <span class="material-symbols-outlined text-white">terminal</span>
                        <span class="font-medium">Terminal Kontrol</span>
                    </a>
                </li>

            </ul>
        </aside>

        <!-- CONTENT -->
        <main class="flex-1 bg-white shadow-md rounded-2xl p-8
                   min-h-[calc(100vh-4rem)]">
            @yield('content')
        </main>
    </div>



    @yield('scripts')
</body>

</html>
