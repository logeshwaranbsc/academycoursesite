<?php

namespace App\Controllers\Public;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\SeoRepository;
use App\Services\SeoService;

class SeoPublicController
{
    public function sitemap(Request $request): Response
    {
        $repo = new SeoRepository();
        $sitemap = $repo->getLatestSitemap();
        $xml = $sitemap['xml_content'] ?? '';
        if ($xml === '') {
            $xml = (new SeoService())->generateSitemapXml(base_url());
        }
        return new Response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    public function robots(Request $request): Response
    {
        $content = (new SeoRepository())->getRobots();
        return new Response($content, 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
