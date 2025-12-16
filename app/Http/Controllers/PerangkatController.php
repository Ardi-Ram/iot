<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerangkatController extends Controller
{
    public function create()
    {
        return view('perangkat.create');
    }

    //     public function store(Request $req)
    //     {
    //         Perangkat::create([
    //             'nama' => $req->nama,
    //             'status' => 'off'
    //         ]);
    //         return redirect()->back()->with('success', 'Perangkat berhasil ditambahkan');
    //     }

    //     public function list()
    //     {
    //         return Perangkat::all();
    //     }

    //     public function toggle(Request $req)
    //     {
    //         $p = Perangkat::find($req->id);
    //         $p->status = $p->status === 'on' ? 'off' : 'on';
    //         $p->save();

    //         return ['status' => $p->status];
    //     }
}
