@extends('layouts.mazer')

@section('content')
<div class="page-heading">
    <h3>Tambah Alat Medis</h3>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12 col-lg-12">
            <div class="card" style="background: #1e1e2f;">
                <div class="card-header">
                    <h5 class="card-title text-white">Form Tambah Alat Medis</h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('alat-medis.store') }}" method="POST">
                        @csrf

                        {{-- KODE ALAT --}}
                        <div class="mb-3">
                            <label class="form-label text-white">Kode Alat</label>
                            <input type="text" name="kode_alat" class="form-control"
                                   placeholder="Masukkan kode alat" required>
                        </div>

                        {{-- NAMA ALAT --}}
                        <div class="mb-3">
                            <label class="form-label text-white">Nama Alat</label>
                            <input type="text" name="nama_alat" class="form-control"
                                   placeholder="Masukkan nama alat" required>
                        </div>

                        {{-- KATEGORI --}}
                        <div class="mb-3">
                            <label class="form-label text-white">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="" disabled selected>-- Pilih Kategori --</option>
                                <option value="Diagnostik">Diagnostik</option>
                                <option value="Bedah">Bedah</option>
                                <option value="Laboratorium">Laboratorium</option>
                                <option value="Radiologi">Radiologi</option>
                                <option value="Rehabilitasi">Rehabilitasi</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        {{-- STOK --}}
                        <div class="mb-3">
                            <label class="form-label text-white">Stok</label>
                            <input type="number" name="stok" class="form-control"
                                   placeholder="Masukkan jumlah stok" required>
                        </div>

                        {{-- HARGA --}}
                        <div class="mb-3">
                            <label class="form-label text-white">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control"
                                   placeholder="Masukkan harga dalam rupiah" required>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('alat-medis.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </section>
</div>
@endsection
