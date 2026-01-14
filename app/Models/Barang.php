<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';
    protected $guarded = ['id'];
    public $timestamps = false;

    public function barang_masuk()
    {
        return $this->hasMany(BarangMasuk::class, 'barang_id', 'id');
    }
}
