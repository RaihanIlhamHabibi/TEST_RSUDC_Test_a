<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BarangControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_generated_codes_skip_codes_already_entered_manually(): void
    {
        Storage::fake('public');

        $kategori = Kategori::create(['nama' => 'Elektronik']);
        Barang::create([
            'kategori_id' => $kategori->id,
            'kode_barang' => 'CUSTOM-1',
            'nama_barang' => 'Barang manual',
            'satuan' => 'unit',
            'jumlah' => 1,
            'kondisi' => 'baik',
        ]);
        Barang::create([
            'kategori_id' => $kategori->id,
            'kode_barang' => 'BRG-0003',
            'nama_barang' => 'Barang dengan kode reservasi',
            'satuan' => 'unit',
            'jumlah' => 1,
            'kondisi' => 'baik',
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->post(route('barang.store'), [
                'nama_barang' => 'Lampu pemeriksaan',
                'kategori_id' => $kategori->id,
                'satuan' => 'unit',
                'jumlah' => 2,
                'kondisi' => 'baik',
                'foto' => UploadedFile::fake()->image('lampu.jpg'),
            ]);

        $barang = Barang::where('nama_barang', 'Lampu pemeriksaan')->firstOrFail();

        $response->assertRedirect(route('barang.show', $barang));
        $this->assertSame('BRG-0004', $barang->kode_barang);
        Storage::disk('public')->assertExists($barang->foto);
    }

    public function test_barang_can_be_searched_by_name(): void
    {
        $kategori = Kategori::create(['nama' => 'Elektronik']);
        $barangData = [
            'kategori_id' => $kategori->id,
            'satuan' => 'unit',
            'jumlah' => 1,
            'kondisi' => 'baik',
        ];

        Barang::create($barangData + [
            'kode_barang' => 'BRG-1001',
            'nama_barang' => 'AC Split',
        ]);
        Barang::create($barangData + [
            'kode_barang' => 'BRG-1002',
            'nama_barang' => 'Kulkas',
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('barang.index', ['cari' => 'AC']));

        $response->assertOk()
            ->assertSee('AC Split')
            ->assertDontSee('Kulkas');
    }

    public function test_csv_export_is_excel_friendly_and_keeps_columns_aligned(): void
    {
        $kategori = Kategori::create(['nama' => 'Perabot']);
        Barang::create([
            'kategori_id' => $kategori->id,
            'kode_barang' => 'BRG-1003',
            'nama_barang' => 'Lemari; Arsip',
            'satuan' => 'unit',
            'jumlah' => 2,
            'kondisi' => 'baik',
            'tanggal_perolehan' => '2024-01-02',
            'harga_satuan' => 1250000,
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('barang.export'));

        $response->assertOk()
            ->assertDownload('rekap-barang-rt-' . now()->format('Ymd') . '.csv');

        $csv = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);

        $lines = preg_split('/\r\n/', rtrim(substr($csv, 3)));
        $rows = array_map(
            fn (string $line): array => str_getcsv($line, ';', '"', ''),
            $lines
        );

        $this->assertCount(10, $rows[0]);
        $this->assertSame('Harga Satuan (Rp)', $rows[0][8]);
        $this->assertSame('Lemari; Arsip', $rows[1][1]);
        $this->assertSame('02/01/2024', $rows[1][7]);
        $this->assertSame('Rp 1.250.000', $rows[1][8]);
        $this->assertSame('Rp 2.500.000', $rows[1][9]);
    }
}
