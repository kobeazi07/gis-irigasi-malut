<?php

namespace Tests\Feature;

use App\Enum\FungsiBangunan;
use App\Enum\JenisBangunan;
use App\Enum\KondisiBangunan;
use App\Http\Controllers\SurveiController;
use App\Models\ArcGISConnection;
use App\Models\Survei;
use App\Models\User;
use App\Services\ArcGIS\Survey123Service;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class SurveiTest extends TestCase
{
    use RefreshDatabase;

    public function test_route_survei_ditangani_controller_survei(): void
    {
        foreach (['survey.index', 'survey.create', 'survey.store', 'arcgis.test-survey123-token'] as $nama) {
            $this->assertSame(SurveiController::class, Route::getRoutes()->getByName($nama)->getControllerClass());
        }
    }

    public function test_titik_dan_lampiran_survei_memakai_token_arcgis_bersama(): void
    {
        config([
            'services.arcgis.portal' => 'https://portal.example.test',
            'services.arcgis.client_id' => 'klien-contoh',
            'services.arcgis.client_secret' => 'rahasia-contoh',
            'services.arcgis.survey123_feature_layer_url' => 'https://survei.example.test',
            'services.arcgis.gis_feature_layer_url' => 'https://peta.example.test',
        ]);

        $koneksiBersama = ArcGISConnection::query()->create([
            'username' => 'bioramagunanusantara',
            'access_token' => Crypt::encryptString('token-kedaluwarsa'),
            'refresh_token' => Crypt::encryptString('token-refresh-bersama'),
            'expires_at' => now()->subMinute(),
        ]);
        ArcGISConnection::query()->create([
            'username' => 'akun-lain',
            'access_token' => Crypt::encryptString('token-akun-lain'),
            'refresh_token' => Crypt::encryptString('token-refresh-lain'),
            'expires_at' => now()->addHour(),
        ]);

        Http::preventStrayRequests();
        Http::fake([
            'https://portal.example.test/sharing/rest/oauth2/token' => Http::response([
                'access_token' => 'token-bersama-baru',
                'expires_in' => 1800,
            ]),
            'https://survei.example.test/0/query?*' => Http::response([
                'features' => [['attributes' => ['OBJECTID' => 42], 'geometry' => ['x' => 127.25, 'y' => 0]]],
            ]),
            'https://survei.example.test/0/42/attachments?*' => Http::response([
                'attachmentInfos' => [['id' => 7, 'name' => 'pintu.jpg', 'contentType' => 'image/jpeg']],
            ]),
            'https://survei.example.test/0/42/attachments/7?*' => Http::response('isi-foto-contoh', 200, ['Content-Type' => 'image/jpeg']),
            'https://survei.example.test/0?*' => Http::response(['name' => 'Titik Survei']),
            'https://www.arcgis.com/sharing/rest/community/self?*' => Http::response(['username' => $koneksiBersama->username]),
            'https://peta.example.test/0/query?*' => Http::response([
                'features' => [['attributes' => ['OBJECTID' => 91]]],
            ]),
        ]);

        $this->getJson('/arcgis/features/survey-points')
            ->assertOk()
            ->assertJsonPath('features.0.attributes.OBJECTID', 42)
            ->assertJsonPath('features.0.geometry.y', 0);
        $this->getJson('/arcgis/features/survey-points/42/attachments')
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('attachments.0.url', url('/arcgis/features/survey-points/42/attachments/7/image'));
        $this->get('/arcgis/features/survey-points/42/attachments/7/image')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertContent('isi-foto-contoh');
        $this->getJson('/arcgis/features')
            ->assertOk()
            ->assertJsonPath('features.0.attributes.OBJECTID', 91);
        $this->actingAs(User::factory()->create())->getJson('/arcgis/test-survey123-token')
            ->assertOk()
            ->assertJsonPath('connection_id', $koneksiBersama->id)
            ->assertJsonPath('survey123_test.layer_name', 'Titik Survei');

        $this->assertSame('token-bersama-baru', Crypt::decryptString($koneksiBersama->fresh()->access_token));
        Http::assertSentCount(7);
        Http::assertSent(fn (Request $permintaan): bool => $permintaan->method() === 'POST'
            && $permintaan['refresh_token'] === 'token-refresh-bersama');
        Http::assertNotSent(fn (Request $permintaan): bool => $permintaan->method() === 'GET'
            && ! str_contains($permintaan->url(), 'token=token-bersama-baru'));
    }

    public function test_survei_tersimpan_dan_muncul_di_daftar(): void
    {
        $petugas = User::factory()->create();
        $this->actingAs($petugas);
        $this->withoutVite();
        Http::preventStrayRequests();
        $disk = Storage::fake('local');
        $foto = UploadedFile::fake()->image('pintu-air.jpg', 800, 600);
        $data = $this->dataSurvei();

        $this->post('/survey', [
            ...$data,
            'foto' => $foto,
        ])->assertRedirect('/survey')
            ->assertSessionHas('survei_draft_tersimpan', $data['client_uuid']);

        $survei = Survei::sole();
        $this->assertSame(JenisBangunan::BangunanIrigasi, $survei->jenis_bangunan);
        $this->assertSame(FungsiBangunan::Berfungsi, $survei->fungsi_bangunan);
        $this->assertSame(KondisiBangunan::RusakSedang, $survei->kondisi_bangunan);
        $this->assertSame('Pintu air', $survei->tipe_bangunan);
        $this->assertSame('2026-12-11', $survei->tanggal_survei->toDateString());
        $this->assertSame('0.000000', $survei->lintang);
        $this->assertSame('180.000000', $survei->bujur);
        $this->assertFalse(Schema::hasColumn('survei', 'jalur_berkas_tanda_tangan'));
        $disk->assertExists($survei->jalur_berkas_foto);
        $this->assertSame($foto->get(), $disk->get($survei->jalur_berkas_foto));
        Storage::fake('public')->assertDirectoryEmpty('/');

        $this->mock(Survey123Service::class)
            ->shouldReceive('getSurveys')
            ->once()
            ->andReturn(['features' => []]);

        $this->get('/survey')
            ->assertOk()
            ->assertSee('Pintu air')
            ->assertSeeHtml('href="'.route('survey.detail', $survei->id).'"')
            ->assertSeeHtml('data-survey-draft-tersimpan="'.$petugas->id.':'.$data['client_uuid'].'"')
            ->assertDontSee($survei->jalur_berkas_foto);
    }

    public function test_empat_foto_survei_tersimpan_dan_tampil_sesuai_kategori(): void
    {
        $this->actingAs(User::factory()->create())->withoutVite();
        $disk = Storage::fake('local');
        $foto = [
            'foto' => UploadedFile::fake()->image('kondisi.jpg', 800, 600),
            'dokumentasi_bangunan_utama' => UploadedFile::fake()->image('bangunan-utama.png', 800, 480),
            'dokumentasi_bangunan_irigasi' => UploadedFile::fake()->image('irigasi.jpg', 640, 480),
            'dokumentasi_bangunan_irigasi_sisi_lain' => UploadedFile::fake()->image('irigasi-sisi-lain.png', 640, 360),
        ];
        $label = [
            'Foto Kondisi Bangunan',
            'Dokumentasi Bangunan Utama (Foto dari sisi berbeda)',
            'Dokumentasi Bangunan Irigasi',
            'Dokumentasi Bangunan Irigasi (Foto dari sisi berbeda)',
        ];

        $form = $this->get('/survey/create')->assertOk()->assertSeeInOrder($label);
        $dokumen = new DOMDocument;
        $dokumen->loadHTML($form->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($dokumen);
        foreach (array_keys($foto) as $field) {
            $this->assertSame(1.0, $xpath->evaluate('count(//input[@type="file" and @name="'.$field.'" and @required])'));
        }

        $this->post('/survey', [...$this->dataSurvei(), ...$foto])->assertRedirect('/survey');

        $survei = Survei::sole();
        $detail = $this->get(route('survey.detail', $survei->id))->assertOk()->assertSeeInOrder($label);
        foreach ($foto as $field => $berkas) {
            $jalur = $survei->getAttribute('jalur_berkas_'.$field);
            $disk->assertExists($jalur);
            $this->assertSame($berkas->get(), $disk->get($jalur));

            $url = route('survey.foto', ['survei' => $survei, 'kategori' => $field]);
            $detail->assertSeeHtml('src="'.$url.'"')->assertDontSee($jalur);
            $this->get($url)->assertOk()->assertStreamedContent($berkas->get());
        }
    }

    public function test_server_menerima_survei_tanpa_foto(): void
    {
        $this->actingAs(User::factory()->create());
        $disk = Storage::fake('local');
        $data = $this->dataSurvei();

        $this->postJson('/survey', $data)->assertCreated();

        $this->assertDatabaseHas('survei', [
            'client_uuid' => $data['client_uuid'],
            'jalur_berkas_foto' => null,
            'jalur_berkas_dokumentasi_bangunan_utama' => null,
            'jalur_berkas_dokumentasi_bangunan_irigasi' => null,
            'jalur_berkas_dokumentasi_bangunan_irigasi_sisi_lain' => null,
        ]);
        $disk->assertDirectoryEmpty('/');
    }

    public function test_sinkronisasi_ulang_uuid_survei_mempertahankan_foto_awal(): void
    {
        $this->actingAs(User::factory()->create());
        $disk = Storage::fake('local');
        $data = $this->dataSurvei();

        $response = $this->post('/survey', [
            ...$data,
            'foto' => UploadedFile::fake()->image('foto-awal.jpg'),
        ], ['Accept' => 'application/json'])->assertCreated()
            ->assertJsonPath('duplicate', false);

        $survei = Survei::query()->sole();
        $disk->assertExists($survei->jalur_berkas_foto);

        $this->post('/survey', [
            ...$data,
            'foto' => UploadedFile::fake()->image('foto-ulangan.png'),
        ], ['Accept' => 'application/json'])->assertOk()
            ->assertJsonPath('duplicate', true)
            ->assertJsonPath('data.id', $response->json('data.id'));

        $this->assertDatabaseCount('survei', 1);
        $this->assertSame([$survei->jalur_berkas_foto], $disk->allFiles());
        $this->get(route('survey.foto', ['survei' => $survei, 'kategori' => 'foto']))->assertOk();
        $this->get(route('survey.foto', ['survei' => $survei, 'kategori' => 'dokumentasi_bangunan_utama']))->assertNotFound();
    }

    public function test_data_dan_foto_survei_divalidasi_di_backend(): void
    {
        $this->actingAs(User::factory()->create());
        $disk = Storage::fake('local');
        $teks = UploadedFile::fake()->createWithContent('bukan-foto.jpg', 'berkas teks');
        $bukanFoto = new UploadedFile($teks->getPathname(), 'bukan-foto.jpg', 'image/jpeg', UPLOAD_ERR_OK, true);

        $this->post('/survey', [
            ...$this->dataSurvei(),
            'jenis_bangunan' => 'Bangunan Irigasi',
            'fungsi_bangunan' => 'kosong',
            'kondisi_bangunan' => 'baru',
            'tipe_bangunan' => '   ',
            'tanggal_survei' => '2026-02-30',
            'lintang' => '-90.000001',
            'bujur' => '180.000001',
            'foto' => $bukanFoto,
        ])->assertRedirect('/survey/create')
            ->assertSessionHasErrors(['jenis_bangunan', 'fungsi_bangunan', 'kondisi_bangunan', 'tipe_bangunan', 'tanggal_survei', 'lintang', 'bujur', 'foto'])
            ->assertSessionHasInput('bujur', '180.000001');

        $this->post('/survey', [
            ...$this->dataSurvei(),
            'foto' => [UploadedFile::fake()->image('satu.jpg'), UploadedFile::fake()->image('dua.jpg')],
        ])->assertSessionHasErrors('foto');

        $this->post('/survey', [
            ...$this->dataSurvei(),
            'foto' => UploadedFile::fake()->image('kondisi.jpg'),
            'dokumentasi_bangunan_utama' => UploadedFile::fake()->image('terlalu-besar.png')->size(10241),
            'dokumentasi_bangunan_irigasi' => $bukanFoto,
            'dokumentasi_bangunan_irigasi_sisi_lain' => [UploadedFile::fake()->image('irigasi.jpg')],
        ])->assertSessionHasErrors([
            'dokumentasi_bangunan_utama',
            'dokumentasi_bangunan_irigasi',
            'dokumentasi_bangunan_irigasi_sisi_lain',
        ]);

        $this->assertDatabaseCount('survei', 0);
        $disk->assertDirectoryEmpty('/');
    }

    public function test_foto_survei_dibersihkan_jika_insert_gagal(): void
    {
        $this->actingAs(User::factory()->create());
        $disk = Storage::fake('local');
        $koneksi = (new Survei)->getConnection();
        $koneksi->beforeExecuting(function (string $sql): void {
            if (str_starts_with($sql, 'insert into "survei"')) {
                throw new RuntimeException('Simulasi insert gagal.');
            }
        });

        $this->post('/survey', [
            ...$this->dataSurvei(),
            'foto' => UploadedFile::fake()->image('pintu-air.png', 800, 600),
            'dokumentasi_bangunan_utama' => UploadedFile::fake()->image('bangunan-utama.jpg'),
            'dokumentasi_bangunan_irigasi' => UploadedFile::fake()->image('irigasi.jpg'),
            'dokumentasi_bangunan_irigasi_sisi_lain' => UploadedFile::fake()->image('irigasi-sisi-lain.jpg'),
        ])->assertRedirect('/survey/create')
            ->assertSessionHasInput('tipe_bangunan', 'Pintu air')
            ->assertSessionHas('error')
            ->assertSessionMissing('survei_terkirim');

        $this->assertDatabaseCount('survei', 0);
        $disk->assertDirectoryEmpty('/');
    }

    public function test_daftar_menampilkan_survei_lokal_dan_riwayat_arcgis(): void
    {
        $this->actingAs(User::factory()->create());
        $this->withoutVite();
        Http::preventStrayRequests();
        Survei::factory()->create([
            'jenis_bangunan' => 'bangunan_utama',
            'tipe_bangunan' => 'Pintu air lokal',
            'fungsi_bangunan' => 'tidak_berfungsi',
            'kondisi_bangunan' => 'rusak_berat',
            'tanggal_survei' => '2026-12-11',
            'lintang' => '-0.123456',
            'bujur' => '127.250001',
        ]);

        $this->mock(Survey123Service::class)
            ->shouldReceive('getSurveys')
            ->once()
            ->andReturn(['features' => [[
                'attributes' => [
                    'objectid' => 42,
                    'jenis_bangunan' => 'Bangunan Irigasi',
                    'tipe_bangunan' => 'Pintu inspeksi',
                    'fungsi_bangunan' => 'Berfungsi',
                    'kondisi_bangunan' => 'Rusak Sedang',
                    'tanggal_survei' => 1795737600000,
                ],
                'geometry' => ['x' => 127.3942, 'y' => 0],
            ]]]);

        $this->get('/survey')
            ->assertOk()
            ->assertViewIs('dashboard.pages.survey.index')
            ->assertSeeHtml('data-survey-table')
            ->assertSeeInOrder(['Survei 1', 'Bangunan Utama', 'Pintu air lokal', 'Tidak Berfungsi', 'Rusak Berat', '11-12-2026', '-0.123456, 127.250001'])
            ->assertSeeInOrder(['ArcGIS 42', 'Bangunan Irigasi', 'Pintu inspeksi', 'Berfungsi', 'Rusak Sedang', '0, 127.3942'])
            ->assertSeeHtml('href="'.url('/survey/create').'"')
            ->assertDontSee('Data contoh')
            ->assertDontSeeHtml('id="survey-photo-dialog"')
            ->assertDontSee('/dashboard/survey-static/42');
    }

    public function test_daftar_tetap_memuat_survei_lokal_saat_arcgis_gagal(): void
    {
        $this->actingAs(User::factory()->create());
        $this->withoutVite();
        Survei::factory()->create(['tipe_bangunan' => 'Pintu lokal tanpa koneksi ArcGIS']);

        $this->mock(Survey123Service::class)
            ->shouldReceive('getSurveys')
            ->once()
            ->andThrow(new RuntimeException('ArcGIS sedang tidak tersedia.'));

        $this->get('/survey')
            ->assertOk()
            ->assertSee('Riwayat survei ArcGIS belum dapat dimuat.')
            ->assertSee('Pintu lokal tanpa koneksi ArcGIS');
    }

    public function test_pembersihan_berkas_lama_hanya_menghapus_direktori_tanda_tangan(): void
    {
        $disk = Storage::fake('local');
        $disk->put('tanda-tangan-survei/tanda-tangan-lama.png', 'tanda tangan pengujian');
        $disk->put('foto-survei/foto-bangunan.jpg', 'foto bangunan');
        $migration = require database_path('migrations/2026_12_12_000003_delete_legacy_survey_signature_files.php');
        $this->app->instance('env', 'local');

        try {
            $migration->up();
            $migration->up();
        } finally {
            $this->app->instance('env', 'testing');
        }

        $disk->assertMissing('tanda-tangan-survei/tanda-tangan-lama.png');
        $disk->assertExists('foto-survei/foto-bangunan.jpg');
    }

    public function test_migrasi_foto_mempertahankan_data_survei_lama(): void
    {
        $migration = require database_path('migrations/2026_12_12_000001_replace_survey_signature_with_photo.php');
        $migration->down();
        $id = DB::table('survei')->insertGetId([
            ...$this->dataSurvei(),
            'jalur_berkas_tanda_tangan' => 'tanda-tangan-survei/tanda-tangan-lama.png',
        ]);

        $migration->up();

        $this->assertDatabaseHas('survei', [
            'id' => $id,
            'tipe_bangunan' => 'Pintu air',
            'jalur_berkas_foto' => null,
        ]);
        $this->assertFalse(Schema::hasColumn('survei', 'jalur_berkas_tanda_tangan'));
    }

    public function test_migrasi_tanda_tangan_melewati_tabel_yang_sudah_memakai_foto(): void
    {
        $migration = require database_path('migrations/2026_12_12_014434_make_jalur_berkas_tanda_tangan_nullable_on_survei_table.php');
        $this->assertFalse(Schema::hasColumn('survei', 'jalur_berkas_tanda_tangan'));

        $queries = DB::connection()->pretend(function () use ($migration): void {
            $migration->up();
            $migration->down();
        });

        $this->assertDoesNotMatchRegularExpression('/\b(?:alter|create|drop) table\b/i', implode("\n", array_column($queries, 'query')));
    }

    /** @return array<string, string> */
    private function dataSurvei(): array
    {
        return [
            'client_uuid' => (string) Str::uuid(),
            'jenis_bangunan' => 'bangunan_irigasi',
            'tipe_bangunan' => 'Pintu air',
            'fungsi_bangunan' => 'berfungsi',
            'kondisi_bangunan' => 'rusak_sedang',
            'tanggal_survei' => '2026-12-11',
            'lintang' => '0',
            'bujur' => '180',
        ];
    }
}
