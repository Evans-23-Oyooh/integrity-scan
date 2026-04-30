<?php

namespace App\Services;

class SEOService
{
    public static function getMeta(string $routeName = null): array
    {
        $config = config('seo');
        $pageConfig = $routeName && isset($config['pages'][$routeName]) 
            ? $config['pages'][$routeName] 
            : [];

        return [
            'title' => $pageConfig['title'] ?? $config['default_title'],
            'description' => $pageConfig['description'] ?? $config['default_description'],
            'keywords' => $pageConfig['keywords'] ?? $config['default_keywords'],
            'canonical' => ($pageConfig['canonical'] ?? '') ? $config['site_url'] . $pageConfig['canonical'] : $config['site_url'],
            'image' => $config['site_url'] . $config['default_image'],
            'site_name' => $config['site_name'],
            'site_url' => $config['site_url'],
            'twitter_handle' => $config['twitter_handle'],
            'h1' => $pageConfig['h1'] ?? null,
            'focus_keyword' => $pageConfig['focus_keyword'] ?? null,
            'schema_type' => $pageConfig['schema_type'] ?? 'WebSite',
        ];
    }

    public static function generateStructuredData(string $type, array $data = []): string
    {
        $baseData = [
            '@context' => 'https://schema.org',
            '@type' => $type,
        ];

        $structuredData = array_merge($baseData, $data);
        return json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    public static function getOrganizationSchema(): string
    {
        return self::generateStructuredData('Organization', [
            'name' => 'IntegrityScan',
            'url' => config('seo.site_url'),
            'logo' => config('seo.site_url') . '/logo.png',
            'description' => config('seo.default_description'),
            'founder' => [
                '@type' => 'Organization',
                'name' => 'VLA Softwares',
            ],
            'sameAs' => [
                'https://twitter.com/IntegrityScan',
                'https://facebook.com/IntegrityScan',
                'https://linkedin.com/company/integrityscan',
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'Customer Support',
                'email' => 'support@vla-software.com',
                'availableLanguage' => ['English'],
            ],
        ]);
    }

    public static function getWebApplicationSchema(string $routeName = null): string
    {
        $meta = self::getMeta($routeName);
        
        return self::generateStructuredData('WebApplication', [
            'name' => $meta['title'],
            'url' => $meta['canonical'],
            'description' => $meta['description'],
            'applicationCategory' => 'UtilitiesApplication',
            'operatingSystem' => 'Any',
            'browserRequirements' => 'Requires JavaScript. Requires HTML5.',
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD',
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '4.8',
                'ratingCount' => '1250',
                'bestRating' => '5',
                'worstRating' => '1',
            ],
            'author' => [
                '@type' => 'Organization',
                'name' => 'IntegrityScan',
            ],
        ]);
    }

    public static function getBreadcrumbSchema(array $items): string
    {
        $listItems = [];
        foreach ($items as $index => $item) {
            $listItems[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => config('seo.site_url') . $item['url'],
            ];
        }

        return self::generateStructuredData('BreadcrumbList', [
            'itemListElement' => $listItems,
        ]);
    }

    public static function getFAQSchema(array $faqs): string
    {
        $questions = [];
        foreach ($faqs as $faq) {
            $questions[] = [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ];
        }

        return self::generateStructuredData('FAQPage', [
            'mainEntity' => $questions,
        ]);
    }

    public static function getHowToSchema(string $title, string $description, array $steps): string
    {
        $stepItems = [];
        foreach ($steps as $index => $step) {
            $stepItems[] = [
                '@type' => 'HowToStep',
                'position' => $index + 1,
                'name' => $step['name'],
                'text' => $step['text'],
                'url' => config('seo.site_url') . ($step['url'] ?? ''),
            ];
        }

        return self::generateStructuredData('HowTo', [
            'name' => $title,
            'description' => $description,
            'step' => $stepItems,
        ]);
    }

    public static function getSoftwareApplicationSchema(): string
    {
        return self::generateStructuredData('SoftwareApplication', [
            'name' => 'IntegrityScan',
            'url' => config('seo.site_url'),
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web Browser',
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD',
            ],
            'featureList' => [
                'Plagiarism Detection',
                'Sentiment Analysis',
                'Text Statistics',
                'URL Shortener',
                'QR Code Generator',
                'Text to Speech',
                'Speech to Text',
                'Document Converter',
                'Image Converter',
                'Form Builder',
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '4.8',
                'ratingCount' => '1250',
            ],
        ]);
    }
}
