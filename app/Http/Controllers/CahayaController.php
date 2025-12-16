<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CahayaController extends Controller
{
    // Simpan status lampu di static variable biar tetap konsisten saat diubah manual
    private static $statusLampu = 'off';

    // Menampilkan halaman monitoring cahaya
    public function index()
    {
        return view('Cahaya');
    }

    // API: Ambil data intensitas cahaya & status lampu
    public function data()
    {
        // Simulasi data intensitas cahaya (lux)
        $intensitas = rand(100, 400);

        // Tentukan logika otomatisasi sederhana:
        // Jika gelap dan lampu mati, bisa dihidupkan otomatis (bisa disesuaikan)
        if ($intensitas < 200 && self::$statusLampu === 'off') {
            self::$statusLampu = 'on';
        } elseif ($intensitas > 300 && self::$statusLampu === 'on') {
            self::$statusLampu = 'off';
        }

        $riwayat = collect(range(1, 7))->map(fn() => rand(100, 400));

        return response()->json([
            'intensitas' => $intensitas,
            'status_lampu' => self::$statusLampu,
            'riwayat' => $riwayat,
            'waktu_update' => now()->format('Y-m-d H:i:s')
        ]);
    }

    // API: Update status lampu (manual)
    public function updateLampu(Request $request)
    {
        // Toggle status
        self::$statusLampu = self::$statusLampu === 'on' ? 'off' : 'on';

        return response()->json([
            'status' => self::$statusLampu,
            'message' => 'Status lampu berhasil diperbarui.'
        ]);
    }
}
