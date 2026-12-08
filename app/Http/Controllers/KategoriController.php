<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::withCount('barang')
            ->withSum('barang', 'jumlah')
            ->orderBy('nama')
            ->get();

        return view('kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['warna'] = $data['warna'] ?: 'secondary';

        Kategori::create($data);

        return redirect()->route('kategori.index')->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $this->validated($request, $kategori);
        $data['warna'] = $data['warna'] ?: 'secondary';

        $kategori->update($data);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->barang()->exists()) {
            return redirect()->route('kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih dipakai oleh data barang.');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }

    protected function validated(Request $request, ?Kategori $kategori = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('kategori', 'nama')->ignore($kategori?->id)],
            'kode' => ['nullable', 'string', 'max:20'],
            'warna' => ['nullable', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah dipakai.',
        ]);
    }
}
