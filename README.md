# SIMPEL RT — Sistem Informasi Manajemen Perlengkapan Rumah Tangga

Aplikasi web inventaris/aset untuk unit **Rumah Tangga RSUD Cengkareng**. SIMPEL RT membantu petugas rumah
tangga mendata, mencari, dan melaporkan seluruh perlengkapan rumah sakit secara cepat, rapi, dan terpusat.

---

## Latar Belakang Masalah

Selama ini pendataan perlengkapan di unit Rumah Tangga dilakukan secara manual dan terpisah-pisah:

1. Petugas **memfoto setiap barang** satu per satu dengan kamera ponsel.
2. Foto tersebut **diunggah ke Google Drive** secara manual.
3. Data barang kemudian **diketik ulang ke dalam spreadsheet**.

Alur ini memakan waktu lama, membingungkan karena foto dan data tersimpan di tempat berbeda, serta rawan
terjadi kesalahan pengetikan (typo), data ganda, atau data yang hilang. Ketika pimpinan membutuhkan rekap
nilai inventaris atau daftar barang yang rusak, petugas harus menghitung ulang secara manual.

## Solusi

SIMPEL RT menyatukan seluruh proses tersebut ke dalam satu aplikasi web:

- Pendataan barang dilakukan sekali saja melalui formulir digital, **lengkap dengan unggah foto** langsung
  dari aplikasi (tidak perlu lagi Google Drive terpisah).
- Setiap barang memiliki **kode unik** dan **label QR** yang dapat dicetak dan ditempel pada barang fisik.
- Pencarian dan filter dilakukan instan, dan **rekap CSV dapat diunduh** dalam satu klik.

---

## Fitur Utama

- **Autentikasi**: halaman login dengan akun demo.
- **Dashboard**: kartu statistik (total jenis barang, total unit, total kategori, total nilai inventaris Rp),
  rincian per kondisi (baik / rusak ringan / rusak berat), rincian per kategori, daftar barang terbaru, dan
  daftar stok menipis.
- **CRUD Barang**: data barang lengkap (kategori, kode, nama, satuan, jumlah, kondisi, lokasi, tanggal
  perolehan, harga satuan, catatan, foto).
- **Unggah Foto**: drag-and-drop dengan pratinjau langsung (live preview) sebelum disimpan.
- **Pencarian & Filter**: berdasarkan nama/kode/lokasi, kategori, dan kondisi.
- **Label QR**: halaman label siap cetak berisi QR code dari kode barang.
- **CRUD Kategori**: dengan kode, warna, dan deskripsi; kategori yang masih dipakai tidak dapat dihapus.
- **Ekspor CSV**: unduh rekap seluruh barang untuk kebutuhan laporan.
- **Format Rupiah** otomatis (contoh: `Rp 1.234.567`).

---

## Teknologi

| Komponen    | Keterangan                          |
|-------------|-------------------------------------|
| Framework   | Laravel 13 (PHP 8.3)                |
| Bahasa      | PHP 8.3                             |
| Database    | MySQL (produksi) / SQLite (lokal)   |
| Frontend    | Blade, Bootstrap 5.3.3, Bootstrap Icons 1.11.3 |
| Font        | Plus Jakarta Sans (Google Fonts)    |
| QR Code     | qrcodejs (CDN)                      |

> Catatan: aplikasi ini murni berbasis web (Blade) dan **tidak menyediakan API**. Pertukaran data dilakukan
> melalui **ekspor CSV**.

---

## Struktur Data (ERD)

Relasi utama bersifat **satu kategori memiliki banyak barang** (kategori `1 — N` barang).

```
kategori (1) ──────< (N) barang
```

**Tabel `kategori`**

- `id`
- `nama` (unik)
- `kode`
- `warna` (nama warna Bootstrap)
- `deskripsi`
- `timestamps`

**Tabel `barang`**

- `id`
- `kategori_id` → foreign key ke `kategori.id`
- `kode_barang` (unik)
- `nama_barang`
- `satuan`
- `jumlah`
- `kondisi` (enum: `baik`, `rusak_ringan`, `rusak_berat`)
- `lokasi`
- `tanggal_perolehan`
- `harga_satuan`
- `foto`
- `catatan`
- `timestamps`

Nilai total inventaris dihitung otomatis sebagai `jumlah × harga_satuan`.

---

## Instalasi

Prasyarat: PHP 8.3, Composer, dan MySQL.

```bash
# 1. Pasang dependensi
composer install

# 2. Siapkan environment
cp .env.example .env
php artisan key:generate

# 3. Buat database bernama "simplert" (MySQL), lalu sesuaikan .env
#    DB_DATABASE=simplert

# 4. Jalankan migrasi + seeder (mengisi akun demo & contoh barang)
php artisan migrate --seed

# 5. Buat tautan penyimpanan publik (agar foto barang dapat diakses)
php artisan storage:link

# 6. Jalankan server
php artisan serve --host=127.0.0.1 --port=8001
```

Aplikasi dapat diakses di `http://127.0.0.1:8001`.

### Akun Demo

| Email                 | Kata Sandi |
|-----------------------|------------|
| `admin@simplert.test` | `password` |

---

## Cara Menggunakan

1. Login menggunakan akun demo.
2. Lihat ringkasan pada **Dashboard**.
3. Buka menu **Data Barang** untuk mencari, memfilter, menambah, mengubah, atau menghapus barang.
4. Gunakan **Cetak Label** pada detail barang untuk mencetak label QR.
5. Buka menu **Kategori** untuk mengelola kelompok barang.
6. Klik **Unduh Rekap (CSV)** untuk mengunduh seluruh data barang.

---

## Ekspor Data (Tanpa API)

Aplikasi tidak menyediakan REST API. Untuk integrasi atau pelaporan, gunakan tombol **Unduh Rekap (CSV)**
yang menghasilkan berkas `rekap-barang-rt-YYYYMMDD.csv` berisi seluruh kolom data barang. Berkas memakai
UTF-8 BOM dan pemisah titik koma agar terbaca rapi di Excel dengan pengaturan regional Indonesia.

---

## Tangkapan Layar (Screenshots)

> Ganti placeholder berikut dengan tangkapan layar aplikasi.

- `docs/screenshots/login.png` — Halaman Login
- `docs/screenshots/dashboard.png` — Dashboard
- `docs/screenshots/barang-index.png` — Daftar Barang
- `docs/screenshots/barang-form.png` — Formulir Tambah/Edit Barang
- `docs/screenshots/barang-detail.png` — Detail Barang
- `docs/screenshots/label.png` — Label QR
- `docs/screenshots/kategori.png` — Manajemen Kategori

---

## Lisensi

Dikembangkan untuk keperluan internal RSUD Cengkareng.
