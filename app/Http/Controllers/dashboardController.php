<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Barang;
use App\Models\Pemesanan;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung jumlah total data dari masing-masing tabel
        $total_pelanggan = Pelanggan::count();
        $total_barang = Barang::count();
        $total_pemesanan = Pemesanan::count();

        // Mengirim data hitungan ke view dashboard
        return view('dashboard.index', compact('total_pelanggan', 'total_barang', 'total_pemesanan'));
    }
}