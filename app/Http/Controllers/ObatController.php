<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Obat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::with('kategori')->latest('id_obat')->get();
        return view('obat.index', compact('obats'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('obat.create', compact('kategoris'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_obat' => ['required', 'string', 'max:50', 'unique:obats,kode_obat'],
            'nama_obat' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'id_kategori' => ['required', 'exists:kategoris,id_kategori'],
        ]);

        try {
            Obat::create($validated);
            return redirect()->route('obat.index')
                ->with('success', 'Data obat berhasil ditambahkan!');
        } catch (Throwable $e) {
            Log::error('Gagal menambahkan data obat', ['exception' => $e]);
            return redirect()->back()->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan data obat.');
        }
    }

    public function show($id_obat)
    {
        $obat = Obat::with('kategori')->findOrFail($id_obat);
        return view('obat.show', compact('obat'));
    }

    public function edit($id_obat)
    {
        $obat = Obat::findOrFail($id_obat);
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('obat.edit', compact('obat', 'kategoris'));
    }

    public function update(Request $request, $id_obat): RedirectResponse
    {
        $obat = Obat::findOrFail($id_obat);

        $validated = $request->validate([
            'kode_obat' => [
                'required',
                'string',
                'max:50',
                Rule::unique('obats', 'kode_obat')->ignore($obat->id_obat, 'id_obat'),
            ],
            'nama_obat' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'id_kategori' => ['required', 'exists:kategoris,id_kategori'],
        ]);

        try {
            $obat->update($validated);
            return redirect()->route('obat.index')
                ->with('success', 'Data obat berhasil diperbarui!');
        } catch (Throwable $e) {
            Log::error('Gagal memperbarui data obat', ['id_obat' => $id_obat, 'exception' => $e]);
            return redirect()->back()->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data obat.');
        }
    }

    public function destroy($id_obat): RedirectResponse
    {
        $obat = Obat::findOrFail($id_obat);
        $obat->delete();

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus!');
    }
}