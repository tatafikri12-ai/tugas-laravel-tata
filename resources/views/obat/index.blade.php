@extends('layouts.app')

@section('content')
<h2 class="text-center mb-3">Daftar Obat</h2>
<a href="{{ route('obat.create') }}" class="btn btn-success mb-3">Tambah Obat</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Obat</th>
            <th>Nama Obat</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th style="width: 180px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($obats as $i => $obat)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $obat->kode_obat }}</td>
                <td>{{ $obat->nama_obat }}</td>
                <td>{{ $obat->kategori->nama_kategori ?? '-' }}</td>
                <td>Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                <td>{{ $obat->stok }}</td>
                <td>
                    <a href="{{ route('obat.edit', $obat->id_obat) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('obat.destroy', $obat->id_obat) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus obat ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada data obat.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection