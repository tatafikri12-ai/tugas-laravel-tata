@extends('layouts.app')

@section('content')
<h2 class="text-center mb-4">Edit Obat</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('obat.update', $obat->id_obat) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="kode_obat" class="form-label">Kode Obat</label>
                <input type="text" name="kode_obat" id="kode_obat" class="form-control"
                    value="{{ old('kode_obat', $obat->kode_obat) }}" required>
            </div>
            <div class="mb-3">
                <label for="nama_obat" class="form-label">Nama Obat</label>
                <input type="text" name="nama_obat" id="nama_obat" class="form-control"
                    value="{{ old('nama_obat', $obat->nama_obat) }}" required>
            </div>
            <div class="mb-3">
                <label for="id_kategori" class="form-label">Kategori</label>
                <select name="id_kategori" id="id_kategori" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id_kategori }}"
                            {{ (string) old('id_kategori', $obat->id_kategori) === (string) $kategori->id_kategori ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" id="harga" class="form-control"
                    value="{{ old('harga', $obat->harga) }}" min="0" required>
            </div>
            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" name="stok" id="stok" class="form-control"
                    value="{{ old('stok', $obat->stok) }}" min="0" required>
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('obat.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection