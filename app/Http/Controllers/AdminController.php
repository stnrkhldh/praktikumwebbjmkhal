<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;

class AdminController extends Controller
{
    public function admin()
    {
        return view('admin.beranda');
    }

    // ==========================================================
    // DATA MASTER BARANG
    // ==========================================================
    
    public function barang()
    {
        $data = Barang::paginate(10); // Disarankan 10 agar tidak terlalu pendek
        return view('admin.barang.index', compact('data'));
    }

    public function tambah_barang()
    {
        return view('admin.barang.tambah');
    }

    public function simpan_barang(Request $req)
    {
        Barang::create($req->all());
        notify()->success('Berhasil Disimpan');
        return redirect('/admin/barang');
    }

    public function edit_barang($id)
    {
        $data = Barang::find($id);
        return view('admin.barang.edit', compact('data'));
    }

    public function update_barang(Request $req, $id)
    {
        Barang::find($id)->update($req->all());
        notify()->info('Berhasil Diupdate');
        return redirect('/admin/barang');
    }

    public function delete_barang($id)
    {
        Barang::find($id)->delete();
        notify()->success('Berhasil Di Hapus'); // Pastikan pakai notify() agar seragam
        return back();
    }

    // ==========================================================
    // TRANSAKSI BARANG MASUK
    // ==========================================================

    public function barang_masuk()
    {
        $data = BarangMasuk::with('barang')->paginate(10);
        return view('admin.barangmasuk.index', compact('data'));
    }

    public function tambah_barang_masuk()
    {
        $barang = Barang::all();
        return view('admin.barangmasuk.tambah', compact('barang'));
    }

    public function simpan_barang_masuk(Request $req)
    {
        // 1. Simpan transaksi
        BarangMasuk::create($req->all());

        // 2. Tambah stok barang
        $barang = Barang::find($req->barang_id);
        $barang->stok = $barang->stok + $req->bm_jumlah;
        $barang->save();

        notify()->success('Stok Berhasil Ditambahkan');
        return redirect('/admin/barangmasuk');
    }

    public function edit_barang_masuk($id)
    {
        $data = BarangMasuk::find($id);
        $barang = Barang::all();
        return view('admin.barangmasuk.edit', compact('data', 'barang'));
    }

    public function update_barang_masuk(Request $req, $id)
    {
        $bm = BarangMasuk::find($id);

        // 1. KOREKSI STOK LAMA: Kurangi stok seolah transaksi batal
        $barang_lama = Barang::find($bm->barang_id);
        if ($barang_lama) {
            $barang_lama->stok = $barang_lama->stok - $bm->bm_jumlah;
            $barang_lama->save();
        }

        // 2. Update data transaksi
        $bm->update($req->all());

        // 3. KOREKSI STOK BARU: Tambah stok ke barang yang dipilih (bisa barang baru/sama)
        $barang_baru = Barang::find($req->barang_id);
        if ($barang_baru) {
            $barang_baru->stok = $barang_baru->stok + $req->bm_jumlah;
            $barang_baru->save();
        }

        notify()->info('Data Berhasil Diupdate');
        return redirect('/admin/barangmasuk');
    }

    public function delete_barang_masuk($id)
    {
        $bm = BarangMasuk::find($id);

        if (!$bm) {
            notify()->error('Data tidak ditemukan!');
            return back();
        }

        // Kembalikan stok (kurangi) sebelum hapus data
        $barang = Barang::find($bm->barang_id);
        if ($barang) {
            $barang->stok = $barang->stok - $bm->bm_jumlah;
            $barang->save();
        }

        $bm->delete();
        notify()->success('Data Berhasil Dihapus');
        return back();
    }

    // ==========================================================
    // TRANSAKSI BARANG KELUAR
    // ==========================================================

    public function barang_keluar()
    {
        $data = BarangKeluar::with('barang')->paginate(10);
        return view('admin.barangkeluar.index', compact('data'));
    }

    public function tambah_barang_keluar()
    {
        $barang = Barang::all();
        return view('admin.barangkeluar.tambah', compact('barang'));
    }

    public function simpan_barang_keluar(Request $req)
    {
        // Cek stok dulu
        $barang = Barang::find($req->barang_id);

        if ($barang->stok < $req->bk_jumlah) {
            notify()->error('Stok Barang Tidak Mencukupi!');
            return back();
        }

        // 1. Simpan transaksi
        BarangKeluar::create($req->all());

        // 2. Kurangi stok
        $barang->stok = $barang->stok - $req->bk_jumlah;
        $barang->save();

        notify()->success('Barang Keluar Berhasil Disimpan');
        return redirect('/admin/barangkeluar');
    }

    public function edit_barang_keluar($id)
    {
        $data = BarangKeluar::find($id);
        $barang = Barang::all();
        return view('admin.barangkeluar.edit', compact('data', 'barang'));
    }

    public function update_barang_keluar(Request $req, $id)
    {
        $bk = BarangKeluar::find($id);

        // 1. KOREKSI STOK LAMA: Kembalikan stok (refund) ke barang lama
        $barang_lama = Barang::find($bk->barang_id);
        if ($barang_lama) {
            $barang_lama->stok = $barang_lama->stok + $bk->bk_jumlah;
            $barang_lama->save();
        }

        // 2. CEK STOK BARU: Cek ketersediaan stok pada barang yang dipilih (bisa barang baru/sama)
        $barang_baru = Barang::find($req->barang_id);
        
        if ($barang_baru->stok < $req->bk_jumlah) {
            // Jika stok gagal, kembalikan stok lama agar tidak rusak datanya
            $barang_lama->stok = $barang_lama->stok - $bk->bk_jumlah; 
            $barang_lama->save();
            
            notify()->error('Stok Barang Tidak Mencukupi untuk update ini!');
            return back();
        }

        // 3. Update data transaksi
        $bk->update($req->all());

        // 4. POTONG STOK BARU
        $barang_baru->stok = $barang_baru->stok - $req->bk_jumlah;
        $barang_baru->save();

        notify()->info('Data Berhasil Diupdate');
        return redirect('/admin/barangkeluar');
    }

    public function delete_barang_keluar($id)
    {
        $bk = BarangKeluar::find($id);
        
        if (!$bk) {
            notify()->error('Data tidak ditemukan!');
            return back();
        }

        // Kembalikan stok (tambah) karena transaksi dibatalkan
        $barang = Barang::find($bk->barang_id);
        if ($barang) {
            $barang->stok = $barang->stok + $bk->bk_jumlah;
            $barang->save();
        }

        $bk->delete();
        notify()->success('Data Dihapus & Stok Dikembalikan');
        return back();
    }
}