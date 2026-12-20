<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BookingRedirectController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\InternalSePayReconciliationController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\VexereTicketController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminRouteController;
use App\Http\Controllers\Admin\AdminPostController;
use App\Http\Controllers\Admin\AdminPostCategoryController;
use App\Http\Controllers\Admin\AdminBannerController;
use App\Http\Controllers\Admin\AdminScheduleController;
use App\Http\Controllers\Admin\AdminFaqController;
use App\Http\Controllers\Admin\AdminPageController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\AnalyticsPageViewController;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home-new', [HomeController::class, 'homeNew'])->name('home.new');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Posts
Route::get('/tin-tuc', [PostController::class, 'index'])->name('posts.index');
Route::get('/tin-tuc/{slug}', [PostController::class, 'show'])->name('posts.show');

// Routes
Route::get('/tuyen-xe', [RouteController::class, 'index'])->name('routes.index');
Route::get('/tuyen-xe/{slug}', [RouteController::class, 'show'])->name('routes.show');

// Schedules
Route::get('/lich-trinh', [ScheduleController::class, 'index'])->name('schedules.index');

// Contact
Route::get('/lien-he', [ContactController::class, 'index'])->name('contact');
Route::post('/lien-he', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::post('/api/analytics/page-view', AnalyticsPageViewController::class)->middleware('throttle:120,1')->name('analytics.page-view');

// Booking and internal endpoints must never appear in search results.
Route::middleware('noindex')->group(function () {
    Route::get('/dat-ve', [BookingRedirectController::class, 'index'])->name('booking.index');
    Route::get('/dat-ve-truc-tuyen', [BookingController::class, 'search'])->name('booking.search');
    Route::get('/dat-ve/checkout', [BookingController::class, 'checkout'])->name('booking.checkout');
    Route::post('/dat-ve', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/dat-ve/checkout-live', [BookingController::class, 'checkoutLive'])->name('booking.live.checkout');
    Route::get('/dat-ve/checkout-live/seats', [BookingController::class, 'liveSeats'])->name('booking.live.seats');
    Route::get('/dat-ve/trip-info', [BookingController::class, 'tripInfo'])->middleware('throttle:60,1')->name('booking.trip.info');
    Route::post('/dat-ve/live', [BookingController::class, 'storeLive'])->name('booking.live.store');
    Route::get('/dat-ve/hoan-tat/{booking:reference}', [BookingController::class, 'success'])->name('booking.success');
    Route::get('/dat-ve/thanh-toan/{booking:reference}', [PaymentController::class, 'show'])->name('booking.payment.show');
    Route::post('/dat-ve/thanh-toan/{booking:reference}/kiem-tra', [PaymentController::class, 'check'])->name('booking.payment.check');
    Route::get('/dat-ve/thanh-toan/{booking:reference}/trang-thai', [PaymentController::class, 'status'])->name('booking.payment.status');
    Route::post('/payments/sepay/ipn', [PaymentController::class, 'webhook'])->name('payments.sepay.webhook');
    Route::get('/api/internal/sepay/reconciliation', [InternalSePayReconciliationController::class, 'index']);
    Route::get('/api/internal/sepay/reconciliation/paid-bookings', [InternalSePayReconciliationController::class, 'paidBookings']);
    Route::get('/api/internal/sepay/reconciliation/transactions/{transactionId}', [InternalSePayReconciliationController::class, 'transaction']);
    Route::post('/api/internal/sepay/reconciliation/validate', [InternalSePayReconciliationController::class, 'validateMatch']);
    Route::post('/api/internal/sepay/reconciliation/match', [InternalSePayReconciliationController::class, 'match']);
    Route::post('/api/internal/sepay/reconciliation/link', [InternalSePayReconciliationController::class, 'link']);
    Route::post('/api/internal/sepay/reconciliation/resolve', [InternalSePayReconciliationController::class, 'resolve']);
    Route::get('/booking-redirect', [BookingRedirectController::class, 'redirect'])->name('booking.redirect');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware('noindex')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');

    // Protected admin routes
    Route::middleware(['auth', \App\Http\Middleware\IsAdmin::class])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::patch('/dashboard/ads-booking-mode', [DashboardController::class, 'updateAdsBookingMode'])->name('dashboard.ads-booking-mode');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Content
        Route::resource('routes', AdminRouteController::class);
        Route::post('/posts/images', [AdminPostController::class, 'uploadImage'])->name('posts.images.store');
        Route::resource('posts', AdminPostController::class);
        Route::resource('post-categories', AdminPostCategoryController::class)->except(['show']);
        Route::resource('banners', AdminBannerController::class)->except(['show']);
        Route::resource('schedules', AdminScheduleController::class)->except(['show']);
        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('/ve-vexere', [VexereTicketController::class, 'index'])->name('vexere-tickets.index');
        Route::patch('/bookings/{booking}', [AdminBookingController::class, 'update'])->name('bookings.update');
        Route::resource('faqs', AdminFaqController::class)->except(['show']);
        Route::resource('pages', AdminPageController::class)->except(['show']);

        // Contacts (read-only + delete)
        Route::get('/contacts', [AdminContactController::class, 'index'])->name('contacts.index');
        Route::get('/contacts/{id}', [AdminContactController::class, 'show'])->name('contacts.show');
        Route::delete('/contacts/{id}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');

        // Settings
        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });
});

// Static Pages (must be last)
Route::get('/ve-chung-toi', [PageController::class, 'about'])->name('about');
Route::get('/hinh-thuc-thanh-toan', [PageController::class, 'paymentMethods'])->name('payment.methods');

Route::get('/{slug}', [PageController::class, 'show'])->name('pages.show');
