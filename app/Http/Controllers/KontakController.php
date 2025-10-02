<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index (){
        $data = Kontak::all();
        return view("kontak", compact('data'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:70',
            'email' => 'required|string|max:100',
            'pesan' => 'required|string|max:100'
        ]);

        $pesan = Kontak::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'pesan' => $request->pesan 
        ]);

        return response()->json([
            'message' => 'Pesan berhasil dikirim',
            'data' => $pesan
        ]);
    }
}
