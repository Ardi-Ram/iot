@extends('layouts.app')

@section('title', 'My Devices')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8 space-y-10">

        <!-- HERO -->
        <div class="bg-white border rounded-2xl p-8 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        Monitoring Perangkat IoT
                    </h1>
                    <p class="mt-2 text-gray-500 max-w-xl">
                        Kelola dan pantau seluruh perangkat IoT Anda secara real-time
                        dengan kontrol yang sederhana dan aman.
                    </p>
                </div>

                <div class="flex gap-4">
                    <div class="flex items-center gap-3 bg-green-50 px-5 py-4 rounded-xl">
                        <span class="material-icons-outlined text-green-600 text-3xl">devices</span>
                        <div>
                            <div class="text-sm text-gray-500">Total Device</div>
                            <div class="text-xl font-bold text-gray-800">
                                {{ count($devices) }}
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 bg-green-50 px-5 py-4 rounded-xl">
                        <span class="material-icons-outlined text-green-600 text-3xl">check_circle</span>
                        <div>
                            <div class="text-sm text-gray-500">Device Aktif</div>
                            <div class="text-xl font-bold text-gray-800">
                                {{ collect($devices)->where('is_claimed', true)->count() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TITLE -->
        <div class="flex items-center gap-2">
            <span class="material-icons-outlined text-green-600">hub</span>
            <h2 class="text-xl font-semibold text-gray-800">Daftar Device</h2>
        </div>

        <!-- EMPTY -->
        @if (count($devices) == 0)
            <div class="bg-gray-50 border rounded-xl p-6 text-center text-gray-500">
                Belum ada device yang terdaftar
            </div>
        @endif

        <!-- DEVICE GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($devices as $device)
                <div
                    class="bg-white rounded-2xl p-6 border shadow-sm
                       hover:shadow-md hover:-translate-y-1 transition-all duration-300">

                    <!-- HEADER -->
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="font-semibold text-lg text-gray-800">
                                {{ $device['name'] }}
                            </h3>
                            <p class="text-xs text-gray-400">
                                {{ $device['device_code'] }}
                            </p>
                        </div>

                        <span
                            class="px-3 py-1 text-xs rounded-full font-semibold
                        {{ $device['device_type'] === 'lampu' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ strtoupper($device['device_type']) }}
                        </span>
                    </div>

                    <!-- INFO -->
                    <div class="space-y-2 text-sm text-gray-600">
                        <div class="flex items-center gap-2">
                            <span class="material-icons-outlined text-base text-gray-400">power</span>
                            Status:
                            @if ($device['is_claimed'])
                                <span class="text-green-600 font-semibold">Aktif</span>
                            @else
                                <span class="text-gray-400 font-medium">Belum diklaim</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-2 text-xs text-gray-400">
                            <span class="material-icons-outlined text-sm">schedule</span>
                            Terakhir online: {{ $device['last_seen_at'] }}
                        </div>
                    </div>


                </div>
            @endforeach
        </div>
    </div>


@endsection
