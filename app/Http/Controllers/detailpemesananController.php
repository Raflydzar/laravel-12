<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Detailpemesanan;

class detailpemesananController extends Controller
{
    public function index(){
        //ambil data dari model
        //select * from pelanggan
        $data = Detailpemesanan::all();

        //mengirim data ke view
        return view('detailpemesanan/index', compact('data'));
    }
}
