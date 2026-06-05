<?php

use App\Http\Controllers\AiProviderController;
use App\Http\Controllers\CrawlController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SourceController;
use App\Http\Controllers\SystemLogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group.
|
*/

// Admin login route (outside auth middleware)
Route::match(['get', 'post'], 'admin/login', function () {
    // Handled by AdminAuthentication middleware
    return redirect('/');
})->name('admin.login');

// All admin routes protected by AdminAuthentication middleware
Route::middleware(['admin.auth'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Sources
    Route::resource('sources', SourceController::class);
    Route::post('sources/{source}/enable', [SourceController::class, 'enable'])->name('sources.enable');
    Route::post('sources/{source}/disable', [SourceController::class, 'disable'])->name('sources.disable');
    Route::post('sources/{source}/test', [SourceController::class, 'test'])->name('sources.test');

    // Crawl
    Route::get('crawls', [CrawlController::class, 'index'])->name('crawls.index');
    Route::get('crawls/{crawl}', [CrawlController::class, 'show'])->name('crawls.show');
    Route::post('crawls/trigger/{source}', [CrawlController::class, 'trigger'])->name('crawls.trigger');

    // Notifications
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/{notification}', [NotificationController::class, 'show'])->name('notifications.show');
    Route::get('notifications/{notification}/edit', [NotificationController::class, 'edit'])->name('notifications.edit');
    Route::put('notifications/{notification}', [NotificationController::class, 'update'])->name('notifications.update');
    Route::post('notifications/{notification}/approve', [NotificationController::class, 'approve'])->name('notifications.approve');
    Route::post('notifications/{notification}/reject', [NotificationController::class, 'reject'])->name('notifications.reject');
    Route::post('notifications/bulk-approve', [NotificationController::class, 'bulkApprove'])->name('notifications.bulk-approve');

    // AI Providers
    Route::resource('ai-providers', AiProviderController::class);
    Route::get('ai-providers/{provider}/usage', [AiProviderController::class, 'usage'])->name('ai-providers.usage');

    // Delivery
    Route::get('delivery', [DeliveryController::class, 'index'])->name('delivery.index');
    Route::get('delivery/{log}', [DeliveryController::class, 'show'])->name('delivery.show');
    Route::post('delivery/{log}/retry', [DeliveryController::class, 'retry'])->name('delivery.retry');

    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

    // System Logs
    Route::get('logs', [SystemLogController::class, 'index'])->name('logs.index');

    // Admin logout
    Route::post('admin/logout', function (\Illuminate\Http\Request $request) {
        $request->session()->forget('admin_authenticated');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login');
    })->name('admin.logout');
});
