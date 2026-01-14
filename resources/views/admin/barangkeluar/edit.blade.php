@extends('layouts.master')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Barang Keluar</h6>
    </div>
    <div class="card-body">
        <form action="/admin/barangkeluar/update/{{ $data->bk_id }}" method="post">
            @csrf
            <div class="form-group">
                <label>Nama Barang</label>
                <select name="barang_id" class="form-control">
                    @foreach ($barang as $item)
                        <option value="{{ $item->id }}" {{ $data->barang_id == $item->id ? 'selected' : '' }}>
                            {{ $item->nama }} (Stok: {{ $item->stok }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Jumlah Keluar</label>
                <input type="number" name="bk_jumlah" value="{{ $data->bk_jumlah }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="bk_tanggal" value="{{ $data->bk_tanggal }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="bk_keterangan" class="form-control">{{ $data->bk_keterangan }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="/admin/barangkeluar" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection