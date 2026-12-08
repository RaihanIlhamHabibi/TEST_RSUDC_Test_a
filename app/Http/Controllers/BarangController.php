<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        if ($cari = $request->query('cari')) {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_barang', 'like', "%{$cari}%")
                    ->orWhere('kode_barang', 'like', "%{$cari}%")
                    ->orWhere('lokasi', 'like', "%{$cari}%");
            });
        }

        if ($kategori = $request->query('kategori')) {
            $query->where('kategori_id', $kategori);
        }

        if ($kondisi = $request->query('kondisi')) {
            $query->where('kondisi', $kondisi);
        }

        $barang = $query->latest()->paginate(9)->withQueryString();
        $kategori = Kategori::orderBy('nama')->get();

        return view('barang.index', compact('barang', 'kategori'));
    }

    public function create()
    {
        return view('barang.form', [
            'barang' => new Barang(['kondisi' => 'baik', 'satuan' => 'unit', 'jumlah' => 1]),
            'kategori' => Kategori::orderBy('nama')->get(),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if (blank($data['kode_barang'] ?? null)) {
            $data['kode_barang'] = $this->generateKode();
        }
        $data['harga_satuan'] = $data['harga_satuan'] ?? 0;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $barang = Barang::create($data);

        return redirect()->route('barang.show', $barang)
            ->with('success', 'Barang "' . $barang->nama_barang . '" berhasil ditambahkan.');
    }

    public function show(Barang $barang)
    {
        $barang->load('kategori');

        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        return view('barang.form', [
            'barang' => $barang,
            'kategori' => Kategori::orderBy('nama')->get(),
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, Barang $barang)
    {
        $data = $this->validated($request, $barang);

        if (blank($data['kode_barang'] ?? null)) {
            unset($data['kode_barang']);
        }
        $data['harga_satuan'] = $data['harga_satuan'] ?? 0;

        if ($request->hasFile('foto')) {
            if ($barang->foto) {
                Storage::disk('public')->delete($barang->foto);
            }
            $data['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $barang->update($data);

        return redirect()->route('barang.show', $barang)
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
        }

        $nama = $barang->nama_barang;
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang "' . $nama . '" berhasil dihapus.');
    }

    public function label(Barang $barang)
    {
        return view('barang.label', compact('barang'));
    }

    public function export(Request $request): StreamedResponse
    {
        $barang = Barang::with('kategori')->orderBy('kode_barang')->get();

        $header = [
            'Kode Barang',
            'Nama Barang',
            'Kategori',
            'Satuan',
            'Jumlah',
            'Kondisi',
            'Lokasi',
            'Tanggal Perolehan',
            'Harga Satuan (Rp)',
            'Nilai Total (Rp)',
        ];

        return response()->streamDownload(function () use ($barang, $header) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $header, ';', '"', '', "\r\n");

            foreach ($barang as $b) {
                fputcsv($out, [
                    $b->kode_barang,
                    $b->nama_barang,
                    $b->kategori->nama ?? '-',
                    $b->satuan,
                    number_format($b->jumlah, 0, ',', '.'),
                    $b->label_kondisi,
                    $b->lokasi ?: '-',
                    optional($b->tanggal_perolehan)->format('d/m/Y') ?? '-',
                    'Rp ' . number_format((float) $b->harga_satuan, 0, ',', '.'),
                    'Rp ' . number_format($b->nilai_total, 0, ',', '.'),
                ], ';', '"', '', "\r\n");
            }

            fclose($out);
        }, 'rekap-barang-rt-' . now()->format('Ymd') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Validasi input form barang (dipakai untuk create & update).
     */
    protected function validated(Request $request, ?Barang $barang = null): array
    {
        return $request->validate([
            'kode_barang' => ['nullable', 'string', 'max:30', Rule::unique('barang', 'kode_barang')->ignore($barang?->id)],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'satuan' => ['required', 'string', 'max:20'],
            'jumlah' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', Rule::in(array_keys(Barang::KONDISI))],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'tanggal_perolehan' => ['nullable', 'date'],
            'harga_satuan' => ['nullable', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:4096'],
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak valid.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka.',
            'kondisi.required' => 'Kondisi barang wajib dipilih.',
            'harga_satuan.numeric' => 'Harga satuan harus berupa angka.',
            'foto.image' => 'Berkas foto harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 4 MB.',
        ]);
    }

    protected function generateKode(): string
    {
        $next = (int) Barang::max('id') + 1;

        do {
            $kode = 'BRG-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (Barang::where('kode_barang', $kode)->exists());

        return $kode;
    }
}
