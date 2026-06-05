<?php

namespace App\Services\Crawler;

use App\Models\CrawlLog;
use App\Models\RawNotification;
use App\Models\Source;

class RssCrawler
{
    public function crawl(Source $source, CrawlLog $crawlLog): void
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: ExamDuniya-Crawler/1.0\r\nAccept: application/rss+xml, application/atom+xml, application/xml, text/xml\r\n",
                'timeout' => 30,
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ]);

        $xmlContent = @file_get_contents($source->url, false, $context);

        if ($xmlContent === false) {
            throw new \RuntimeException("Failed to fetch RSS feed: {$source->url}");
        }

        $entries = $this->parseRssFeed($xmlContent);

        $urlsFound = count($entries);
        $urlsProcessed = 0;

        foreach ($entries as $entry) {
            $urlHash = hash('sha256', $entry['link']);

            $exists = RawNotification::where('url_hash', $urlHash)->exists();

            if (! $exists) {
                RawNotification::create([
                    'source_id' => $source->id,
                    'crawl_log_id' => $crawlLog->id,
                    'url' => $entry['link'],
                    'url_hash' => $urlHash,
                    'raw_content' => json_encode($entry, JSON_UNESCAPED_UNICODE),
                    'content_type' => 'rss',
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
        return $type === 'rss';
    }

    private function parseRssFeed(string $xml): array
    {
        $entries = [];

        libxml_use_internal_errors(true);
        $doc = simplexml_load_string($xml);

        if ($doc === false) {
            throw new \RuntimeException('Failed to parse RSS/Atom feed XML');
        }

        // RSS 2.0 format
        if (isset($doc->channel->item)) {
            foreach ($doc->channel->item as $item) {
                $content = '';
                $namespaces = $item->getNamespaces(true);

                if (isset($namespaces['content'])) {
                    $contentNs = $item->children($namespaces['content']);
                    if (isset($contentNs->encoded)) {
                        $content = (string) $contentNs->encoded;
                    }
                }

                if (empty($content)) {
                    $content = (string) ($item->description ?? '');
                }

                $entries[] = [
                    'title' => (string) ($item->title ?? ''),
                    'link' => (string) ($item->link ?? ''),
                    'description' => (string) ($item->description ?? ''),
                    'content' => $content,
                    'pub_date' => (string) ($item->pubDate ?? ''),
                ];
            }
        }
        // Atom format
        elseif (isset($doc->entry)) {
            foreach ($doc->entry as $entry) {
                $link = '';
                if (isset($entry->link)) {
                    foreach ($entry->link as $linkEl) {
                        $attrs = $linkEl->attributes();
                        if ((string) ($attrs['rel'] ?? '') === 'alternate' || empty((string) ($attrs['rel'] ?? ''))) {
                            $link = (string) ($attrs['href'] ?? '');
                            break;
                        }
                    }
                    if (empty($link) && isset($entry->link[0])) {
                        $link = (string) ($entry->link[0]->attributes()['href'] ?? '');
                    }
                }

                $entries[] = [
                    'title' => (string) ($entry->title ?? ''),
                    'link' => $link,
                    'description' => (string) ($entry->summary ?? ''),
                    'content' => (string) ($entry->content ?? ''),
                    'pub_date' => (string) ($entry->published ?? $entry->updated ?? ''),
                ];
            }
        }

        libxml_clear_errors();

        return $entries;
    }
}
