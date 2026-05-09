@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('category-items')}}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
            </div>
            <div class="card">
                <div class="card-header">{{ $method == 'new' ? 'Buat Kategori Baru' : 'Edit Kategori' }}</div>

                <div class="card-body">
                    <form action="{{ url('category-items/form/'.$method.'/'.($item->id ?? '')) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Kode Kategori</label>
                            <input type="text" class="form-control" name="kode" required value="{{$item->kode ?? ''}}">
                        </div>

                        <div class="form-group mt-2">
                            <label>Nama Kategori</label>
                            <input type="text" class="form-control" name="nama" required value="{{$item->nama ?? ''}}">
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection