@extends('layouts.master')

@section('content')
<div class="row">
    <div class="col-md-6">
        <h1 class="h3 mb-4 text-gray-800">Data Barang Keluar</h1>
    </div>
    <div class="col-md-6 text-right">
        <a href="/admin/barangkeluar/tambah" class="btn btn-primary btn-circle btn-lg">
            <i class="fa fa-plus"></i>
        </a>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tabel Barang Keluar</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Jumlah Keluar</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->barang->nama ?? 'Barang Terhapus' }}</td>
                        <td>{{ $item->bk_jumlah }}</td>
                        <td>{{ $item->bk_tanggal }}</td>
                        <td>{{ $item->bk_keterangan }}</td>
                        <td>
                            <a href="/admin/barangkeluar/edit/{{ $item->bk_id }}" class="btn btn-success btn-circle btn-sm">
                                <i class="fa fa-edit"></i>
                            </a>
                            <a href="/admin/barangkeluar/delete/{{ $item->bk_id }}" 
                               class="btn btn-danger btn-circle btn-sm"
                               onclick="return confirm('Yakin ingin menghapus? Stok akan dikembalikan.');">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $data->links() }}
        </div>
    </div>
</div>
@endsection