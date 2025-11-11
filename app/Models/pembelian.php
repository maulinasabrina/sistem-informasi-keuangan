<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;


class pembelian extends Model
{
    use HasFactory;
    public $table = "pembelian";
    protected $fillable = [
        'jumlah_pembelian',
 
    ];

    public function bahan(){
        return $this->belongsTo(bahan::class,'id_bahan', 'id');
    }

}
