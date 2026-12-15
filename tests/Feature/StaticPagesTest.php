<?php

namespace Tests\Feature;

use App\Models\User;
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
            'report response' => ['/respons-pelaporan', 'frontend.pages.respons-pelaporan'],
            'guest map' => ['/peta', 'frontend.pages.peta'],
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

    public function test_login_menampilkan_form_username_dan_kata_sandi(): void
    {
        $this->withoutVite();

        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke WebGIS')
            ->assertSee('Gunakan username dan kata sandi akun Anda.')
            ->assertSee('Ingat saya')
            ->assertSeeHtml('<form method="post" action="'.url('/login').'"')
            ->assertSeeHtml('name="username"')
            ->assertSeeHtml('placeholder="Masukkan username"')
            ->assertSeeHtml('name="password"')
            ->assertSeeHtml('placeholder="Masukkan kata sandi"')
            ->assertSeeHtml('type="checkbox" name="remember"')
            ->assertSeeHtml('name="_token"')
            ->assertSeeHtml('type="submit"')
            ->assertDontSee('Masuk dengan ArcGIS')
            ->assertDontSee('Lupa kata sandi?');
    }

    public function test_production_survey_form_posts_to_the_survey_resource(): void
    {
        $this->withoutVite();

        $this->actingAs(User::factory()->make())->get('/survey/create')
            ->assertOk()
            ->assertViewIs('dashboard.pages.survey.tambah')
            ->assertSee('Tambah Survei')
            ->assertSee('Foto bangunan')
            ->assertSeeHtml('name="foto"')
            ->assertSee('Ambil lokasi GPS')
            ->assertSeeHtml('data-survey-gps-label')
            ->assertSeeHtml('data-survey-gps-status')
            ->assertDontSee('Tanda tangan petugas')
            ->assertSeeHtml('href="'.url('/survey').'"')
            ->assertSeeHtml('<form method="post" action="'.url('/survey').'"')
            ->assertSeeHtml('enctype="multipart/form-data"')
            ->assertSeeHtml('name="_token"')
            ->assertSeeHtml('value="bangunan_irigasi"')
            ->assertDontSee('Penyimpanan survei belum tersedia.')
            ->assertDontSee('/storesurvey')
            ->assertDontSee('Survei berhasil dikirim');
    }

    public function test_dashboard_preview_keeps_the_irrigation_summary_and_table(): void
    {
        $this->withoutVite();

        $this->actingAs(User::factory()->make())->get(route('dashboard.overview'))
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

        $this->actingAs(User::factory()->make())->get('/dashboard')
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
