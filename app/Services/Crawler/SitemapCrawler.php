<?php

namespace App\Services\Crawler;

use App\Models\CrawlLog;
use App\Models\RawNotification;
use App\Models\Source;

class SitemapCrawler
{
    public function crawl(Source $source, CrawlLog $crawlLog): void
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: ExamDuniya-Crawler/1.0\r\nAccept: application/xml, text/xml\r\n",
                'timeout' => 30,
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ]);

        $xmlContent = @file_get_contents($source->url, false, $context);

        if ($xmlContent === false) {
            throw new \RuntimeException("Failed to fetch sitemap: {$source->url}");
        }

        $urls = $this->parseSitemap($xmlContent, $context);

        $urlsFound = count($urls);
        $urlsProcessed = 0;

        foreach ($urls as $url) {
            $urlHash = hash('sha256', $url);

            $exists = RawNotification::where('url_hash', $urlHash)->exists();

            if (! $exists) {
                RawNotification::create([
                    'source_id' => $source->id,
                    'crawl_log_id' => $crawlLog->id,
                    'url' => $url,
                    'url_hash' => $urlHash,
                    'content_type' => 'sitemap',
                    'status' => 'pending',
                ]);
                $urlsProcessed++;
            }
        }

        $crawlLog->update([
            'urls_found' => $urlsFound,
            'urls_processed' => $urlsProcessed,
        ]);
    }

    public function supports(string $type): bool
    {
        return $type === 'xml_sitemap';
    }

    private function parseSitemap(string $xml, $context = null): array
    {
        $urls = [];

        libxml_use_internal_errors(true);
        $doc = simplexml_load_string($xml);

        if ($doc === false) {
            throw new \RuntimeException('Failed to parse sitemap XML');
        }

        $doc->registerXPathNamespace('sm', 'http://www.sitemaps.org/schemas/sitemap/0.9');

        // Check if this is a sitemap index
        $sitemapIndexUrls = $doc->xpath('//sm:sitemapindex/sm:sitemap/sm:loc');
        if (empty($sitemapIndexUrls)) {
            $sitemapIndexUrls = $doc->xpath('//sitemap/loc');
        }

        if (! empty($sitemapIndexUrls)) {
            foreach ($sitemapIndexUrls as $sitemapUrl) {
                $subSitemapUrl = (string) $sitemapUrl;
                $subContent = @file_get_contents($subSitemapUrl, false, $context);

                if ($subContent !== false) {
                    $subUrls = $this->parseSitemap($subContent);
                    $urls = array_merge($urls, $subUrls);
                }
            }
        } else {
            // Regular urlset sitemap
            $locElements = $doc->xpath('//sm:urlset/sm:url/sm:loc');
            if (empty($locElements)) {
                $locElements = $doc->xpath('//url/loc');
            }

            if (! empty($locElements)) {
                foreach ($locElements as $loc) {
                    $urls[] = (string) $loc;
                }
            }
        }

        libxml_clear_errors();

        return $urls;
    }
}
