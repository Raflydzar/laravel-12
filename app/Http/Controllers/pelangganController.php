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
}
