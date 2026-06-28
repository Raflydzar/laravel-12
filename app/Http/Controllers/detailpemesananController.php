<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Detailpemesanan;

class detailpemesananController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'id_pemesanan' => 'required',
            'id_barang'    => 'required',
            'jumlah'       => 'required|numeric|min:1',
        ]);

        Detailpemesanan::create([
            'id_pemesanan' => $request->id_pemesanan,
            'id_barang'    => $request->id_barang,
            'jumlah'       => $request->jumlah,
        ]);

        // Setelah ditambah, otomatis kembali ke halaman pemesanan tersebut
        return redirect()->route('pemesanan.show', $request->id_pemesanan)->with('success', 'Barang berhasil ditambahkan ke pesanan!');
    }

    public function destroy($id)
    {
        $detail = Detailpemesanan::where('id', $id)->first();
        $id_pemesanan = $detail->id_pemesanan; // Simpan ID untuk redirect kembali
        
        $detail->delete();

        return redirect()->route('pemesanan.show', $id_pemesanan)->with('success', 'Barang dihapus dari pesanan!');
    }
}