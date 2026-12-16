<?php

namespace Tests\Feature;

use App\Models\Maps;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Peta360Test extends TestCase
{
    use RefreshDatabase;

    public function test_peta_360_membaca_embed_lama_dan_menyiapkan_tab_lain_untuk_dimuat_saat_dipilih(): void
    {
        $this->withoutVite();

        $firstMap = Maps::create([
            'di' => 'Gane Timur',
            'embed' => '<iframe id=""tour-embedded"" title=""D.I. Gane Timur"" src=""https://tour.example.test/gane?scene=1&amp;lang=id""></iframe><script data-original-embed>document.title = "embed";</script>',
        ]);
        $otherMap = Maps::create([
            'di' => 'Aha',
            'embed' => '<iframe title="Aha" src = "https://tour.example.test/aha"></iframe>',
        ]);

        $response = $this->get('/peta360')
            ->assertOk()
            ->assertDontSee('Embed Peta 360 belum tersedia.')
            ->assertDontSee('data-original-embed');

        $document = new DOMDocument;
        $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
        $panels = new DOMXPath($document);

        $firstFrame = $panels->query("//*[@id='panel-{$firstMap->id}']/iframe")->item(0);
        $otherFrame = $panels->query("//*[@id='panel-{$otherMap->id}']/iframe")->item(0);

        $this->assertNotNull($firstFrame);
        $this->assertNotNull($otherFrame);
        $this->assertSame('https://tour.example.test/gane?scene=1&lang=id', $firstFrame->getAttribute('src'));
        $this->assertSame('https://tour.example.test/aha', $otherFrame->getAttribute('data-src'));
        $this->assertFalse($otherFrame->hasAttribute('src'));
    }

    public function test_peta_360_menampilkan_pesan_saat_iframe_tidak_memiliki_url_tur(): void
    {
        $this->withoutVite();

        Maps::create([
            'di' => 'Aha',
            'embed' => '<iframe title="Aha" src=""></iframe><script src="https://tour.example.test/player.js"></script>',
        ]);

        $this->get('/peta360')
            ->assertOk()
            ->assertSee('Embed Peta 360 belum tersedia.')
            ->assertDontSee('https://tour.example.test/player.js');
    }
}
