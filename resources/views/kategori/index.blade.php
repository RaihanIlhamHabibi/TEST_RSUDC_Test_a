@extends('layouts.app')

@section('title', 'Kategori')
@section('subtitle', 'Kelompok barang perlengkapan Rumah Tangga')

@section('content')
    @php
        $warnaList = ['primary', 'success', 'danger', 'warning', 'info', 'secondary', 'dark'];
    @endphp

    <div class="row g-3 g-md-4">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle me-2 text-success"></i>Tambah Kategori</h6>
                    <form method="POST" action="{{ route('kategori.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                            <input type="text" name="nama" value="{{ old('nama') }}"
                                   class="form-control @error('nama') is-invalid @enderror" placeholder="Contoh: Elektronik">
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Kode</label>
                                <input type="text" name="kode" value="{{ old('kode') }}" class="form-control" placeholder="ELK" maxlength="20">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Warna</label>
                                <select name="warna" class="form-select">
                                    @foreach ($warnaList as $w)
                                        <option value="{{ $w }}" @selected(old('warna', 'secondary') === $w)>{{ ucfirst($w) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 mt-2">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" rows="2" class="form-control" placeholder="Opsional">{{ old('deskripsi') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100"><i class="bi bi-save me-1"></i>Simpan Kategori</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-tags me-2 text-primary"></i>Daftar Kategori</h6>
                        <span class="text-secondary small">{{ number_format($kategori->count(), 0, ',', '.') }} kategori</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr class="text-secondary small text-uppercase">
                                    <th>Kategori</th>
                                    <th class="text-center">Jenis</th>
                                    <th class="text-center">Total Unit</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kategori as $kat)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="rounded-circle" style="width:12px;height:12px;background:var(--bs-{{ $kat->warna }});"></span>
                                                <div>
                                                    <div class="fw-semibold">{{ $kat->nama }}
                                                        @if ($kat->kode)<span class="text-secondary small">({{ $kat->kode }})</span>@endif
                                                    </div>
                                                    @if ($kat->deskripsi)<span class="text-secondary small">{{ $kat->deskripsi }}</span>@endif
                                                </div>
                                                <span class="badge text-bg-{{ $kat->warna }} rounded-pill ms-1">{{ $kat->warna }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center fw-semibold">{{ number_format($kat->barang_count, 0, ',', '.') }}</td>
                                        <td class="text-center fw-semibold">{{ number_format((int) $kat->barang_sum_jumlah, 0, ',', '.') }}</td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-light" title="Edit"
                                                        data-bs-toggle="modal" data-bs-target="#editKategoriModal"
                                                        data-id="{{ $kat->id }}"
                                                        data-nama="{{ $kat->nama }}"
                                                        data-kode="{{ $kat->kode }}"
                                                        data-warna="{{ $kat->warna }}"
                                                        data-deskripsi="{{ $kat->deskripsi }}"
                                                        data-action="{{ route('kategori.update', $kat) }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form method="POST" action="{{ route('kategori.destroy', $kat) }}"
                                                      onsubmit="return confirm('Hapus kategori &quot;{{ $kat->nama }}&quot;?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-secondary py-5">
                                            <i class="bi bi-tags fs-1 d-block mb-2 opacity-50"></i>
                                            Belum ada kategori. Tambahkan kategori pertama di samping.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-light border mt-3 mb-0 small">
                        <i class="bi bi-info-circle me-1"></i>Kategori yang masih dipakai oleh data barang tidak dapat dihapus.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editKategoriModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius:16px;">
                <form method="POST" id="editKategoriForm">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-0">
                        <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2 text-success"></i>Edit Kategori</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="editNama" class="form-control" required>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Kode</label>
                                <input type="text" name="kode" id="editKode" class="form-control" maxlength="20">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Warna</label>
                                <select name="warna" id="editWarna" class="form-select">
                                    @foreach ($warnaList as $w)
                                        <option value="{{ $w }}">{{ ucfirst($w) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mt-2">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" id="editDeskripsi" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const modal = document.getElementById('editKategoriModal');
            if (!modal) return;
            modal.addEventListener('show.bs.modal', function (event) {
                const btn = event.relatedTarget;
                document.getElementById('editKategoriForm').action = btn.getAttribute('data-action');
                document.getElementById('editNama').value = btn.getAttribute('data-nama') || '';
                document.getElementById('editKode').value = btn.getAttribute('data-kode') || '';
                document.getElementById('editWarna').value = btn.getAttribute('data-warna') || 'secondary';
                document.getElementById('editDeskripsi').value = btn.getAttribute('data-deskripsi') || '';
            });
        })();
    </script>
@endpush
