<?php

namespace Tests\Feature;

use App\Enum\JenisKerusakan;
use App\Enum\StatusLaporanKerusakan;
use App\Models\LaporanKerusakan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PelaporanKerusakanTest extends TestCase
{
    use RefreshDatabase;

    public function test_form_pelaporan_menampilkan_unggahan_dan_kamera(): void
    {
        $this->withoutVite();

        $this->get('/pelaporan-kerusakan')
            ->assertOk()
            ->assertViewIs('frontend.pages.pelaporan-kerusakan')
            ->assertSeeHtml('enctype="multipart/form-data"')
            ->assertSeeHtml('capture="environment"')
            ->assertSeeHtml('name="_token"');
    }

    public function test_laporan_menyimpan_detail_dan_koordinat_foto_dari_exif(): void
    {
        $disk = Storage::fake('local');
        $this->travelTo(Carbon::parse('2026-12-31 14:59:00', 'UTC'));

        $this->post('/pelaporan-kerusakan', $this->dataLaporan([$this->fotoDenganGps()]))
            ->assertRedirect('/pelaporan-kerusakan')
            ->assertSessionHas('nomor_pelaporan', 'LP-2026-0001');

        $laporan = LaporanKerusakan::sole();
        $this->assertSame(JenisKerusakan::Saluran, $laporan->jenis_kerusakan);
        $this->assertSame(StatusLaporanKerusakan::Diterima, $laporan->status);
        $this->assertSame('12.50', $laporan->detailSaluran->panjang_kerusakan_meter);
        $this->assertSame('0.00', $laporan->detailSaluran->a1_cm);
        $this->assertNull($laporan->detailSaluran->b1_cm);

        $foto = $laporan->foto()->sole();
        $this->assertSame('-1.500000', $foto->lintang);
        $this->assertSame('127.250000', $foto->bujur);
        $disk->assertExists($foto->jalur_berkas);
    }

    public function test_pengiriman_menampilkan_konfirmasi_dan_tautan_status_laporan(): void
    {
        Storage::fake('local');
        $this->withoutVite();
        $this->travelTo(Carbon::parse('2026-12-31 15:00:00', 'UTC'));
        $nomor = 'LP-2027-0001';
        $tautanStatus = route('home.respons-pelaporan', ['nomor_pelaporan' => $nomor]);

        $this->post('/pelaporan-kerusakan', $this->dataLaporan([$this->fotoDenganGps()]))
            ->assertRedirect('/pelaporan-kerusakan');

        $this->get('/pelaporan-kerusakan')
            ->assertOk()
            ->assertSeeInOrder(['Laporan terkirim', 'Nomor pelaporan', $nomor, '1 Januari 2027', 'Lihat Status Laporan', 'Salin Nomor'])
            ->assertSeeHtml('href="'.$tautanStatus.'"')
            ->assertDontSeeHtml('data-pelaporan-kerusakan');

        $tampilan = $this->get($tautanStatus)
            ->assertOk()
            ->assertSeeInOrder(['Progres Laporan Kerusakan', 'Progres laporan', $nomor, '1 Januari 2027', 'Laporan Diterima', 'Laporan Diproses', 'Menunggu peninjauan', 'Umpan Balik Laporan', 'Belum ada umpan balik'])
            ->assertDontSee('081234567890');
        $this->assertMatchesRegularExpression('/data-tahap="1"\s+aria-current="step"/', $tampilan->getContent());
    }

    public function test_progres_laporan_memakai_status_tindak_lanjut_dan_detail_tersimpan(): void
    {
        $this->withoutVite();
        $laporan = LaporanKerusakan::query()->create([
            'nomor_pelaporan' => 'LP-2026-0067',
            'jenis_kerusakan' => JenisKerusakan::Saluran,
            'nama_pelapor' => 'Nama pelapor contoh',
            'nomor_telepon' => '081234567890',
            'lokasi' => 'Desa Fidi Jaya',
            'nama_daerah_irigasi' => 'Weda',
            'keterangan' => 'Pasangan dinding retak.',
            'status' => StatusLaporanKerusakan::Diproses,
            'tindak_lanjut' => 'Petugas menjadwalkan peninjauan.',
        ]);
        $parameter = ['nomor_pelaporan' => $laporan->nomor_pelaporan];

        $tampilan = $this->get(route('home.respons-pelaporan', $parameter))
            ->assertOk()
            ->assertSee('Sedang ditinjau')
            ->assertSee('Petugas menjadwalkan peninjauan.')
            ->assertDontSee('Belum ada umpan balik');
        $this->assertMatchesRegularExpression('/data-tahap="2"\s+aria-current="step"/', $tampilan->getContent());

        $this->get(route('home.respons-pelaporan', $parameter + ['tab' => 'detail']))
            ->assertOk()
            ->assertSeeInOrder(['Jenis kerusakan', 'Saluran', 'Lokasi', 'Desa Fidi Jaya', 'Daerah irigasi', 'Weda', 'Keterangan', 'Pasangan dinding retak.'])
            ->assertDontSee('Nama pelapor contoh')
            ->assertDontSee('081234567890');

        $laporan->update(['status' => StatusLaporanKerusakan::Selesai]);
        $tampilan = $this->get(route('home.respons-pelaporan', $parameter))->assertOk();
        $this->assertMatchesRegularExpression('/data-tahap="3"\s+aria-current="step"/', $tampilan->getContent());
    }

    public function test_nomor_tidak_ditemukan_menampilkan_pesan_dan_aksi_coba_lagi(): void
    {
        $this->withoutVite();

        $this->get('/respons-pelaporan?nomor_pelaporan=LP-2026-9999')
            ->assertOk()
            ->assertSeeInOrder(['Nomor pelaporan tidak ditemukan', 'Coba Lagi'])
            ->assertDontSee('Progres Laporan Kerusakan');
    }

    public function test_nomor_pelaporan_berurutan_dan_dimulai_lagi_saat_tahun_wit_berganti(): void
    {
        Storage::fake('local');
        $this->travelTo(Carbon::parse('2026-12-31 14:59:00', 'UTC'));

        $this->post('/pelaporan-kerusakan', $this->dataLaporan([$this->fotoDenganGps()]))
            ->assertSessionHas('nomor_pelaporan', 'LP-2026-0001');
        $this->post('/pelaporan-kerusakan', $this->dataLaporan([$this->fotoDenganGps()]))
            ->assertSessionHas('nomor_pelaporan', 'LP-2026-0002');

        $this->travelTo(Carbon::parse('2026-12-31 15:00:00', 'UTC'));
        $this->post('/pelaporan-kerusakan', $this->dataLaporan([$this->fotoDenganGps()]))
            ->assertSessionHas('nomor_pelaporan', 'LP-2027-0001');

        $this->assertDatabaseCount('laporan_kerusakan', 3);
    }

    public function test_foto_tanpa_gps_atau_gps_tidak_valid_ditolak_tanpa_menyimpan_laporan(): void
    {
        $disk = Storage::fake('local');

        $this->from('/pelaporan-kerusakan')->post('/pelaporan-kerusakan', $this->dataLaporan([
            $this->fotoDenganGps(),
            UploadedFile::fake()->image('tanpa-gps.jpg'),
            $this->fotoDenganGps(bujur: 181),
        ]))->assertRedirect('/pelaporan-kerusakan')
            ->assertSessionHasErrors(['foto.1', 'foto.2']);

        $kesalahan = session('errors')->getBag('default');
        $this->assertStringContainsString('berkas asli dari komputer', $kesalahan->first('foto.1'));
        $this->assertStringContainsString('Koordinat GPS foto 3 tidak valid', $kesalahan->first('foto.2'));

        $this->assertDatabaseCount('laporan_kerusakan', 0);
        $this->assertDatabaseCount('foto_laporan_kerusakan', 0);
        $this->assertDatabaseCount('urutan_pelaporan_tahunan', 0);
        $this->assertSame([], $disk->allFiles());
    }

    public function test_batas_unggah_php_menghasilkan_pesan_yang_jelas(): void
    {
        $fotoLanskap = $this->fotoDenganGps();
        $fotoDitolak = new UploadedFile($fotoLanskap->getPathname(), 'lanskap.jpg', 'image/jpeg', UPLOAD_ERR_INI_SIZE, true);

        $this->from('/pelaporan-kerusakan')->post('/pelaporan-kerusakan', $this->dataLaporan([$fotoDitolak]))
            ->assertRedirect('/pelaporan-kerusakan')
            ->assertSessionHasErrors('foto.0');

        $this->assertStringContainsString('melebihi batas unggah server', session('errors')->first('foto.0'));
        $this->assertDatabaseCount('laporan_kerusakan', 0);
    }

    public function test_orientasi_lanskap_mengikuti_rotasi_exif(): void
    {
        Storage::fake('local');

        $this->from('/pelaporan-kerusakan')->post('/pelaporan-kerusakan', $this->dataLaporan([
            $this->fotoDenganGps(orientasi: 6),
        ]))->assertRedirect('/pelaporan-kerusakan')
            ->assertSessionHasErrors('foto.0');
        $this->assertStringContainsString('posisi lanskap', session('errors')->first('foto.0'));
        $this->assertDatabaseCount('laporan_kerusakan', 0);

        $this->post('/pelaporan-kerusakan', $this->dataLaporan([
            $this->fotoDenganGps(lebar: 8, tinggi: 12, orientasi: 6),
        ]))->assertRedirect('/pelaporan-kerusakan')
            ->assertSessionHas('nomor_pelaporan');
        $this->assertDatabaseCount('laporan_kerusakan', 1);
    }

    /**
     * @param  list<UploadedFile>  $foto
     * @return array<string, mixed>
     */
    private function dataLaporan(array $foto): array
    {
        return [
            'jenis_kerusakan' => 'saluran',
            'nama_pelapor' => 'Nur',
            'nomor_telepon' => '081234567890',
            'nama_daerah_irigasi' => 'Weda',
            'keterangan' => 'Dinding saluran retak.',
            'detail_saluran' => ['panjang_kerusakan_meter' => '12.50', 'a1_cm' => '0'],
            'foto' => $foto,
        ];
    }

    private function fotoDenganGps(int $bujur = 127, int $lebar = 12, int $tinggi = 8, int $orientasi = 1): UploadedFile
    {
        // IFD0 starts at byte 8, the GPS IFD at byte 38, and the coordinate arrays at bytes 92 and 116.
        $tiff = pack('vvV', 0x4949, 42, 8)
            .pack('v', 2).pack('vvVV', 0x0112, 3, 1, $orientasi).pack('vvVV', 0x8825, 4, 1, 38).pack('V', 0)
            .pack('v', 4)
            .pack('vvVV', 1, 2, 2, ord('S')).pack('vvVV', 2, 5, 3, 92)
            .pack('vvVV', 3, 2, 2, ord('E')).pack('vvVV', 4, 5, 3, 116)
            .pack('V', 0)
            .pack('V*', 1, 1, 30, 1, 0, 1, $bujur, 1, 15, 1, 0, 1);
        $exif = "Exif\0\0".$tiff;
        $gambarAsli = UploadedFile::fake()->image('foto.jpg', $lebar, $tinggi);
        $gambar = file_get_contents($gambarAsli->getPathname());

        return UploadedFile::fake()->createWithContent(
            'foto.jpg',
            substr($gambar, 0, 2)."\xFF\xE1".pack('n', strlen($exif) + 2).$exif.substr($gambar, 2),
        );
    }
}
