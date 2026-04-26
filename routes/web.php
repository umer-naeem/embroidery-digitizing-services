<?php

use App\Http\Controllers\Admin\InvoiceManagementController;
use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\Admin\PortfolioManagementController;
use App\Http\Controllers\Admin\QuoteRequestManagementController;
use App\Http\Controllers\Admin\ServiceManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\ContactSubmissionController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderFileDownloadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/services', [SiteController::class, 'services'])->name('services.index');
Route::get('/services/{service}', [SiteController::class, 'service'])->name('services.show');
Route::get('/portfolio', [SiteController::class, 'portfolio'])->name('portfolio.index');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact.index');
Route::post('/contact', [ContactSubmissionController::class, 'store'])->name('contact.store');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/faq', [SiteController::class, 'faq'])->name('faq');
Route::get('/privacy-policy', [SiteController::class, 'privacy'])->name('privacy');
Route::get('/terms', [SiteController::class, 'terms'])->name('terms');

Route::get('/quote', [QuoteController::class, 'create'])->name('quote.create');
Route::post('/quote', [QuoteController::class, 'store'])->name('quote.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/order', [OrderController::class, 'create'])->name('order.create');
    Route::post('/order', [OrderController::class, 'store'])->name('order.store');

    Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/messages', [CustomerOrderController::class, 'storeMessage'])->name('orders.messages.store');
    Route::get('/orders/{order}/files/{file}/download', [OrderFileDownloadController::class, 'show'])->name('orders.files.download');

    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/orders', [OrderManagementController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderManagementController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}', [OrderManagementController::class, 'update'])->name('orders.update');
        Route::post('/orders/{order}/messages', [OrderManagementController::class, 'storeMessage'])->name('orders.messages.store');
        Route::post('/orders/{order}/files', [OrderManagementController::class, 'storeDeliveryFiles'])->name('orders.files.store');
        Route::post('/orders/{order}/invoices', [InvoiceManagementController::class, 'store'])->name('orders.invoices.store');

        Route::patch('/invoices/{invoice}', [InvoiceManagementController::class, 'update'])->name('invoices.update');

        Route::get('/quotes', [QuoteRequestManagementController::class, 'index'])->name('quotes.index');
        Route::patch('/quotes/{quoteRequest}', [QuoteRequestManagementController::class, 'update'])->name('quotes.update');

        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');

        Route::get('/catalog-services', [ServiceManagementController::class, 'index'])->name('catalog-services.index');
        Route::post('/catalog-services', [ServiceManagementController::class, 'store'])->name('catalog-services.store');
        Route::patch('/catalog-services/{service}', [ServiceManagementController::class, 'update'])->name('catalog-services.update');
        Route::delete('/catalog-services/{service}', [ServiceManagementController::class, 'destroy'])->name('catalog-services.destroy');

        Route::get('/portfolio-items', [PortfolioManagementController::class, 'index'])->name('portfolio.index');
        Route::get('/portfolio-items/{portfolioItem}/edit', [PortfolioManagementController::class, 'edit'])->name('portfolio.edit');
        Route::patch('/portfolio-items/{portfolioItem}', [PortfolioManagementController::class, 'update'])->name('portfolio.update');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
