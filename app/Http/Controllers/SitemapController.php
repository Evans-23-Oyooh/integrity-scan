<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = [
            ['loc' => '/', 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => '/plagiarism-check', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => '/sentiment-analysis', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => '/text-statistics', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => '/url-shortener', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => '/qr-generator', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => '/text-to-speech', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => '/speech-to-text', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => '/image-converter', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => '/document-converter', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => '/forms/templates', 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['loc' => '/login', 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => '/register', 'priority' => '0.6', 'changefreq' => 'monthly'],
        ];

        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $sitemap .= '  <url>' . "\n";
            $sitemap .= '    <loc>' . config('seo.site_url') . $url['loc'] . '</loc>' . "\n";
            $sitemap .= '    <lastmod>' . date('Y-m-d') . '</lastmod>' . "\n";
            $sitemap .= '    <changefreq>' . $url['changefreq'] . '</changefreq>' . "\n";
            $sitemap .= '    <priority>' . $url['priority'] . '</priority>' . "\n";
            $sitemap .= '  </url>' . "\n";
        }

        $sitemap .= '</urlset>';

        return response($sitemap, 200)
            ->header('Content-Type', 'application/xml');
    }
}
