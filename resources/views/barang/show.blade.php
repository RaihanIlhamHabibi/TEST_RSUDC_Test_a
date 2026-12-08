@extends('layouts.app')

@section('title', 'Detail Barang')
@section('subtitle', $barang->kode_barang)

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <a href="{{ route('barang.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        <div class="d-flex gap-2">
            <a href="{{ route('barang.label', $barang) }}" class="btn btn-outline-secondary"><i class="bi bi-qr-code me-1"></i>Cetak Label</a>
            <a href="{{ route('barang.edit', $barang) }}" class="btn btn-success"><i class="bi bi-pencil me-1"></i>Edit</a>
            <form method="POST" action="{{ route('barang.destroy', $barang) }}" onsubmit="return confirm('Hapus barang &quot;{{ $barang->nama_barang }}&quot;?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
            </form>
        </div>
    </div>

    <div class="row g-3 g-md-4">
        <div class="col-lg-4">
            <div class="card overflow-hidden">
                @if ($barang->foto_url)
                    <img src="{{ $barang->foto_url }}" alt="{{ $barang->nama_barang }}" style="width:100%;height:320px;object-fit:cover;">
                @else
                    <div class="d-grid text-secondary" style="height:320px;place-items:center;background:#f1f5f9;">
                        <div class="text-center">
                            <i class="bi bi-image" style="font-size:56px;opacity:.35;"></i>
                            <div class="small mt-2">Belum ada foto</div>
                        </div>
                    </div>
                @endif
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="badge text-bg-{{ $barang->kategori->warna ?? 'secondary' }} rounded-pill">{{ $barang->kategori->nama ?? 'Tanpa kategori' }}</span>
                        <span class="badge badge-{{ $barang->kondisi }} rounded-pill">{{ $barang->label_kondisi }}</span>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $barang->nama_barang }}</h5>
                    <div class="text-secondary small"><i class="bi bi-upc-scan me-1"></i>{{ $barang->kode_barang }}</div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-card-list me-2 text-success"></i>Informasi Barang</h6>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="text-secondary small">Kategori</div>
                            <div class="fw-semibold">{{ $barang->kategori->nama ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-secondary small">Kode Barang</div>
                            <div class="fw-semibold">{{ $barang->kode_barang }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-secondary small">Jumlah</div>
                            <div class="fw-semibold">{{ number_format($barang->jumlah, 0, ',', '.') }} {{ $barang->satuan }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-secondary small">Kondisi</div>
                            <div><span class="badge badge-{{ $barang->kondisi }} rounded-pill">{{ $barang->label_kondisi }}</span></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-secondary small">Lokasi Penyimpanan</div>
                            <div class="fw-semibold">{{ $barang->lokasi ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-secondary small">Tanggal Perolehan</div>
                            <div class="fw-semibold">{{ optional($barang->tanggal_perolehan)->translatedFormat('d F Y') ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-secondary small">Harga Satuan</div>
                            <div class="fw-semibold">Rp {{ number_format($barang->harga_satuan, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-secondary small">Nilai Total</div>
                            <div class="fw-bold text-success fs-5">Rp {{ number_format($barang->nilai_total, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-12">
                            <div class="text-secondary small">Catatan</div>
                            <div class="fw-semibold">{{ $barang->catatan ?: '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
