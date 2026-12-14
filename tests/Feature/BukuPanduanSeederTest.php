<?php

namespace Tests\Feature;

use App\Enum\KondisiBangunan;
use App\Enum\StatusLaporanKerusakan;
use App\Models\LaporanKerusakan;
use App\Models\Survei;
use Database\Seeders\BukuPanduanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BukuPanduanSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_membuat_data_panduan_yang_bisa_dijalankan_ulang(): void
    {
        $this->travelTo(Carbon::parse('2026-12-12 12:00:00', 'Asia/Jayapura'));
        $this->withoutVite();
        $diskLaporan = Storage::fake('public');
        $diskSurvei = Storage::fake('local');
        $laporanLama = LaporanKerusakan::simpanLaporan([
            'jenis_kerusakan' => 'bangunan_irigasi',
            'nama_pelapor' => 'Pelapor sebelum seeding',
            'nomor_telepon' => '000000000001',
            'nama_daerah_irigasi' => 'DI Sebelum Seeding',
            'keterangan' => 'Laporan yang sudah ada.',
            'lintang' => 0.75,
            'bujur' => 127.4,
        ], null, []);
        $surveiLama = Survei::factory()->create(['tipe_bangunan' => 'Bangunan sebelum seeding']);

        $this->seed(BukuPanduanSeeder::class);
        $laporanDemo = LaporanKerusakan::query()->whereKeyNot($laporanLama->id)->oldest('id')->firstOrFail();
        $surveiDemo = Survei::query()->whereKeyNot($surveiLama->id)->oldest('id')->firstOrFail();
        $namaPelapor = $laporanDemo->nama_pelapor;
        $tipeBangunan = $surveiDemo->tipe_bangunan;
        $panjangKerusakan = $laporanDemo->detailSaluran->panjang_kerusakan_meter;
        $laporanDemo->update(['nama_pelapor' => 'Pelapor demo yang diedit']);
        $laporanDemo->detailSaluran->update(['panjang_kerusakan_meter' => '99.99']);
        $surveiDemo->update(['tipe_bangunan' => 'Bangunan demo yang diedit']);

        $this->seed(BukuPanduanSeeder::class);

        $this->assertSame($namaPelapor, $laporanDemo->fresh()->nama_pelapor);
        $this->assertSame($panjangKerusakan, $laporanDemo->fresh()->detailSaluran->panjang_kerusakan_meter);
        $this->assertSame($tipeBangunan, $surveiDemo->fresh()->tipe_bangunan);
        $this->assertStringEndsWith(' (Demo)', $namaPelapor);
        $this->assertDatabaseCount('laporan_kerusakan', 4);
        $this->assertDatabaseCount('foto_laporan_kerusakan', 3);
        $this->assertDatabaseCount('survei', 4);
        $this->assertSame('Laporan yang sudah ada.', $laporanLama->fresh()->keterangan);
        $this->assertSame('Bangunan sebelum seeding', $surveiLama->fresh()->tipe_bangunan);

        $laporanContoh = LaporanKerusakan::query()->whereKeyNot($laporanLama->id)->with(['detailSaluran', 'foto'])->orderBy('id')->get();
        $this->assertSame(StatusLaporanKerusakan::cases(), $laporanContoh->pluck('status')->all());
        $this->assertSame(['LP-2026-0002', 'LP-2026-0003', 'LP-2026-0004'], $laporanContoh->pluck('nomor_pelaporan')->all());
        $this->assertNotNull($laporanContoh->first()->detailSaluran);
        $this->assertNull($laporanContoh->first()->tindak_lanjut);
        $this->assertNotEmpty($laporanContoh->last()->tindak_lanjut);

        foreach ($laporanContoh as $laporan) {
            $foto = $laporan->foto->sole();
            $diskLaporan->assertExists($foto->jalur_berkas);
            $this->assertNull($foto->lintang);
            $this->assertNull($foto->bujur);
            $this->get(route('home.respons-pelaporan', ['nomor_pelaporan' => $laporan->nomor_pelaporan]))
                ->assertOk()
                ->assertSee('Progres laporan');
        }

        $surveiContoh = Survei::query()->whereKeyNot($surveiLama->id)->orderBy('id')->get();
        $this->assertSame(
            [KondisiBangunan::RusakSedang, KondisiBangunan::RusakBerat, KondisiBangunan::Baik],
            $surveiContoh->pluck('kondisi_bangunan')->all(),
        );
        foreach ($surveiContoh as $survei) {
            $diskSurvei->assertExists($survei->jalur_berkas_foto);
        }
    }
}
