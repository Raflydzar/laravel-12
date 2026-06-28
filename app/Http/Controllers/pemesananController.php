<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\Pelanggan; // Wajib di-import untuk mengisi dropdown form

class pemesananController extends Controller
{
    public function index(){
        // Ambil data pemesanan SEKALIGUS data pelanggan yang berelasi
        $data = Pemesanan::with('pelanggan')->get();
        return view('pemesanan.index', compact('data'));
    }

    public function create(){
        // Ambil semua data pelanggan untuk ditampilkan sebagai pilihan (dropdown)
        $pelanggan = Pelanggan::all();
        return view('pemesanan.create', compact('pelanggan'));
    }

    public function store(Request $request){
        $request->validate([
            'id_pelanggan' => 'required',
            'tanggal'      => 'required|date',
        ]);

        Pemesanan::create([
            'id_pelanggan' => $request->id_pelanggan,
            'tanggal'      => $request->tanggal,
        ]);

        return redirect()->route('pemesanan')->with('success', 'Data pemesanan berhasil ditambah!');
    }

    public function destroy($id)
    {
        try {
            Pemesanan::where('id', $id)->delete();
            return redirect()->route('pemesanan')->with('success', 'Pemesanan berhasil dihapus!');
        } catch (\Illuminate\Database\QueryException $e) {
            // Jika error karena masih ada detail pemesanan yang terikat
            return redirect()->route('pemesanan')->with('error', 'Gagal: Hapus dulu detail barang di dalam pesanan ini!');
        }
    }

    public function show($id)
    {
        // Ambil pemesanan beserta detailnya
        $pemesanan = Pemesanan::with(['pelanggan', 'detailpemesanans'])->where('id', $id)->first();
        
        // Ambil semua barang untuk ditampilkan di dropdown form
        $barang = \App\Models\Barang::all(); 
        
        return view('pemesanan.show', compact('pemesanan', 'barang'));
    }

    public function edit($id)
    {
        $pemesanan = Pemesanan::where('id', $id)->first();
        $pelanggan = Pelanggan::all(); // Ambil lagi data pelanggan untuk dropdown
        return view('pemesanan.edit', compact('pemesanan', 'pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'tanggal'      => 'required|date',
        ]);

        Pemesanan::where('id', $id)->update([
            'id_pelanggan' => $request->id_pelanggan,
            'tanggal'      => $request->tanggal,
        ]);
        
        return redirect()->route('pemesanan')->with('success', 'Data pemesanan berhasil diupdate!');
    }
}