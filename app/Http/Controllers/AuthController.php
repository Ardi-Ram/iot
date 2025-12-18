<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('login.login');
    }

    public function login(Request $request)
    {
        $response = Http::acceptJson()
            ->asJson()
            ->post(
                config('services.iot.url') . '/api/login',
                [
                    'email' => $request->email,
                    'password' => $request->password,
                ]
            );

        // DEBUG (sementara)
        if ($response->failed()) {
            dd(
                'REQUEST GAGAL',
                'Status: ' . $response->status(),
                $response->body()
            );
        }

        $data = $response->json();

        if (!$data) {
            dd('API tidak mengembalikan JSON', $response->body());
        }

        // contoh struktur umum API
        if (isset($data['token'])) {
            $token = $data['token'];
        } elseif (isset($data['data']['token'])) {
            $token = $data['data']['token'];
        } elseif (isset($data['access_token'])) {
            $token = $data['access_token'];
        } else {
            dd('Token tidak ditemukan', $data);
        }

        session(['iot_token' => $token]);

        return redirect('/devices');
    }
}
