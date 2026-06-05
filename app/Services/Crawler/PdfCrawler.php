<?php

namespace App\Services\Crawler;

use App\Models\CrawlLog;
use App\Models\RawNotification;
use App\Models\Source;

class PdfCrawler
{
    public function crawl(Source $source, CrawlLog $crawlLog): void
    {
        $urlHash = hash('sha256', $source->url);

        $exists = RawNotification::where('url_hash', $urlHash)->exists();

        if ($exists) {
            $crawlLog->update([
                'urls_found' => 1,
                'urls_processed' => 0,
            ]);

            return;
        }

        $filePath = $this->downloadPdf($source->url);
        $textContent = $this->extractText($filePath);

        RawNotification::create([
            'source_id' => $source->id,
            'crawl_log_id' => $crawlLog->id,
            'url' => $source->url,
            'url_hash' => $urlHash,
            'raw_content' => $textContent,
            'content_type' => 'pdf',
            'file_path' => $filePath,
            'status' => 'pending',
        ]);

        $crawlLog->update([
            'urls_found' => 1,
            'urls_processed' => 1,
        ]);
    }

    public function supports(string $type): bool
    {
        return $type === 'pdf';
    }

    private function downloadPdf(string $url): string
    {
        $storagePath = storage_path('app/pdfs');

        if (! is_dir($storagePath)) {
            mkdir($storagePath, 0755, true);
        }

        $filename = md5($url . time()) . '.pdf';
        $filePath = $storagePath . '/' . $filename;

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: ExamDuniya-Crawler/1.0\r\n",
                'timeout' => 60,
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ]);

        $content = @file_get_contents($url, false, $context);

        if ($content === false) {
            throw new \RuntimeException("Failed to download PDF: {$url}");
        }

        file_put_contents($filePath, $content);

        return 'pdfs/' . $filename;
    }

    private function extractText(string $filePath): string
    {
        $fullPath = storage_path('app/' . $filePath);

        if (! file_exists($fullPath)) {
            return '';
        }

        $content = file_get_contents($fullPath);

        if ($content === false) {
            return '';
        }

        $text = '';

        // Extract text between stream and endstream markers
        preg_match_all('/stream\s*\n(.*?)\nendstream/s', $content, $matches);

        if (! empty($matches[1])) {
            foreach ($matches[1] as $stream) {
                // Try to decompress if it looks like flate-encoded data
                $decoded = @gzuncompress($stream);
                if ($decoded === false) {
                    $decoded = @gzinflate($stream);
                }

                $textSource = $decoded !== false ? $decoded : $stream;

                // Extract text from Tj and TJ operators
                preg_match_all('/\(([^)]+)\)\s*Tj/s', $textSource, $tjMatches);
                if (! empty($tjMatches[1])) {
                    $text .= implode(' ', $tjMatches[1]) . "\n";
                }

                // Extract from TJ arrays
                preg_match_all('/\[([^\]]+)\]\s*TJ/s', $textSource, $tjArrayMatches);
                if (! empty($tjArrayMatches[1])) {
                    foreach ($tjArrayMatches[1] as $tjArray) {
                        preg_match_all('/\(([^)]*)\)/', $tjArray, $parts);
                        if (! empty($parts[1])) {
                            $text .= implode('', $parts[1]) . "\n";
                        }
                    }
                }
            }
        }

        // Strip non-printable characters but keep unicode
        $text = preg_replace('/[^\P{C}\n\t ]/u', '', $text);
        $text = trim($text);

        return $text;
    }
}
