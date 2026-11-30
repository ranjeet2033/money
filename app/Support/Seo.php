<?php

namespace App\Support;

class Seo
{
    public static function url(string $path = '/'): string
    {
        return rtrim(config('seo.canonical_origin'), '/') . '/' . ltrim($path, '/');
    }

    public static function description(?string $value): string
    {
        $plain = html_entity_decode(strip_tags($value ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish($plain), 160);
    }

    public static function jsonLd(array $data): string
    {
        return json_encode(['@context' => 'https://schema.org'] + $data,
            JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    }
}
