@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('category-items/form/new')}}" class="btn btn-secondary">+ Kategori Baru</a>
            </div>
            <div class="card">
                <div class="card-header">Daftar Kategori Items</div>

                <div class="card-body">
                    <form method="GET" action="{{ url('category-items') }}" class="mb-4">
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Kode</label>
                                    <input type="text" name="kode" class="form-control" value="{{ request('kode') }}">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="nama" class="form-control" value="{{ request('nama') }}">
                                </div>
                            </div>
                            <div class="col-4 mt-4">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ url('category-items') }}" class="btn btn-outline-secondary">Reset</a>
                            </div>
                        </div>
                    </form>

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategoris as $kategori)
                            <tr>
                                <td>{{ $kategori->kode }}</td>
                                <td>{{ $kategori->nama }}</td>
                                <td>
                                    <a href="{{ url('category-items/view/'.$kategori->kode) }}" class="btn btn-info btn-sm text-white">View</a>
                                    <a href="{{ url('category-items/form/edit/'.$kategori->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="{{ url('category-items/delete/'.$kategori->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Delete</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection