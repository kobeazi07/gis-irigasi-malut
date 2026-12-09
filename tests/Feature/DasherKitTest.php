<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DasherKitTest extends TestCase
{
    public function test_catalog_renders_every_included_figcraft_specimen_once(): void
    {
        config(['session.driver' => 'database']);
        Http::preventStrayRequests();
        $this->expectsDatabaseQueryCount(0);
        $this->withoutVite();

        $inventory = json_decode(file_get_contents(resource_path('css/dasher-source/components.json')), true, flags: JSON_THROW_ON_ERROR);
        $expected = collect($inventory['sections'])->flatMap(
            fn (array $section) => collect($section['families'])->flatMap(fn (array $family) => array_column($family['samples'], 'id')),
        )->all();

        $response = $this->get('/dashboard/dasher-kit-static')
            ->assertOk()
            ->assertViewIs('dasher-kit.index')
            ->assertCookieMissing(config('session.cookie'));

        preg_match_all('/data-dasher-specimen="(\d+)"/', $response->getContent(), $matches);
        $rendered = array_map('intval', $matches[1]);

        $this->assertCount(103, $rendered);
        $this->assertCount(103, array_unique($rendered));
        $this->assertEqualsCanonicalizing($expected, $rendered);
        $this->assertSame([], array_intersect([6686, 6725, 6775, 6792, 6812, 7018], $rendered));

        preg_match_all('/data-dasher-token="(VariableID:\d+)"/', $response->getContent(), $tokens);
        preg_match_all('/data-dasher-type-sample="([^"]+)"/', $response->getContent(), $styles);
        $this->assertCount(284, $tokens[1]);
        $this->assertCount(284, array_unique($tokens[1]));
        $this->assertSame(['H1', 'H2', 'H3', 'H4', 'H5', 'H6', 'Body', 'Small'], $styles[1]);

        $response->assertSee('Public Sans')->assertSee('Dasher UI Kit');
        $response->assertSeeHtml('data-dasher-theme="light"')->assertSeeHtml('data-dasher-theme-preview="dark"');
    }
}
