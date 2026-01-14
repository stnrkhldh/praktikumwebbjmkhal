<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    protected $table = 'barang_keluar';
    protected $primaryKey = 'bk_id'; // Sesuai gambar DB Anda
    protected $guarded = ['bk_id'];
    public $timestamps = false;

    // Relasi ke tabel barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'id');
    }
}