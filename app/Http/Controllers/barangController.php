<?php

namespace App\Http\Controllers;

use Illuminate\Http\request;
use App\Models\Barang;

class barangController extends Controller
{
   public function index(){
        //ambil data dari model
        //select * from pelanggan
        $data = Barang::all();

        //mengirim data ke view
        return view('barang/index', compact('data'));
    }
}
