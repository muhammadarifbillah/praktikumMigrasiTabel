<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukCampify extends Model
{
    //Tolong buatkan tabel produk yang berisi kolom id(primary key), nama, harga, kategori, jumlah stok
    protected $primaryKey = 'id';
    protected $fillable = ['nama', 'harga', 'kategori', 'jumlah_stok'];
    
}
