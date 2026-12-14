<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_masuk_dengan_username_dan_kembali_ke_halaman_tujuan(): void
    {
        $user = User::factory()->create([
            'username' => 'petugas-irigasi',
            'password' => 'kata sandi petugas',
        ]);

        $this->get('/dashboard/ringkasan')->assertRedirect('/login');
        $this->post('/login', [
            'username' => '  Petugas-Irigasi  ',
            'password' => 'kata sandi petugas',
        ])->assertRedirect('/dashboard/ringkasan')
            ->assertCookieMissing(Auth::guard('web')->getRecallerName());

        $this->assertAuthenticatedAs($user);
        $this->get('/login')->assertRedirect('/dashboard');
    }

    public function test_ingat_saya_membuat_cookie_yang_dihapus_saat_keluar(): void
    {
        $user = User::factory()->create(['username' => 'petugas']);
        $cookieName = Auth::guard('web')->getRecallerName();

        $response = $this->post('/login', [
            'username' => $user->username,
            'password' => 'password',
            'remember' => '1',
        ])->assertRedirect('/dashboard')->assertCookie($cookieName);

        $this->withCookie($cookieName, $response->getCookie($cookieName)->getValue())
            ->post('/logout')
            ->assertRedirect('/')
            ->assertCookieExpired($cookieName);
    }

    public function test_kegagalan_login_tidak_mengungkap_username_terdaftar(): void
    {
        $user = User::factory()->create(['username' => 'petugas']);

        $incorrectPassword = $this->postJson('/login', [
            'username' => $user->username,
            'password' => 'kata sandi salah',
        ])->assertUnprocessable()->assertJsonValidationErrors('username');

        foreach (['nama-tidak-terdaftar', $user->email] as $username) {
            $this->postJson('/login', [
                'username' => $username,
                'password' => 'password',
            ])->assertUnprocessable()->assertJsonPath('errors.username', $incorrectPassword->json('errors.username'));
        }

        $this->assertGuest();
    }

    public function test_login_membatasi_percobaan_gagal_meski_huruf_username_berubah(): void
    {
        User::factory()->create(['username' => 'petugas']);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/login', [
                'username' => 'Petugas',
                'password' => 'kata sandi salah',
            ])->assertUnprocessable();
        }

        $this->postJson('/login', [
            'username' => 'PETUGAS',
            'password' => 'password',
        ])->assertTooManyRequests();

        $this->assertGuest();
    }

    public function test_login_menolak_karakter_di_luar_format_username_petugas(): void
    {
        User::factory()->create(['username' => 'pétugas']);

        $this->postJson('/login', [
            'username' => 'pétugas',
            'password' => 'password',
        ])->assertUnprocessable()->assertJsonValidationErrors('username');

        $this->assertGuest();
    }

    public function test_form_login_dapat_dibuka_kembali_saat_format_input_username_salah(): void
    {
        $this->withoutVite();
        $this->from('/login')->post('/login', [
            'username' => ['petugas'],
            'password' => 'password',
        ])->assertRedirect('/login')->assertSessionHasErrors('username');

        $this->get('/login')->assertOk();
    }

    public function test_keluar_mengakhiri_sesi_dashboard(): void
    {
        $this->actingAs(User::factory()->create());
        $this->withSession(['session-marker' => true]);

        $this->post('/logout')
            ->assertRedirect('/')
            ->assertSessionMissing('session-marker');

        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_pengunjung_ditolak_dari_halaman_dan_operasi_internal(): void
    {
        $this->withoutVite();
        Http::preventStrayRequests();

        foreach (['/dashboard', '/dashboard/map', '/dashboard/ringkasan', '/dashboard/dasher-kit', '/survey', '/survey/create', '/shp', '/tambahshp', '/arcgis/login', '/arcgis/callback'] as $path) {
            $this->get($path)->assertRedirect('/login');
        }

        $this->postJson('/gis/upload')->assertUnauthorized();
        $this->postJson('/survey')->assertUnauthorized();
        $this->deleteJson('/survey/1')->assertUnauthorized();
        $this->getJson('/gis/layers')->assertUnauthorized();
        $this->getJson('/gis/uploads/1')->assertUnauthorized();
        $this->getJson('/arcgis/test-connection')->assertUnauthorized();
        $this->getJson('/arcgis/test-survey123-token')->assertUnauthorized();
        $this->getJson('/debug-session')->assertNotFound();
    }

    public function test_peta_dan_pelaporan_tetap_tersedia_untuk_pengunjung(): void
    {
        $this->withoutVite();
        Http::preventStrayRequests();
        $this->get('/peta')->assertOk();
        $this->get('/pelaporan-kerusakan')->assertOk();
        $this->getJson('/gis/layers/active')->assertOk();
    }

    public function test_operator_membuat_akun_petugas_dengan_password_terhash(): void
    {
        $this->artisan('webgis:user', ['username' => 'Petugas.Baru', 'email' => 'baru@example.test'])
            ->expectsQuestion('Nama petugas', 'Petugas Baru')
            ->expectsQuestion('Kata sandi', 'kata sandi petugas')
            ->expectsQuestion('Ulangi kata sandi', 'kata sandi petugas')
            ->assertSuccessful();

        $user = User::where('email', 'baru@example.test')->sole();
        $this->assertSame('petugas.baru', $user->username);
        $this->assertTrue(Hash::check('kata sandi petugas', $user->password));
    }

    public function test_operator_menghash_kata_sandi_yang_menyerupai_hash(): void
    {
        $password = Hash::make('kata sandi lain');

        $this->artisan('webgis:user', ['username' => 'petugas', 'email' => 'petugas@example.test'])
            ->expectsQuestion('Nama petugas', 'Petugas')
            ->expectsQuestion('Kata sandi', $password)
            ->expectsQuestion('Ulangi kata sandi', $password)
            ->assertSuccessful();

        $this->assertTrue(Hash::check($password, User::where('username', 'petugas')->sole()->password));
    }

    public function test_operator_menetapkan_username_akun_lama_tanpa_mengganti_password(): void
    {
        $user = User::factory()->create(['username' => null]);

        $this->artisan('webgis:user', [
            'username' => 'petugas-lama',
            'email' => $user->email,
            '--existing' => true,
        ])->assertSuccessful();

        $this->assertSame('petugas-lama', $user->fresh()->username);
        $this->assertSame($user->password, $user->fresh()->password);

        $this->artisan('webgis:user', [
            'username' => 'username-lain',
            'email' => $user->email,
            '--existing' => true,
        ])->assertFailed();
        $this->assertSame('petugas-lama', $user->fresh()->username);
    }
}
