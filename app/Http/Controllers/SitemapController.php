<?php

namespace App\Http\Controllers;

use App\Models\FundingProgram;
use App\Models\Post;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Support\Seo;
use Illuminate\Http\Response;
use XMLWriter;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = new XMLWriter;
        $xml->openMemory();
        $xml->startDocument('1.0', 'UTF-8');
        $xml->startElementNS(null, 'urlset', 'http://www.sitemaps.org/schemas/sitemap/0.9');

        $addUrl = static function (string $path, ?string $lastModified = null) use ($xml): void {
            $xml->startElement('url');
            $xml->writeElement('loc', Seo::url($path));
            if ($lastModified) {
                $xml->writeElement('lastmod', $lastModified);
            }
            $xml->endElement();
        };

        foreach ([
            '/', '/about', '/contact', '/pricing', '/packages', '/partner', '/services',
            '/diy-documents', '/blog', '/funding', '/funding-opportunities', '/live-session',
            '/privacy-policy', '/terms', '/refund-policy', '/disclaimer',
        ] as $path) {
            $addUrl($path);
        }

        foreach (ServiceCategory::query()->whereNotIn('slug', ['gst', 'trademark'])->cursor() as $category) {
            $addUrl('/services/' . rawurlencode($category->slug));
        }

        foreach (Service::query()->join('service_categories', 'services.service_category_id', '=', 'service_categories.id')
            ->select('services.*', 'service_categories.slug as category_slug')->cursor() as $service) {
            $addUrl('/services/' . rawurlencode($service->category_slug) . '/' . rawurlencode($service->slug), $service->updated_at?->toAtomString());
        }

        foreach (Post::query()->cursor() as $post) {
            $addUrl('/blog/' . rawurlencode($post->slug), $post->updated_at?->toAtomString());
        }

        foreach (FundingProgram::query()->where('status', '!=', 'inactive')->cursor() as $program) {
            $addUrl('/funding-opportunities/' . rawurlencode($program->slug), $program->updated_at?->toAtomString());
        }

        $xml->endDocument();

        return response($xml->outputMemory(), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=300',
        ]);
    }
}
