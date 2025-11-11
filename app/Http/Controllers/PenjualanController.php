<?php

namespace App\Http\Controllers;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use App\Models\penjualan;
use App\Models\bahan;


class PenjualanController extends Controller
{

    // index
    public function index(){
        $data = penjualan::all();
        $dataBahan = bahan::all();
        $total_penjualan = penjualan::sum('harga_total');

         // Stok Kosong
         $stok_warning = bahan::where('stok_terkini', '<', 100)->count();

         // Jatuh Tempo Terdekat
         $tanggalSekarang = Carbon::now();
         $dataTerdekat = penjualan::where('jatuh_tempo', '>=', $tanggalSekarang)
             ->orderBy('jatuh_tempo', 'asc')
             ->first();

             if ($dataTerdekat) {
                // Data ditemukan
                $name = $dataTerdekat->nama;
                $tanggal = $dataTerdekat->jatuh_tempo;
                $harga = $dataTerdekat->harga_total;
            
                // Lanjutkan dengan pengolahan data
            } else {
                // Data tidak ditemukan
                $name = 'Belum ada Data';
                $tanggal = 'Belum ada Data';
                $harga = 'Belum ada Data';
            
                // Lakukan sesuatu jika tidak ada data
            }
    

          // Penjualan bulan ini
          $bulanSekarang = Carbon::now()->month;
          $tahunSekarang = Carbon::now()->year;
          $dataPenjualanBulanIni = penjualan::whereMonth('jatuh_tempo', $bulanSekarang)
          ->whereYear('jatuh_tempo', $tahunSekarang)
          ->get();
          $totalPenjualan = $dataPenjualanBulanIni->sum('harga_total');

        return view('index', compact('data', 'dataBahan', 'total_penjualan', 'stok_warning', 'name', 'tanggal', 'harga', 'totalPenjualan'));
  
    }

    public function showPenjualan(){
        $data = penjualan::all();
        $dataBahan = bahan::all();
        $total_penjualan = penjualan::sum('harga_total');

        

         // Jatuh Tempo Terdekat
         $tanggalSekarang = Carbon::now();
         $dataTerdekat = penjualan::where('jatuh_tempo', '>=', $tanggalSekarang)
             ->orderBy('jatuh_tempo', 'asc')
             ->first();

             if ($dataTerdekat) {
                // Data ditemukan
                $name = $dataTerdekat->nama;
                $tanggal = $dataTerdekat->jatuh_tempo;
                $harga = $dataTerdekat->harga_total;
            
                // Lanjutkan dengan pengolahan data
            } else {
                // Data tidak ditemukan
                $name = 'Belum ada Data';
                $tanggal = 'Belum ada Data';
                $harga = 'Belum ada Data';
            
                // Lakukan sesuatu jika tidak ada data
            }
    

          // Penjualan bulan ini
          $bulanSekarang = Carbon::now()->month;
          $tahunSekarang = Carbon::now()->year;
          $dataPenjualanBulanIni = penjualan::whereMonth('jatuh_tempo', $bulanSekarang)
          ->whereYear('jatuh_tempo', $tahunSekarang)
          ->get();
          $totalPenjualan = $dataPenjualanBulanIni->sum('harga_total');

        return view('penjualan', compact('data', 'dataBahan', 'total_penjualan', 'name', 'tanggal', 'harga', 'totalPenjualan'));
  
    }
      
    public function addPenjualan(Request $request){


          
        $addJual = new penjualan();
        $addJual->nomor_nota = $request->nomor_nota;
        $addJual->nama = $request->nama;
        $addJual->jatuh_tempo = $request->jatuh_tempo;
        $addJual->nama_barang = $request->nama_barang;
        $addJual->qty = $request->qty;
        $addJual->id_bahan = $request->id_bahan;
        $addJual->bahan_terpakai = $request->bahan_terpakai;
        $addJual->harga = $request->harga;
        $addJual->status = $request->status;
        $addJual->harga_total = $request->qty * $request->harga;;
        $addJual->save();

        // Menghitung total penjualan
        $total_penjualan = penjualan::sum('harga_total');

         // Update the stock in the StokBahan table
         $stokBahan = bahan::find($request->id_bahan);
         $stokBahan->stok_terkini -= $request->bahan_terpakai;
         $stokBahan->save();
        


        return redirect('/penjualan')->with('total_penjualan', $total_penjualan);

    }   

     // Edit
     public function editPenjualan(Request $request){
        penjualan::where('nama', $request->nama)->update(
            [
                'nomor_nota'=> $request->nomor_nota,
                'nama' => $request->nama,
                'jatuh_tempo' => $request->jatuh_tempo,
                'nama_barang' => $request->nama_barang,
                'id_bahan' => $request->id_bahan,
                'bahan_terpakai' => $request->bahan_terpakai,
                'harga' => $request->harga,
                'qty' => $request->qty,
                'status' => $request->status,
                'harga_total' => $request->qty * 100,
            ]
            );

            $total_penjualan = penjualan::sum('harga_total');

            return redirect('/penjualan')->with('total_penjualan', $total_penjualan);
    }

     //hapus 
     public function hapusPenjualan($id){

        $dataDelete = penjualan::find($id);
        $dataDelete -> delete();
        return redirect('/penjualan');

    }


}
