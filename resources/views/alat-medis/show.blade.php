@extends('layouts.mazer')

@section('content')
<div class="page-heading">
    <h3>Detail Alat Medis</h3>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12 col-lg-12">

            <div class="card" style="background: #1e1e2f;">
                <div class="card-header">
                    <h5 class="card-title text-white">Informasi Alat</h5>
                </div>

                <div class="card-body text-white">

                    <table class="table table-dark table-striped">
                        <tr>
                            <th>Kode Alat</th>
                            <td>{{ $alat->kode_alat }}</td>
                        </tr>
                        <tr>
                            <th>Nama Alat</th>
                            <td>{{ $alat->nama_alat }}</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $alat->kategori }}</td>
                        </tr>
                        <tr>
                            <th>Stok</th>
                            <td>{{ $alat->stok }} unit</td>
                        </tr>
                        <tr>
                            <th>Harga</th>
                            <td>Rp {{ number_format($alat->harga, 0, ',', '.') }}</td>
                        </tr>
                    </table>

                    <div class="mt-4 text-end">
                        <a href="{{ route('alat-medis.index') }}" class="btn btn-primary">
                            Kembali ke Daftar
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>
@endsection
