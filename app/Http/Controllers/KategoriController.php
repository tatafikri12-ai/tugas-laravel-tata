<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::orderByDesc('id_kategori')->get();
        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:255', 'unique:kategoris,nama_kategori'],
            'keterangan' => ['nullable', 'string'],
        ]);

        try {
            Kategori::create($validated);
            return redirect()->route('kategori.index')
                ->with('success', 'Kategori obat berhasil disimpan.');
        } catch (Throwable $e) {
            Log::error('Gagal menyimpan kategori obat', ['exception' => $e]);
            return redirect()->back()->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan kategori obat.');
        }
    }

    public function show($id_kategori)
    {
        $kategori = Kategori::findOrFail($id_kategori);
        return view('kategori.show', compact('kategori'));
    }

    public function edit($id_kategori)
    {
        $kategori = Kategori::findOrFail($id_kategori);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id_kategori): RedirectResponse
    {
        $kategori = Kategori::findOrFail($id_kategori);

        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kategoris', 'nama_kategori')->ignore($kategori->id_kategori, 'id_kategori'),
            ],
            'keterangan' => ['nullable', 'string'],
        ]);

        try {
            $kategori->update($validated);
            return redirect()->route('kategori.index')
                ->with('success', 'Kategori berhasil diperbarui!');
        } catch (Throwable $e) {
            Log::error('Gagal memperbarui kategori obat', ['id_kategori' => $id_kategori, 'exception' => $e]);
            return redirect()->back()->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui kategori obat.');
        }
    }

    public function destroy($id_kategori): RedirectResponse
    {
        $kategori = Kategori::findOrFail($id_kategori);

        try {
            $kategori->delete();
            return redirect()->route('kategori.index')
                ->with('success', 'Kategori berhasil dihapus!');
        } catch (Throwable $e) {
            Log::error('Gagal menghapus kategori obat', ['id_kategori' => $id_kategori, 'exception' => $e]);
            return redirect()->route('kategori.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih digunakan.');
        }
    }
}