<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class barangController extends Controller
{
    public function index(){
        $data = Barang::all();
        return view('barang/index', compact('data'));
    }

    public function create(){
        return view('barang/create');
    }

    public function store(Request $request){
       $request->validate([
            'nama_barang' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048' // Validasi khusus gambar (maks 2MB)
        ]);

        $nama_foto = null;
        // Proses upload foto
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama_foto = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('images'), $nama_foto); // Simpan ke public/images
        }

        Barang::create([
            'nama_barang' => $request->nama_barang,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'foto'        => $nama_foto, // Masukkan nama file ke database
        ]);

        return redirect()->route('barang')->with('success', 'Data barang berhasil ditambah!');
    }

    public function destroy($id)
    {
        try {
            Barang::where('id', $id)->delete();
            return redirect()->route('barang')->with('success', 'Barang berhasil dihapus!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('barang')->with('error', 'Gagal: Barang ini terikat dengan pemesanan!');
        }
    }

    public function show($id)
    {
        $barang = Barang::where('id', $id)->first();
        return view('barang.show', compact('barang'));
    }

    public function edit($id)
    {
        $barang = Barang::where('id', $id)->first();
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        // Update database sesuai kolom tabel barangs
        $barang = Barang::where('id', $id)->first();
        $nama_foto = $barang->foto; // Default: gunakan foto lama

        // Jika user upload foto baru
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama_foto = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('images'), $nama_foto);

            // Hapus foto lama dari folder public/images (opsional agar tidak menumpuk)
            if ($barang->foto && file_exists(public_path('images/' . $barang->foto))) {
                unlink(public_path('images/' . $barang->foto));
            }
        }

        Barang::where('id', $id)->update([
            'nama_barang' => $request->nama_barang,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'foto'        => $nama_foto,
        ]);
        
        return redirect()->route('barang')->with('success', 'Data berhasil diupdate!');
    }
}