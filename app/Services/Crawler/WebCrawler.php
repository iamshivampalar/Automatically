<?php

namespace App\Services\Crawler;

use App\Models\CrawlLog;
use App\Models\RawNotification;
use App\Models\Source;

class WebCrawler
{
    public function crawl(Source $source, CrawlLog $crawlLog): void
    {
        $context = $this->createHttpContext();
        $html = @file_get_contents($source->url, false, $context);

        if ($html === false) {
            throw new \RuntimeException("Failed to fetch URL: {$source->url}");
        }

        $links = $this->extractLinks($html, $source->url);
        $crawlRules = $source->crawl_rules ?? [];
        $patterns = $crawlRules['patterns'] ?? [];

        $urlsFound = 0;
        $urlsProcessed = 0;

        foreach ($links as $link) {
            if (! empty($patterns)) {
                $matchesPattern = false;
                foreach ($patterns as $pattern) {
                    if (preg_match($pattern, $link)) {
                        $matchesPattern = true;
                        break;
                    }
                }
                if (! $matchesPattern) {
                    continue;
                }
            }

            $urlsFound++;
            $urlHash = hash('sha256', $link);

            $exists = RawNotification::where('url_hash', $urlHash)->exists();

            if (! $exists) {
                $rawContent = $this->fetchPageContent($link);

                RawNotification::create([
                    'source_id' => $source->id,
                    'crawl_log_id' => $crawlLog->id,
                    'url' => $link,
                    'url_hash' => $urlHash,
                    'raw_content' => $rawContent,
                    'content_type' => 'html',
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
        return in_array($type, ['website', 'government_portal', 'university'], true);
    }

    private function extractLinks(string $html, string $baseUrl): array
    {
        $links = [];

        preg_match_all('/<a\s+[^>]*href=["\']([^"\']+)["\'][^>]*>/i', $html, $matches);

        if (! empty($matches[1])) {
            foreach ($matches[1] as $href) {
                $resolvedUrl = $this->resolveUrl($href, $baseUrl);
                if ($resolvedUrl !== null) {
                    $links[] = $resolvedUrl;
                }
            }
        }

        return array_unique($links);
    }

    private function resolveUrl(string $href, string $baseUrl): ?string
    {
        $href = trim($href);

        if (empty($href) || str_starts_with($href, '#') || str_starts_with($href, 'javascript:') || str_starts_with($href, 'mailto:')) {
            return null;
        }

        if (str_starts_with($href, 'http://') || str_starts_with($href, 'https://')) {
            return $href;
        }

        $parsedBase = parse_url($baseUrl);
        $scheme = $parsedBase['scheme'] ?? 'https';
        $host = $parsedBase['host'] ?? '';
        $basePath = $parsedBase['path'] ?? '/';

        if (str_starts_with($href, '//')) {
            return $scheme . ':' . $href;
        }

        if (str_starts_with($href, '/')) {
            return $scheme . '://' . $host . $href;
        }

        $baseDir = dirname($basePath);

        return $scheme . '://' . $host . $baseDir . '/' . $href;
    }

    private function createHttpContext()
    {
        $options = [
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: ExamDuniya-Crawler/1.0\r\n" .
                    "Accept: text/html,application/xhtml+xml\r\n",
                'timeout' => 30,
                'follow_location' => 1,
                'max_redirects' => 5,
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ];

        return stream_context_create($options);
    }

    private function fetchPageContent(string $url): string
    {
        $context = $this->createHttpContext();
        $content = @file_get_contents($url, false, $context);

        if ($content === false) {
            return '';
        }

        // Strip HTML tags but preserve text content for AI processing
        $text = strip_tags($content);
        $text = preg_replace('/\s+/', ' ', $text);
        $text = trim($text);

        // If text extraction yields nothing useful, store raw HTML
        if (empty($text)) {
            return $content;
        }

        return $content;
    }
}
