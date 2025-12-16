<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IoT Monitoring')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

    <style>
        :root {
            --base-color: #16a34a;
            --base-color-light: #22c55e;
            --base-color-dark: #15803d;
            --base-color-bg: #f0fdf4;
        }

        .text-base {
            color: var(--base-color) !important;
        }

        .bg-base {
            background-color: var(--base-color) !important;
        }

        .bg-base-light {
            background-color: var(--base-color-light) !important;
        }

        .hover\:bg-base-dark:hover {
            background-color: var(--base-color-dark) !important;
        }

        .border-base {
            border-color: var(--base-color) !important;
        }

        .hover\:text-base:hover {
            color: var(--base-color) !important;
        }
    </style>

    @yield('head')
</head>

<body class="text-gray-800 min-h-screen flex flex-col font-sans bg-gray-50">

    <!-- NAVBAR -->
    <header class="bg-white shadow-md border-b border-base-light sticky top-0 z-50 h-16">
        <div class="max-w-7xl mx-auto px-4 h-full flex justify-between items-center">
            <h1 class="text-xl font-bold flex items-center gap-2 text-base">
                <span class="material-symbols-outlined">sensors</span>
                IoT Monitoring
            </h1>

            <nav class="flex items-center gap-3">
                @if (Auth::check())
                    <span class="text-gray-700 font-medium px-4 py-2">
                        {{ Auth::user()->name }}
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
                        class="bg-base text-white px-4 py-2 rounded-lg hover:bg-base-dark transition font-medium shadow-sm">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                        class="bg-white text-base px-4 py-2 rounded-lg border border-base hover:bg-base-light hover:text-white transition font-medium shadow-sm">
                        Register
                    </a>
                @endif
            </nav>
        </div>
    </header>

    <!-- MAIN WRAPPER -->
    <div
        class="flex flex-col lg:flex-row flex-1 max-w-7xl mx-auto w-full px-4 py-6 gap-6
                min-h-[calc(80vh-4rem)]">

        <!-- SIDEBAR -->
        <aside
            class="bg-white shadow-md rounded-2xl p-4 lg:w-1/4 border border-base/20
                   sticky top-16 h-[calc(100vh-4rem)] overflow-y-auto self-start">

            <h2 class="text-xl font-semibold mb-4 text-base border-b pb-2">
                Menu
            </h2>

            <ul class="divide-y divide-gray-200">
                <li>
                    <a href="melihat_data_sensor.html"
                        class="flex items-center gap-3 p-3 hover:bg-base/10 rounded-lg transition">
                        <span class="material-symbols-outlined text-base">analytics</span>
                        <span class="font-medium">Melihat Data Sensor</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('perangkat.create') }}"
                        class="flex items-center gap-3 p-3 hover:bg-base/10 rounded-lg transition">
                        <span class="material-symbols-outlined text-base-light">add_circle</span>
                        <span class="font-medium">Perangkat</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('tinggi-air.index') }}"
                        class="flex items-center gap-3 p-3 hover:bg-base/10 rounded-lg transition">
                        <span class="material-symbols-outlined text-base-light">water_drop</span>
                        <span class="font-medium">Monitoring Tinggi Air</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('cahaya.index') }}"
                        class="flex items-center gap-3 p-3 hover:bg-base/10 rounded-lg transition">
                        <span class="material-symbols-outlined text-yellow-500">lightbulb</span>
                        <span class="font-medium">Monitoring Lampu</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('suhu.index') }}"
                        class="flex items-center gap-3 p-3 hover:bg-base/10 rounded-lg transition">
                        <span class="material-symbols-outlined text-base-dark">device_thermostat</span>
                        <span class="font-medium">Monitoring Suhu</span>
                    </a>
                </li>

                <li>
                    <a href="reset_password.html"
                        class="flex items-center gap-3 p-3 hover:bg-base/10 rounded-lg transition">
                        <span class="material-symbols-outlined text-gray-600">lock_reset</span>
                        <span class="font-medium">Reset Password</span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- CONTENT -->
        <main
            class="flex-1 bg-white shadow-md rounded-2xl p-8 border border-base/20
                   min-h-[calc(100vh-4rem)]">
            @yield('content')
        </main>
    </div>

    <!-- FOOTER -->
    <footer class="bg-white border-t mt-auto">
        <div class="max-w-7xl mx-auto px-4 py-4 text-center text-sm text-gray-500">
            © {{ date('Y') }} - <span class="text-base font-semibold">IoT Monitoring</span>
        </div>
    </footer>

    @yield('scripts')
</body>

</html>
