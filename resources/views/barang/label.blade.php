<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Label {{ $barang->kode_barang }} &middot; {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        body { background: #f1f5f9; color: #0f172a; padding: 28px; }
        .label-card {
            width: 100%; max-width: 460px; margin: 0 auto; background: #fff;
            border-radius: 18px; padding: 26px; box-shadow: 0 18px 40px -22px rgba(15,23,42,.45);
            border: 1px solid #e2e8f0;
        }
        .label-head { display: flex; align-items: center; gap: 12px; padding-bottom: 16px; border-bottom: 1px dashed #cbd5e1; }
        .label-logo { width: 44px; height: 44px; border-radius: 13px; background: linear-gradient(135deg, #14b8a6, #0f766e); color: #fff; display: grid; place-items: center; font-size: 22px; }
        .qr-box { display: inline-block; padding: 10px; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; }
        .kode { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-weight: 700; letter-spacing: .5px; }
        .toolbar { max-width: 460px; margin: 0 auto 18px; display: flex; gap: 8px; justify-content: space-between; }
        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none !important; }
            .label-card { box-shadow: none; border: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('barang.show', $barang) }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        <button type="button" class="btn btn-success" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak</button>
    </div>

    <div class="label-card">
        <div class="label-head">
            <div class="label-logo"><i class="bi bi-box-seam"></i></div>
            <div>
                <div class="fw-bold">SIMPEL RT &middot; RSUD Cengkareng</div>
                <div class="text-secondary small">Label Inventaris Rumah Tangga</div>
            </div>
        </div>

        <div class="row g-3 align-items-center mt-1">
            <div class="col-7">
                <div class="text-secondary small">Nama Barang</div>
                <div class="fw-bold fs-5">{{ $barang->nama_barang }}</div>

                <div class="text-secondary small mt-2">Kode Barang</div>
                <div class="kode fs-6">{{ $barang->kode_barang }}</div>

                <div class="row g-2 mt-1">
                    <div class="col-6">
                        <div class="text-secondary small">Lokasi</div>
                        <div class="fw-semibold small">{{ $barang->lokasi ?? '-' }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-secondary small">Kategori</div>
                        <div class="fw-semibold small">{{ $barang->kategori->nama ?? '-' }}</div>
                    </div>
                </div>
            </div>
            <div class="col-5 text-center">
                <div class="qr-box">
                    <div id="qrcode"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script>
        (function () {
            var target = document.getElementById('qrcode');
            if (!target || typeof QRCode === 'undefined') {
                if (target) target.innerHTML = '<div class="text-secondary small p-2">QR tidak tersedia</div>';
                return;
            }
            new QRCode(target, {
                text: @json($barang->kode_barang),
                width: 140,
                height: 140,
                colorDark: '#0f172a',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.M
            });
        })();
    </script>
</body>
</html>
