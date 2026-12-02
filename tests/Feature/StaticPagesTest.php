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
        ];
    }

    public function test_root_keeps_rendering_the_original_home_view(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewIs('frontend.pages.home');
    }
}
