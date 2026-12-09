<?php

namespace Tests\Feature;

use App\Services\ArcGIS\Survey123Service;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StaticPagesTest extends TestCase
{
    #[DataProvider('staticPages')]
    public function test_static_pages_render_without_a_session_or_database_queries(string $route, string $view): void
    {
        config(['session.driver' => 'database']);
        Http::preventStrayRequests();
        $this->expectsDatabaseQueryCount(0);
        $this->withoutVite();

        $this->get($route)
            ->assertOk()
            ->assertViewIs($view)
            ->assertCookieMissing(config('session.cookie'));
    }

    public static function staticPages(): array
    {
        return [
            'damage report' => ['/pelaporan-kerusakan', 'frontend.pages.pelaporan-kerusakan'],
            'report response' => ['/respons-pelaporan', 'frontend.pages.respons-pelaporan'],
            'login' => ['/login', 'frontend.pages.login'],
            'guest map' => ['/peta', 'frontend.pages.peta'],
            'dashboard overview' => ['/dashboard/ringkasan', 'dashboard-static.index'],
        ];
    }

    public function test_obsolete_static_routes_are_removed(): void
    {
        $this->withoutVite();

        foreach ([
            '/home-static',
            '/login-static',
            '/pelaporan-kerusakan-static',
            '/respons-pelaporan-static',
            '/dashboard/ringkasan-static',
            '/dashboard/dasher-kit-static',
            '/dashboard/survey-static',
            '/dashboard/tambah-survey-static',
            '/dashboard/survey-static/104',
        ] as $path) {
            $this->get($path)->assertNotFound();
        }
    }

    public function test_login_links_directly_to_the_dashboard(): void
    {
        $this->withoutVite();

        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke WebGIS')
            ->assertSeeHtml('<a href="'.route('HalamanDashboard').'"')
            ->assertDontSeeHtml('type="submit"');
    }

    public function test_production_survey_uses_the_dasher_list_with_existing_data(): void
    {
        $this->withoutVite();
        Http::preventStrayRequests();

        $this->mock(Survey123Service::class)
            ->shouldReceive('getSurveys')
            ->once()
            ->andReturn(['features' => [
                [
                    'attributes' => [
                        'objectid' => 42,
                        'jenis_bangunan' => 'Bangunan Irigasi',
                        'tipe_bangunan' => 'Pintu inspeksi',
                        'fungsi_bangunan' => 'Berfungsi',
                        'kondisi_bangunan' => 'Rusak Sedang',
                        'tanggal_survei' => 1795737600000,
                    ],
                    'geometry' => ['x' => 127.3942, 'y' => 0],
                ],
            ]]);

        $this->get(route('HalamanISurvey'))
            ->assertOk()
            ->assertViewIs('dashboard.pages.survey.index')
            ->assertSeeHtml('data-survey-table')
            ->assertSeeInOrder(['42', 'Bangunan Irigasi', 'Pintu inspeksi', 'Berfungsi', 'Rusak Sedang', '0, 127.3942'])
            ->assertSeeHtml('href="'.route('HalamanTambahSurvey').'"')
            ->assertDontSee('Data contoh')
            ->assertDontSeeHtml('id="survey-photo-dialog"')
            ->assertDontSee('/dashboard/survey-static/42');
    }

    public function test_production_survey_form_uses_the_new_layout_without_submission(): void
    {
        $this->withoutVite();

        $this->get(route('HalamanTambahSurvey'))
            ->assertOk()
            ->assertViewIs('dashboard.pages.survey.tambah')
            ->assertSee('Tambah Survei')
            ->assertSee('Penyimpanan survei belum tersedia.')
            ->assertSee('Tanda tangan petugas')
            ->assertSeeHtml('href="'.route('HalamanISurvey').'"')
            ->assertDontSeeHtml('<form method="post"')
            ->assertDontSee('/storesurvey')
            ->assertDontSee('Survei berhasil dikirim');
    }

    public function test_dashboard_preview_keeps_the_irrigation_summary_and_table(): void
    {
        $this->withoutVite();

        $this->get(route('dashboard.overview'))
            ->assertOk()
            ->assertSeeInOrder([
                'Dashboard Data Irigasi',
                'Luas Baku',
                'Luas Potensial',
                'Luas Fungsional',
                'Jumlah Daerah Irigasi',
                'Jumlah Aset Irigasi',
                'Cakupan Data',
                'Status P3A per Daerah Irigasi',
                'Ringkasan Data per Daerah Irigasi',
                'No</th>',
                'Nama Daerah Irigasi',
                'Luas Fungsional',
                'Jumlah Aset',
                'Status P3A',
            ], escape: false)
            ->assertSee('Belum ada notifikasi');
    }

    public function test_dashboard_keeps_rendering_the_production_view(): void
    {
        config([
            'session.driver' => 'array',
            'services.arcgis.feature_layer_url' => 'https://example.invalid/features',
        ]);
        Http::preventStrayRequests();

        $this->get('/dashboard')
            ->assertOk()
            ->assertViewIs('dashboard.pages.dashboard');
    }

    public function test_root_renders_the_new_home_with_guest_navigation(): void
    {
        $this->withoutVite();

        $this->get(route('home'))
            ->assertOk()
            ->assertViewIs('frontend.pages.home')
            ->assertSee('WebGIS Daerah Irigasi')
            ->assertSee('Dinas Pekerjaan Umum dan Penataan Ruang Provinsi Maluku Utara')
            ->assertSeeHtml('href="'.route('home.peta').'"')
            ->assertSeeHtml('href="'.route('home.login').'"')
            ->assertSeeHtml('href="'.route('home.pelaporan-kerusakan').'"')
            ->assertSeeHtml('href="'.route('home.respons-pelaporan').'"')
            ->assertDontSee('/home-static');
    }
}
