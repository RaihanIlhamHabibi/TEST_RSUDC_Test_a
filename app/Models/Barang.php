<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'kategori_id',
        'kode_barang',
        'nama_barang',
        'satuan',
        'jumlah',
        'kondisi',
        'lokasi',
        'tanggal_perolehan',
        'harga_satuan',
        'foto',
        'catatan',
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
        'harga_satuan' => 'decimal:2',
    ];

    /**
     * Label kondisi barang (dipakai di form & tampilan).
     */
    public const KONDISI = [
        'baik' => 'Baik',
        'rusak_ringan' => 'Rusak Ringan',
        'rusak_berat' => 'Rusak Berat',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    /**
     * URL foto barang untuk ditampilkan di halaman.
     */
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }

    /**
     * Total nilai barang = harga satuan x jumlah.
     */
    public function getNilaiTotalAttribute(): float
    {
        return (float) $this->harga_satuan * (int) $this->jumlah;
    }

    /**
     * Label kondisi yang sudah diformat.
     */
    public function getLabelKondisiAttribute(): string
    {
        return self::KONDISI[$this->kondisi] ?? ucfirst($this->kondisi);
    }
}
