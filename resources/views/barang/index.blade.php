@extends('layouts.app')

@section('title', 'Data Barang')
@section('subtitle', 'Kelola seluruh inventaris perlengkapan Rumah Tangga')

@section('content')
    @php
        $kondisiList = \App\Models\Barang::KONDISI;
        $hasFilter = request('cari') || request('kategori') || request('kondisi');
    @endphp

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('barang.index') }}" class="row g-2 align-items-end">
                <div class="col-lg-5">
                    <label class="form-label small fw-semibold text-secondary">Cari barang</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Nama, kode, atau lokasi barang">
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <label class="form-label small fw-semibold text-secondary">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">Semua kategori</option>
                        @foreach ($kategori as $kat)
                            <option value="{{ $kat->id }}" @selected(request('kategori') == $kat->id)>{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label small fw-semibold text-secondary">Kondisi</label>
                    <select name="kondisi" class="form-select">
                        <option value="">Semua kondisi</option>
                        @foreach ($kondisiList as $key => $label)
                            <option value="{{ $key }}" @selected(request('kondisi') == $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-success flex-grow-1"><i class="bi bi-funnel me-1"></i>Filter</button>
                    @if ($hasFilter)
                        <a href="{{ route('barang.index') }}" class="btn btn-light" title="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="text-secondary">
            Menampilkan <span class="fw-semibold text-dark">{{ $barang->total() }}</span> barang
            @if ($hasFilter)<span class="small">(terfilter)</span>@endif
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('barang.export') }}" class="btn btn-outline-secondary"><i class="bi bi-filetype-csv me-1"></i>Unduh Rekap (CSV)</a>
            <a href="{{ route('barang.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Tambah Barang</a>
        </div>
    </div>

    @if ($barang->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox fs-1 text-secondary d-block mb-3 opacity-50"></i>
                <h6 class="fw-bold mb-1">Belum ada data barang</h6>
                <p class="text-secondary mb-3">
                    @if ($hasFilter) Tidak ada barang yang cocok dengan filter yang dipilih. @else Mulai tambahkan perlengkapan rumah tangga sekarang. @endif
                </p>
                @if ($hasFilter)
                    <a href="{{ route('barang.index') }}" class="btn btn-light"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset filter</a>
                @else
                    <a href="{{ route('barang.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Tambah Barang</a>
                @endif
            </div>
        </div>
    @else
        <div class="row g-3 g-md-4">
            @foreach ($barang as $b)
                <div class="col-sm-6 col-xl-4">
                    <div class="card h-100 overflow-hidden">
                        <div class="position-relative" style="height:170px;background:#f1f5f9;">
                            @if ($b->foto_url)
                                <img src="{{ $b->foto_url }}" alt="{{ $b->nama_barang }}" style="width:100%;height:170px;object-fit:cover;">
                            @else
                                <div class="d-grid h-100 text-secondary" style="place-items:center;">
                                    <i class="bi bi-image" style="font-size:42px;opacity:.35;"></i>
                                </div>
                            @endif
                            <span class="badge badge-{{ $b->kondisi }} rounded-pill position-absolute" style="top:12px;left:12px;">
                                {{ $b->label_kondisi }}
                            </span>
                            <span class="badge text-bg-dark rounded-pill position-absolute" style="top:12px;right:12px;">
                                {{ number_format($b->jumlah, 0, ',', '.') }} {{ $b->satuan }}
                            </span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge text-bg-{{ $b->kategori->warna ?? 'secondary' }} rounded-pill">{{ $b->kategori->nama ?? 'Tanpa kategori' }}</span>
                                <span class="text-secondary small">{{ $b->kode_barang }}</span>
                            </div>
                            <h6 class="fw-bold mb-1">{{ $b->nama_barang }}</h6>
                            <div class="text-secondary small mb-2 flex-grow-1">
                                <i class="bi bi-geo-alt me-1"></i>{{ $b->lokasi ?? 'Lokasi belum diisi' }}
                            </div>
                            <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                <div>
                                    <div class="text-secondary small">Nilai total</div>
                                    <div class="fw-bold">Rp {{ number_format($b->nilai_total, 0, ',', '.') }}</div>
                                </div>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('barang.show', $b) }}" class="btn btn-sm btn-light" title="Detail"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('barang.edit', $b) }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form method="POST" action="{{ route('barang.destroy', $b) }}" onsubmit="return confirm('Hapus barang &quot;{{ $b->nama_barang }}&quot;?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $barang->links() }}
        </div>
    @endif
@endsection
