<?php

namespace App\Http\Controllers;
use App\Models\bahan;
use Illuminate\Http\Request;

class BahanController extends Controller
{
      //tampil 
      public function showBahanBaku(){

        $data = bahan::all();
      
        return view('stokbaku', compact('data'));

    }

    // tambah
    public function addBahanBaku(Request $request){


        $addBahan = new bahan();
        $addBahan->nama_bahan = $request->nama_bahan;
        $addBahan->stok_terkini = $request->stok_terkini;
        $addBahan->save();


        return redirect('/bahan-baku');

    }   

    public function editBahanBaku(Request $request){
        bahan::where('id', $request->id)->update(
            [
                'nama_bahan'=> $request->nama_bahan,
                'stok_terkini'=> $request->stok_terkini,       
            ]
            );


        return redirect('/bahan-baku');
    }

}
