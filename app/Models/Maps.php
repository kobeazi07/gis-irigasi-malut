<?php

namespace App\Models;

use DOMDocument;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maps extends Model
{
    use HasFactory;

    protected $table = 'maps_tables';

    protected $guarded = [];

    public function embedUrl(): ?string
    {
        // Older records store the Panoee iframe source with doubled quotes.
        $markup = preg_replace(
            '~(\bsrc\s*=\s*)""(https?://[^"\s<>]+)""~i',
            '$1"$2"',
            $this->embed,
        );

        if ($markup === null || trim($markup) === '') {
            return null;
        }

        $document = new DOMDocument;
        $document->loadHTML($markup, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);

        $iframe = $document->getElementsByTagName('iframe')->item(0);
        $url = trim($iframe?->getAttribute('src') ?? '');

        if (! filter_var($url, FILTER_VALIDATE_URL) || ! in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true)) {
            return null;
        }

        return $url;
    }
}
