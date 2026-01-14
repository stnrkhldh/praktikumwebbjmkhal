<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $table = 'barang_masuk'; // Nama tabel di database
    protected $primaryKey = 'bm_id'; // Nama Primary Key sesuai gambar
    protected $guarded = ['bm_id'];
    public $timestamps = false; // Karena tidak ada kolom created_at/updated_at di gambar

    // Relasi: Barang Masuk dimiliki oleh satu Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'id');
    }
}