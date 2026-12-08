<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalJenis = Barang::count();
        $totalUnit = (int) Barang::sum('jumlah');
        $totalKategori = Kategori::count();
        $totalNilai = (float) Barang::selectRaw('COALESCE(SUM(jumlah * harga_satuan), 0) AS total')->value('total');

        $perKondisi = Barang::select('kondisi', DB::raw('COUNT(*) AS jumlah'))
            ->groupBy('kondisi')
            ->pluck('jumlah', 'kondisi');

        $perKategori = Kategori::withCount('barang')
            ->withSum('barang', 'jumlah')
            ->orderByDesc('barang_sum_jumlah')
            ->get();

        $barangTerbaru = Barang::with('kategori')->latest()->take(6)->get();

        $stokMenipis = Barang::with('kategori')
            ->where('jumlah', '<=', 3)
            ->orderBy('jumlah')
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'totalJenis',
            'totalUnit',
            'totalKategori',
            'totalNilai',
            'perKondisi',
            'perKategori',
            'barangTerbaru',
            'stokMenipis',
        ));
    }
}
