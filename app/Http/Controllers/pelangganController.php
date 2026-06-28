<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;

class pelangganController extends Controller
{
    public function index(){
        //ambil data dari model
        //select * from pelanggan
        $data = Pelanggan::all();

        //mengirim data ke view
        return view('pelanggan/index', compact('data'));
    }

    public function create(){
        //membuka halaman form
        return view('pelanggan/create');
    }

    public function store(Request $request){
        //Validasi Data
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'required'
        ]);
        //Insert kedalam Database
        Pelanggan::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp
        ]);
        //Kembali ke halaman Index
        return Redirect()->route('pelanggan');
    }

    public function destroy($id)
    {
    try {
        Pelanggan::where('id', $id)->delete();
        // Jika sukses:
        return redirect()->route('pelanggan')->with('success', 'Pelanggan berhasil dihapus!');
            } catch (\Illuminate\Database\QueryException $e) {
        // Jika gagal karena ada pemesanan:
        return redirect()->route('pelanggan')->with('error', 'Gagal: Pelanggan ini sudah memiliki data pemesanan!');
        }
    }

    public function show($id)
    {
    $pelanggan = Pelanggan::where('id', $id)->first();
    return view('pelanggan.show', compact('pelanggan'));
    }

    public function edit($id)
    {
    $pelanggan = Pelanggan::where('id', $id)->first();
    return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, $id)
    {
    Pelanggan::where('id', $id)->update([
        'nama' => $request->nama,
        'no_hp' => $request->no_hp
    ]);
    
    return redirect()->route('pelanggan')->with('success', 'Data berhasil diupdate!');
    }
}
