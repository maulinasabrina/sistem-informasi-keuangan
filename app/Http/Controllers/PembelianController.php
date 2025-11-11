<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pembelian;
use App\Models\bahan;


class PembelianController extends Controller
{

    public function showPembelian(){
        $data = pembelian::all();
        $dataBahan = bahan::all();

        return view('pembelian', compact('data', 'dataBahan')) ;
  
    }

    public function addPembelian(Request $request){

          
        $addJual = new pembelian();
        $addJual->id_bahan = $request->id_bahan;
        $addJual->jumlah_pembelian = $request->jumlah_pembelian;
        $addJual->save();

        // Update the stock in the StokBahan table
        $stok = bahan::find($request->id_bahan);
        $stok->stok_terkini += $request->jumlah_pembelian;
        $stok->save();
     
  

        return redirect('/pembelian');

    }   

     //hapus 
     public function hapusPembelian($id){

        $dataDelete = pembelian::find($id);
        $dataDelete -> delete();
        return redirect('/pembelian');

    }

     // Edit
     public function editPembelian(Request $request){
        penjualan::where('id', $request->id)->update(
            [
                'id_bahan' => $request->id_bahan,
                'jumlah_pembelian' => $request->jumlah_pembelian,
            ]
            );


            return redirect('/pembelian');
    }


    public function olahData(Request $request){

        $data = pembelian::all();
        $dataBarang = barang::all();        
        $dataBarangJadi = barangJadi::all();
        


        $id_barang = $request->input('id_barang');
        $jumlah = $request->input('jumlah');

        $barangs = barang::find($id_barang);
        $namaBarang = $barangs->nama_barang;
        $ProduksiTotal = $barangs->jumlah;
        $id_bahan =$barangs->id_bahan;

        $bahans = bahanBaku::find($id_bahan);
        $namaBahan = $bahans->nama_bahan;
        $sisaBahan = $bahans->jumlah;

        // $stokJadi = barangJadi::where('id_barang', $id_barang)->get();
        // $sisaBarang = $stokJadi->id;


        $need = ($jumlah/1000)*$ProduksiTotal;
        $beli = $need - $sisaBahan;

        // dd( $jumlah, $ProduksiTotal,  $sisaBahan ,$need, $beli);

        $addPembelian = new pembelian();
        $addPembelian->id_barang = $id_barang;
        $addPembelian->nama_bahan = $namaBahan;
        $addPembelian->sisa_bahan = $sisaBahan;
        $addPembelian->jumlah = $jumlah;
        $addPembelian->bahan_perlu = $need;
        $addPembelian->bahan_beli = $beli;
        $addPembelian->save();


    
        // $this->olahDataResult = $dataView;

        // return $dataView;
        return view('detail', compact('data', 'dataBarang'));
    }




   
    //tampil 
    public function showPembeliann()
    {
        // Memanggil fungsi olahData
        // $this->olahData(request());

        // Mendapatkan data dari model Pembelian dan Barang
        $data = pembelian::all();
        $dataBarang = Barang::all();



      

        // Menggabungkan hasil dari olahData dengan data lain
        return view('pembelian', compact('data', 'dataBarang',));
    }

    public function back()
    {
        

       
        return redirect('/pembelian');
    }



  
   


   
}
