<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class penjualan extends Model
{
    use HasFactory;
    protected $table = 'penjualan';
    protected $fillable = [
        'nomor_nota',
        'nama',
        'jatuh_tempo',
        'nama_barang',
        'harga',
        'qty',
        'id_bahan',
        'bahan_terpakai',
        'harga_total',
        'status',
    ]; 

    public function penjualan(){
        return $this->belongsTo(bahan::class,'id_bahan', 'id');
    }

}
