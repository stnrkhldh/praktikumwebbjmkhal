@extends('layouts.master')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Barang Masuk</h6>
            </div>
            <div class="card-body">
                <form method="post" action="/admin/barangmasuk/update/{{$data->bm_id}}">
                    @csrf
                    <div class="form-group">
                        Barang
                        <select name="barang_id" class="form-control" required>
                            @foreach($barang as $b)
                                <option value="{{$b->id}}" {{$data->barang_id == $b->id ? 'selected' : ''}}>
                                    {{$b->kode}} - {{$b->nama}}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        Jumlah Masuk
                        <input type="number" class="form-control" name="bm_jumlah" required value="{{$data->bm_jumlah}}">
                    </div>
                    <div class="form-group">
                        Tanggal Masuk
                        <input type="date" class="form-control" name="bm_tanggal" required value="{{$data->bm_tanggal}}">
                    </div>
                    <div class="form-group">
                        Keterangan
                        <textarea class="form-control" name="bm_keterangan" rows="3">{{$data->bm_keterangan}}</textarea>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-lg"> <i class="fa fa-save"></i> UPDATE</button>
                        <a href="/admin/barangmasuk" class="btn btn-secondary btn-lg">BATAL</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection