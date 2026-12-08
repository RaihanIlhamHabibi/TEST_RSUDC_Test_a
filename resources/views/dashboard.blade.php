@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan inventaris perlengkapan Rumah Tangga')

@section('content')
    @php
        $kondisiMeta = [
            'baik' => ['label' => 'Baik', 'icon' => 'shield-check', 'class' => 'badge-baik'],
            'rusak_ringan' => ['label' => 'Rusak Ringan', 'icon' => 'tools', 'class' => 'badge-rusak_ringan'],
            'rusak_berat' => ['label' => 'Rusak Berat', 'icon' => 'x-octagon', 'class' => 'badge-rusak_berat'],
        ];
        $maxKategori = $perKategori->max('barang_sum_jumlah') ?: 1;
    @endphp

    <div class="row g-3 g-md-4">
        <div class="col-6 col-xl-3">
            <div class="card h-100 p-3 p-md-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon text-white" style="background:linear-gradient(135deg,#14b8a6,#0f766e);">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-semibold">Total Jenis Barang</div>
                        <div class="fs-3 fw-bold">{{ number_format($totalJenis, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card h-100 p-3 p-md-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon text-white" style="background:linear-gradient(135deg,#38bdf8,#0369a1);">
                        <i class="bi bi-collection-fill"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-semibold">Total Unit</div>
                        <div class="fs-3 fw-bold">{{ number_format($totalUnit, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card h-100 p-3 p-md-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon text-white" style="background:linear-gradient(135deg,#a78bfa,#6d28d9);">
                        <i class="bi bi-tags-fill"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-semibold">Total Kategori</div>
                        <div class="fs-3 fw-bold">{{ number_format($totalKategori, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card h-100 p-3 p-md-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon text-white" style="background:linear-gradient(135deg,#fbbf24,#b45309);">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-semibold">Total Nilai Inventaris</div>
                        <div class="fs-4 fw-bold">Rp {{ number_format($totalNilai, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 g-md-4 mt-1">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-clipboard2-pulse me-2 text-success"></i>Kondisi Barang</h6>
                        <span class="text-secondary small">{{ number_format($totalJenis, 0, ',', '.') }} jenis tercatat</span>
                    </div>
                    <div class="row g-3">
                        @foreach ($kondisiMeta as $key => $meta)
                            @php $jml = (int) ($perKondisi[$key] ?? 0); @endphp
                            <div class="col-md-4">
                                <div class="rounded-4 p-3 h-100" style="background:#f8fafc;border:1px solid #eef2f7;">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="badge {{ $meta['class'] }} rounded-pill">
                                            <i class="bi bi-{{ $meta['icon'] }} me-1"></i>{{ $meta['label'] }}
                                        </span>
                                        <i class="bi bi-{{ $meta['icon'] }} fs-5 text-secondary"></i>
                                    </div>
                                    <div class="fs-3 fw-bold mt-2">{{ number_format($jml, 0, ',', '.') }}</div>
                                    <div class="text-secondary small">jenis barang</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart me-2 text-primary"></i>Per Kategori</h6>
                        <a href="{{ route('kategori.index') }}" class="small text-decoration-none">Kelola</a>
                    </div>
                    @forelse ($perKategori as $kat)
                        @php $sum = (int) ($kat->barang_sum_jumlah ?? 0); @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold">{{ $kat->nama }}</span>
                                <span class="small text-secondary">{{ number_format($kat->barang_count, 0, ',', '.') }} jenis &middot; {{ number_format($sum, 0, ',', '.') }} unit</span>
                            </div>
                            <div class="progress" style="height:8px;border-radius:99px;background:#eef2f7;">
                                <div class="progress-bar" role="progressbar"
                                     style="width: {{ $maxKategori > 0 ? round($sum / $maxKategori * 100) : 0 }}%;background:linear-gradient(90deg,#14b8a6,#0f766e);"
                                     aria-valuenow="{{ $sum }}" aria-valuemin="0" aria-valuemax="{{ $maxKategori }}"></div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-secondary py-4">
                            <i class="bi bi-tags fs-1 d-block mb-2 opacity-50"></i>
                            Belum ada kategori.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 g-md-4 mt-1">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Barang Terbaru</h6>
                        <a href="{{ route('barang.index') }}" class="small text-decoration-none">Lihat semua</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr class="text-secondary small text-uppercase">
                                    <th>Barang</th>
                                    <th>Kategori</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-center">Kondisi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($barangTerbaru as $b)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if ($b->foto_url)
                                                    <img src="{{ $b->foto_url }}" class="thumb" alt="{{ $b->nama_barang }}">
                                                @else
                                                    <span class="thumb d-grid text-secondary" style="place-items:center;"><i class="bi bi-box"></i></span>
                                                @endif
                                                <div>
                                                    <a href="{{ route('barang.show', $b) }}" class="fw-semibold text-decoration-none text-dark d-block">{{ $b->nama_barang }}</a>
                                                    <span class="text-secondary small">{{ $b->kode_barang }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="text-secondary small">{{ $b->kategori->nama ?? '-' }}</span></td>
                                        <td class="text-center fw-semibold">{{ number_format($b->jumlah, 0, ',', '.') }} {{ $b->satuan }}</td>
                                        <td class="text-center"><span class="badge badge-{{ $b->kondisi }} rounded-pill">{{ $b->label_kondisi }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-secondary py-4">
                                            <i class="bi bi-inbox fs-3 d-block mb-2 opacity-50"></i>Belum ada data barang.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Stok Menipis</h6>
                        <span class="badge text-bg-warning rounded-pill">&le; 3 unit</span>
                    </div>
                    @forelse ($stokMenipis as $b)
                        <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                            @if ($b->foto_url)
                                <img src="{{ $b->foto_url }}" class="thumb" alt="{{ $b->nama_barang }}">
                            @else
                                <span class="thumb d-grid text-secondary" style="place-items:center;"><i class="bi bi-box"></i></span>
                            @endif
                            <div class="flex-grow-1 min-w-0">
                                <a href="{{ route('barang.show', $b) }}" class="fw-semibold text-decoration-none text-dark d-block text-truncate">{{ $b->nama_barang }}</a>
                                <span class="text-secondary small">{{ $b->kode_barang }} &middot; {{ $b->lokasi ?? 'Lokasi belum diisi' }}</span>
                            </div>
                            <span class="badge text-bg-danger rounded-pill">{{ number_format($b->jumlah, 0, ',', '.') }} {{ $b->satuan }}</span>
                        </div>
                    @empty
                        <div class="text-center text-secondary py-4">
                            <i class="bi bi-check-circle fs-1 d-block mb-2 opacity-50"></i>
                            Semua stok aman.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
