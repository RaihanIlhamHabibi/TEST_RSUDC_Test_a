@extends('layouts.app')

@section('title', $mode === 'edit' ? 'Edit Barang' : 'Tambah Barang')
@section('subtitle', $mode === 'edit' ? 'Perbarui informasi barang inventaris' : 'Catat perlengkapan rumah tangga baru')

@push('styles')
    <style>
        .dropzone {
            border: 2px dashed #cbd5e1; border-radius: 16px; background: #f8fafc;
            padding: 26px; text-align: center; cursor: pointer; transition: .2s ease;
        }
        .dropzone:hover, .dropzone.dragover { border-color: #14b8a6; background: #f0fdfa; }
        .dropzone .dz-icon { font-size: 40px; color: #14b8a6; }
        #fotoPreview { max-height: 210px; border-radius: 12px; object-fit: cover; }
    </style>
@endpush

@section('content')
    <form method="POST"
          action="{{ $mode === 'edit' ? route('barang.update', $barang) : route('barang.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="row g-3 g-md-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="bi bi-{{ $mode === 'edit' ? 'pencil-square' : 'plus-circle' }} me-2 text-success"></i>Data Barang</h6>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                                <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
                                    <option value="">— Pilih kategori —</option>
                                    @foreach ($kategori as $kat)
                                        <option value="{{ $kat->id }}" @selected(old('kategori_id', $barang->kategori_id ?? '') == $kat->id)>{{ $kat->nama }}</option>
                                    @endforeach
                                </select>
                                @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kode Barang</label>
                                <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang ?? '') }}"
                                       class="form-control @error('kode_barang') is-invalid @enderror" placeholder="Otomatis jika dikosongkan">
                                @error('kode_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang ?? '') }}"
                                       class="form-control @error('nama_barang') is-invalid @enderror" placeholder="Contoh: AC Split 1 PK">
                                @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                                <input type="text" name="satuan" list="satuanList" value="{{ old('satuan', $barang->satuan ?? 'unit') }}"
                                       class="form-control @error('satuan') is-invalid @enderror" placeholder="unit">
                                <datalist id="satuanList">
                                    @foreach (['unit', 'buah', 'set', 'lusin', 'box', 'rim', 'tabung', 'paket'] as $sat)
                                        <option value="{{ $sat }}"></option>
                                    @endforeach
                                </datalist>
                                @error('satuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Jumlah <span class="text-danger">*</span></label>
                                <input type="number" name="jumlah" min="0" value="{{ old('jumlah', $barang->jumlah ?? 1) }}"
                                       class="form-control @error('jumlah') is-invalid @enderror">
                                @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Kondisi <span class="text-danger">*</span></label>
                                <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror">
                                    @foreach (\App\Models\Barang::KONDISI as $key => $label)
                                        <option value="{{ $key }}" @selected(old('kondisi', $barang->kondisi ?? 'baik') === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('kondisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Lokasi Penyimpanan</label>
                                <input type="text" name="lokasi" value="{{ old('lokasi', $barang->lokasi ?? '') }}"
                                       class="form-control @error('lokasi') is-invalid @enderror" placeholder="Contoh: Gudang RT">
                                @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tanggal Perolehan</label>
                                <input type="date" name="tanggal_perolehan"
                                       value="{{ old('tanggal_perolehan', isset($barang) && $barang->tanggal_perolehan ? $barang->tanggal_perolehan->format('Y-m-d') : '') }}"
                                       class="form-control @error('tanggal_perolehan') is-invalid @enderror">
                                @error('tanggal_perolehan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Harga Satuan (Rp)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="harga_satuan" min="0" step="any"
                                           value="{{ old('harga_satuan', $barang->harga_satuan ?? '') }}"
                                           class="form-control @error('harga_satuan') is-invalid @enderror" placeholder="0">
                                    @error('harga_satuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Catatan</label>
                                <textarea name="catatan" rows="3" class="form-control @error('catatan') is-invalid @enderror"
                                          placeholder="Informasi tambahan (opsional)">{{ old('catatan', $barang->catatan ?? '') }}</textarea>
                                @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="bi bi-camera me-2 text-success"></i>Foto Barang</h6>

                        <label for="fotoInput" class="dropzone d-block mb-3 @error('foto') border-danger @enderror" id="dropzone">
                            <input type="file" name="foto" id="fotoInput" accept="image/*" class="d-none">
                            <div class="dz-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                            <div class="fw-semibold mt-2">Tarik &amp; lepas foto di sini</div>
                            <div class="text-secondary small">atau klik untuk memilih berkas</div>
                            <div class="text-secondary small">PNG / JPG, maksimal 4 MB</div>
                        </label>

                        @error('foto')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

                        <div id="previewWrap" class="text-center d-none">
                            <img id="fotoPreview" src="" alt="Pratinjau foto" class="w-100 mb-2">
                            <button type="button" class="btn btn-sm btn-outline-danger" id="removePhoto"><i class="bi bi-x-lg me-1"></i>Hapus pilihan</button>
                        </div>

                        @isset($barang)
                            @if ($mode === 'edit' && $barang->foto_url)
                                <div class="mt-2" id="currentPhoto">
                                    <div class="text-secondary small mb-1">Foto saat ini</div>
                                    <img src="{{ $barang->foto_url }}" alt="{{ $barang->nama_barang }}" class="w-100 rounded-3" style="max-height:210px;object-fit:cover;">
                                </div>
                            @endif
                        @endisset
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-body d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-grow-1">
                            <i class="bi bi-save me-1"></i>{{ $mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Barang' }}
                        </button>
                        <a href="{{ $mode === 'edit' ? route('barang.show', $barang) : route('barang.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        (function () {
            const input = document.getElementById('fotoInput');
            const dropzone = document.getElementById('dropzone');
            const preview = document.getElementById('fotoPreview');
            const wrap = document.getElementById('previewWrap');
            const current = document.getElementById('currentPhoto');
            const removeBtn = document.getElementById('removePhoto');

            function showFile(file) {
                if (!file || !file.type.startsWith('image/')) return;
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    wrap.classList.remove('d-none');
                    if (current) current.classList.add('d-none');
                };
                reader.readAsDataURL(file);
            }

            dropzone.addEventListener('click', function () { /* label default -> opens input */ });

            input.addEventListener('change', function () {
                if (input.files.length) showFile(input.files[0]);
            });

            ['dragenter', 'dragover'].forEach(function (evt) {
                dropzone.addEventListener(evt, function (e) {
                    e.preventDefault();
                    dropzone.classList.add('dragover');
                });
            });

            ['dragleave', 'drop'].forEach(function (evt) {
                dropzone.addEventListener(evt, function (e) {
                    e.preventDefault();
                    dropzone.classList.remove('dragover');
                });
            });

            dropzone.addEventListener('drop', function (e) {
                const files = e.dataTransfer.files;
                if (files.length) {
                    input.files = files;
                    showFile(files[0]);
                }
            });

            removeBtn.addEventListener('click', function () {
                input.value = '';
                preview.src = '';
                wrap.classList.add('d-none');
                if (current) current.classList.remove('d-none');
            });
        })();
    </script>
@endpush
