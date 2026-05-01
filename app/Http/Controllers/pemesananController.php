<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;

class pemesananController extends Controller
{
    public function index(){
        //ambil data dari model
        //select * from pemesanan
        $data = Pemesanan::all();

        //mengirim data ke view
        return view('pemesanan/index', compact('data'));
    }
}
