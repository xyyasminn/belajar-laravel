@extends('layouts.mazer')

@section('title', 'Data Alat Medis')

@section('content')

<div class="page-heading">
    <h3>Data Alat Medis</h3>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h4>Daftar Alat Medis</h4>

        <a href="{{ route('alat-medis.create') }}" class="btn btn-primary">
            + Tambah Alat Medis
        </a>
    </div>

    <div class="card-body">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Alat</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($alat as $a)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $a->kode }}</td>
                    <td>{{ $a->nama }}</td>
                    <td>{{ $a->kategori }}</td>
                    <td>{{ $a->stok }} unit</td>
                    <td>Rp {{ number_format($a->harga, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('alat-medis.show', $a->id) }}" class="btn btn-info btn-sm">Lihat</a>
                        <a href="{{ route('alat-medis.edit', $a->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('alat-medis.destroy', $a->id) }}" 
                              method="POST" 
                              class="d-inline">
                            @csrf 
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

@endsection
