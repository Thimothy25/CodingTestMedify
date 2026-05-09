@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2 d-flex justify-content-between">
                <a href="{{url('category-items')}}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
                
                <a href="{{ url('category-items/pdf/' . $kategori->kode) }}" class="btn btn-danger">Download PDF</a>
            </div>
            
            <div class="card">
                <div class="card-header">Detail Kategori</div>

                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="30%">Kode Kategori</th>
                            <td width="5%">:</td>
                            <td>{{$kategori->kode}}</td>
                        </tr>
                        <tr>
                            <th>Nama Kategori</th>
                            <td>:</td>
                            <td>{{$kategori->nama}}</td>
                        </tr>
                    </table>
                    
                    <hr>
                    <h5>List Item (Master Items) dengan Kategori Ini:</h5>
                    <table class="table table-striped mt-3">
                        <thead>
                            <tr>
                                <th>Kode Item</th>
                                <th>Nama Item</th>
                                <th>Harga Beli</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kategori->items as $item)
                            <tr>
                                <td>{{ $item->kode }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->harga_beli }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center">Belum ada item untuk kategori ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection