@extends('layouts.app')

@section('content')
<h2 class="text-center mb-3">Kategori Obat</h2>
<a href="{{ route('kategori.create') }}" class="btn btn-success mb-3">Tambah Kategori</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Keterangan</th>
            <th style="width: 180px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($kategoris as $i => $kategori)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $kategori->nama_kategori }}</td>
                <td>{{ $kategori->keterangan }}</td>
                <td>
                    <a href="{{ route('kategori.edit', $kategori->id_kategori) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('kategori.destroy', $kategori->id_kategori) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">Belum ada data kategori.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection