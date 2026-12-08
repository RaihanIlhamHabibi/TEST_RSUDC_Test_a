<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Seed contoh barang agar aplikasi langsung bisa didemokan.
     */
    public function run(): void
    {
        $kategori = Kategori::pluck('id', 'nama');

        $data = [
            ['Elektronik', 'AC Split 1 PK', 'unit', 6, 'baik', 'Poli Umum', 4200000],
            ['Elektronik', 'Kulkas 2 Pintu', 'unit', 2, 'baik', 'Dapur Gizi', 5100000],
            ['Elektronik', 'Kipas Angin Berdiri', 'unit', 12, 'rusak_ringan', 'Gudang RT', 350000],
            ['Perabot', 'Meja Kerja Staf', 'unit', 25, 'baik', 'Ruang Admisi', 850000],
            ['Perabot', 'Kursi Tunggu Pasien', 'unit', 40, 'baik', 'Ruang Tunggu IGD', 620000],
            ['Perabot', 'Lemari Arsip Besi', 'unit', 8, 'rusak_ringan', 'Rekam Medis', 2150000],
            ['Alat Kesehatan', 'Tempat Tidur Pasien', 'unit', 15, 'baik', 'Rawat Inap', 7800000],
            ['Alat Kesehatan', 'Tabung Oksigen', 'tabung', 20, 'baik', 'Gudang Oksigen', 950000],
            ['Alat Kesehatan', 'Timbangan Bayi', 'unit', 4, 'rusak_berat', 'Poli Anak', 1250000],
            ['Alat Tulis Kantor', 'Rim Kertas HVS A4', 'rim', 60, 'baik', 'Gudang RT', 55000],
            ['Alat Tulis Kantor', 'Tinta Printer', 'set', 9, 'baik', 'Gudang RT', 320000],
            ['Kebersihan', 'Mesin Vacuum Cleaner', 'unit', 3, 'rusak_ringan', 'Gudang RT', 1850000],
            ['Kebersihan', 'Tempat Sampah Medis', 'unit', 30, 'baik', 'Koridor Rawat Inap', 180000],
            ['Kebersihan', 'Dispenser Sabun', 'unit', 18, 'baik', 'Semua Poli', 95000],
        ];

        foreach ($data as $i => $row) {
            [$namaKategori, $namaBarang, $satuan, $jumlah, $kondisi, $lokasi, $harga] = $row;

            Barang::firstOrCreate(
                ['nama_barang' => $namaBarang],
                [
                    'kategori_id' => $kategori[$namaKategori],
                    'kode_barang' => 'BRG-' . str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                    'satuan' => $satuan,
                    'jumlah' => $jumlah,
                    'kondisi' => $kondisi,
                    'lokasi' => $lokasi,
                    'tanggal_perolehan' => now()->subMonths(rand(1, 30))->startOfMonth(),
                    'harga_satuan' => $harga,
                ]
            );
        }
    }
}
