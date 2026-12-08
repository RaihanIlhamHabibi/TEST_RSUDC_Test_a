<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Seed data kategori barang rumah tangga.
     */
    public function run(): void
    {
        $data = [
            ['nama' => 'Elektronik', 'kode' => 'ELK', 'warna' => 'primary', 'deskripsi' => 'Perangkat elektronik dan kelistrikan'],
            ['nama' => 'Perabot', 'kode' => 'PRB', 'warna' => 'success', 'deskripsi' => 'Meja, kursi, lemari, dan sejenisnya'],
            ['nama' => 'Alat Kesehatan', 'kode' => 'AKS', 'warna' => 'danger', 'deskripsi' => 'Peralatan medis dan penunjang kesehatan'],
            ['nama' => 'Alat Tulis Kantor', 'kode' => 'ATK', 'warna' => 'warning', 'deskripsi' => 'ATK dan kebutuhan administrasi'],
            ['nama' => 'Kebersihan', 'kode' => 'KBR', 'warna' => 'info', 'deskripsi' => 'Peralatan kebersihan dan sanitasi'],
            ['nama' => 'Lainnya', 'kode' => 'LNY', 'warna' => 'secondary', 'deskripsi' => 'Barang di luar kategori utama'],
        ];

        foreach ($data as $item) {
            Kategori::firstOrCreate(['nama' => $item['nama']], $item);
        }
    }
}
