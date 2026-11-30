<?php

use App\Http\Controllers\Admin\QuotaManagementController;
use App\Http\Controllers\Admin\WahaSessionController;
use App\Http\Controllers\ApiKeyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocsController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');
Route::get('docs', DocsController::class)->name('docs.index');

Route::get('robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('llms.txt', [SeoController::class, 'llms'])->name('seo.llms');
Route::get('llms-full.txt', [SeoController::class, 'llmsFull'])->name('seo.llms-full');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('api-keys', [ApiKeyController::class, 'index'])->name('api-keys.index');
    Route::post('api-keys', [ApiKeyController::class, 'store'])->name('api-keys.store');
    Route::patch('api-keys/{apiKey}', [ApiKeyController::class, 'update'])->name('api-keys.update');
    Route::post('api-keys/{apiKey}/rotate', [ApiKeyController::class, 'rotate'])->name('api-keys.rotate');
    Route::delete('api-keys/{apiKey}', [ApiKeyController::class, 'destroy'])->name('api-keys.destroy');

    Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('messages/text', [MessageController::class, 'sendText'])->name('messages.send-text');
    Route::post('messages/media', [MessageController::class, 'sendMedia'])->name('messages.send-media');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('quotas', [QuotaManagementController::class, 'index'])->name('quotas.index');
        Route::post('quotas/{user}/adjust', [QuotaManagementController::class, 'adjust'])->name('quotas.adjust');
        Route::post('waha-sessions/activate', [WahaSessionController::class, 'activate'])->name('waha-sessions.activate');
        Route::post('waha-sessions/deactivate', [WahaSessionController::class, 'deactivate'])->name('waha-sessions.deactivate');
        Route::post('waha-sessions/start', [WahaSessionController::class, 'start'])->name('waha-sessions.start');
        Route::post('waha-sessions/stop', [WahaSessionController::class, 'stop'])->name('waha-sessions.stop');
    });
});

require __DIR__.'/settings.php';
