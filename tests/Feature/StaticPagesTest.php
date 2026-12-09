<?php

namespace Tests\Feature;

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
            'home' => ['/home-static', 'home-static.index'],
            'damage report' => ['/pelaporan-kerusakan-static', 'home-static.pelaporan-kerusakan'],
            'report response' => ['/respons-pelaporan-static', 'home-static.respons-pelaporan'],
            'login' => ['/login-static', 'home-static.login'],
            'dashboard overview' => ['/dashboard/ringkasan-static', 'dashboard-static.index'],
            'survey list' => ['/dashboard/survey-static', 'dashboard-static.survey.index'],
            'survey form' => ['/dashboard/tambah-survey-static', 'dashboard-static.survey.create'],
            'survey detail' => ['/dashboard/survey-static/104', 'dashboard-static.survey.show'],
        ];
    }

    public function test_survey_preview_links_the_figure_examples_and_exposes_photo_actions(): void
    {
        $this->withoutVite();

        $this->get('/dashboard/survey-static')
            ->assertOk()
            ->assertSeeInOrder([
                'No', 'Object ID', 'Jenis Bangunan', 'Tipe Bangunan',
                'Fungsi', 'Kondisi', 'Tanggal Survei', 'Koordinat', 'Aksi',
            ])
            ->assertSeeInOrder(['Pintu air', 'Bendung', 'Bangunan bagi'])
            ->assertSee('Ambil foto untuk Pintu air (Object ID 104)')
            ->assertSeeHtml('capture="environment"')
            ->assertSeeHtml('/dashboard/survey-static/104');

        $this->get('/dashboard/survey-static/103')
            ->assertOk()
            ->assertSeeInOrder(['Bendung', 'Rusak Ringan', '103', 'Bangunan Utama', '0.7293', '127.4781'])
            ->assertDontSee('Bangunan bagi');

        $this->get('/dashboard/tambah-survey-static')
            ->assertOk()
            ->assertSee('Tanda tangan petugas')
            ->assertSee('Ambil lokasi GPS')
            ->assertSee('Kirim survei')
            ->assertSee('Object ID contoh')
            ->assertDontSee('/storesurvey');

        $this->get('/dashboard/survey-static/105')->assertNotFound();
    }

    public function test_dashboard_preview_keeps_the_irrigation_summary_and_table(): void
    {
        $this->withoutVite();

        $this->get(route('dashboard-static.overview'))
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

    public function test_root_keeps_rendering_the_original_home_view(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewIs('frontend.pages.home');
    }
}
