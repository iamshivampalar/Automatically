<?php

namespace App\Providers;

use App\Contracts\AiProcessorInterface;
use App\Contracts\CrawlerInterface;
use App\Contracts\DeliveryInterface;
use App\Contracts\DuplicateDetectorInterface;
use App\Contracts\ImageGeneratorInterface;
use App\Services\AiProcessor\AiProcessorService;
use App\Services\Crawler\CrawlerService;
use App\Services\Crawler\PdfCrawler;
use App\Services\Crawler\RssCrawler;
use App\Services\Crawler\SitemapCrawler;
use App\Services\Crawler\WebCrawler;
use App\Services\Delivery\DeliveryService;
use App\Services\DuplicateDetector\DuplicateDetectorService;
use App\Services\ImageGenerator\ImageGeneratorService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CrawlerInterface::class, CrawlerService::class);

        $this->app->bind(CrawlerService::class, function ($app) {
            return new CrawlerService([
                new WebCrawler(),
                new RssCrawler(),
                new PdfCrawler(),
                new SitemapCrawler(),
            ]);
        });

        $this->app->bind(AiProcessorInterface::class, AiProcessorService::class);
        $this->app->bind(DuplicateDetectorInterface::class, DuplicateDetectorService::class);
        $this->app->bind(ImageGeneratorInterface::class, ImageGeneratorService::class);
        $this->app->bind(DeliveryInterface::class, DeliveryService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
