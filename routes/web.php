<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ClientPortalController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicInvitationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome', [
        'pageTitle' => 'Invitation by Ragnala — Setiap Kabar Bahagia Layak Dirayakan dengan Meriah',
        'landingPayload' => app(\App\Services\LandingCatalogService::class)->getLandingPayload(),
    ]);
})->name('home');

Route::get('/tentang', function () {
    return view('welcome', [
        'pageTitle' => 'Tentang Kami — Perjalanan Menuju Ekosistem Invitation by Ragnala',
        'landingPayload' => app(\App\Services\LandingCatalogService::class)->getLandingPayload(),
    ]);
})->name('about');

Route::get('/harga', function () {
    return view('welcome', [
        'pageTitle' => 'Daftar Harga & Paket — Invitation by Ragnala',
        'landingPayload' => app(\App\Services\LandingCatalogService::class)->getLandingPayload(),
    ]);
})->name('pricing');

Route::get('/layanan/undangan-fisik', function () {
    return view('welcome', [
        'pageTitle' => 'Undangan Cetak & Hardcover Mewah (Segera Hadir) — Invitation by Ragnala',
        'landingPayload' => app(\App\Services\LandingCatalogService::class)->getLandingPayload(),
    ]);
})->name('services.physical');

Route::get('/template', function () {
    return view('welcome', [
        'pageTitle' => 'Katalog Desain Template Undangan — Invitation by Ragnala',
        'landingPayload' => app(\App\Services\LandingCatalogService::class)->getLandingPayload(),
    ]);
})->name('templates.catalog');

Route::get('/templates', function () {
    return redirect('/template');
});

// Public Invitation — Guest-facing
Route::get('/u/{slug}', [PublicInvitationController::class, 'show'])->name('invitation.public');
Route::post('/u/{slug}/rsvp', [PublicInvitationController::class, 'rsvp'])->name('invitation.rsvp');
Route::post('/u/{slug}/wish', [PublicInvitationController::class, 'wish'])->name('invitation.wish');

// Template Demo Preview — Visitor / Guest-facing (Public, No Account Required)
Route::get('/demo/{slug}', [PublicInvitationController::class, 'preview'])->name('template.demo');
Route::post('/demo/{slug}/rsvp', [PublicInvitationController::class, 'demoRsvp'])->name('template.demo.rsvp');
Route::post('/demo/{slug}/wish', [PublicInvitationController::class, 'demoWish'])->name('template.demo.wish');

// Client PIN Portal — Done-for-You ("Terima Jadi") Couple Portal
Route::prefix('portal/{slug}')
    ->name('portal.')
    ->group(function () {
        Route::get('/', [ClientPortalController::class, 'show'])->name('show');
        Route::post('/unlock', [ClientPortalController::class, 'unlock'])->name('unlock');
        Route::post('/logout', [ClientPortalController::class, 'logout'])->name('logout');
        Route::post('/guests', [ClientPortalController::class, 'saveGuest'])->name('guests.save');
        Route::delete('/guests/{guest}', [ClientPortalController::class, 'deleteGuest'])->name('guests.delete');
        Route::post('/wishes/{wish}/pin', [ClientPortalController::class, 'toggleWishPin'])->name('wishes.pin');
        Route::delete('/wishes/{wish}', [ClientPortalController::class, 'deleteWish'])->name('wishes.delete');
        Route::post('/basic', [ClientPortalController::class, 'updateBasic'])->name('basic');
        Route::post('/wa-template', [ClientPortalController::class, 'updateWaTemplate'])->name('wa-template');
    });

/*
|--------------------------------------------------------------------------
| Dashboard Root Route
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [Customer\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:customer'])
    ->name('dashboard');

Route::get('/dashboard/home', function () {
    return redirect()->route('dashboard');
})->middleware(['auth', 'role:customer'])->name('customer.dashboard');

/*
|--------------------------------------------------------------------------
| Customer Dashboard Routes  (auth + verified + role:customer)
|--------------------------------------------------------------------------
*/
Route::prefix('dashboard')
    ->name('customer.')
    ->middleware(['auth', 'verified', 'role:customer'])
    ->group(function () {
        // Invitations (Customer-only list & purchase flow)
        Route::resource('invitations', Customer\InvitationController::class)
            ->only(['index', 'create', 'store']);

        // Wallet & Top-up
        Route::get('wallet', [Customer\TopupController::class, 'index'])->name('wallet.index');
        Route::get('wallet/topup', [Customer\TopupController::class, 'create'])->name('wallet.topup');
        Route::post('wallet/topup', [Customer\TopupController::class, 'store'])->name('wallet.topup.store');
    });

Route::prefix('dashboard')
    ->name('customer.')
    ->middleware(['auth', 'verified', 'role:customer,admin'])
    ->group(function () {
        // Invitation Editor & Module AJAX Endpoints (accessible by Owner or Admin for Concierge)
        Route::resource('invitations', Customer\InvitationController::class)
            ->only(['show', 'edit', 'update']);
        Route::post('invitations/{invitation}/publish', [Customer\InvitationController::class, 'publish'])
            ->name('invitations.publish');
        Route::post('invitations/{invitation}/unpublish', [Customer\InvitationController::class, 'unpublish'])
            ->name('invitations.unpublish');

        Route::post('invitations/{invitation}/basic', [Customer\InvitationController::class, 'updateBasic'])->name('invitations.basic');
        Route::post('invitations/{invitation}/sections', [Customer\InvitationController::class, 'updateSections'])->name('invitations.sections');
        Route::post('invitations/{invitation}/couples', [Customer\InvitationController::class, 'updateCouples'])->name('invitations.couples');
        Route::post('invitations/{invitation}/events', [Customer\InvitationController::class, 'saveEvent'])->name('invitations.events.save');
        Route::delete('invitations/{invitation}/events/{event}', [Customer\InvitationController::class, 'deleteEvent'])->name('invitations.events.delete');
        Route::post('invitations/{invitation}/stories', [Customer\InvitationController::class, 'saveStory'])->name('invitations.stories.save');
        Route::delete('invitations/{invitation}/stories/{story}', [Customer\InvitationController::class, 'deleteStory'])->name('invitations.stories.delete');
        Route::post('invitations/{invitation}/galleries', [Customer\InvitationController::class, 'saveGallery'])->name('invitations.galleries.save');
        Route::delete('invitations/{invitation}/galleries/{gallery}', [Customer\InvitationController::class, 'deleteGallery'])->name('invitations.galleries.delete');
        Route::post('invitations/{invitation}/gifts', [Customer\InvitationController::class, 'saveGift'])->name('invitations.gifts.save');
        Route::delete('invitations/{invitation}/gifts/{gift}', [Customer\InvitationController::class, 'deleteGift'])->name('invitations.gifts.delete');
        Route::post('invitations/{invitation}/guests', [Customer\InvitationController::class, 'saveGuest'])->name('invitations.guests.save');
        Route::delete('invitations/{invitation}/guests/{guest}', [Customer\InvitationController::class, 'deleteGuest'])->name('invitations.guests.delete');
        Route::post('invitations/{invitation}/wa-template', [Customer\InvitationController::class, 'updateWaTemplate'])->name('invitations.wa-template');
        Route::post('invitations/{invitation}/wishes/{wish}/toggle-pin', [Customer\InvitationController::class, 'toggleWishPin'])->name('invitations.wishes.pin');
        Route::delete('invitations/{invitation}/wishes/{wish}', [Customer\InvitationController::class, 'deleteWish'])->name('invitations.wishes.delete');
    });

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes  (auth + role:admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Top-up Management
        Route::get('topups', [Admin\TopupController::class, 'index'])->name('topups.index');
        Route::get('topups/{topupRequest}', [Admin\TopupController::class, 'show'])->name('topups.show');
        Route::post('topups/{topupRequest}/approve', [Admin\TopupController::class, 'approve'])->name('topups.approve');
        Route::post('topups/{topupRequest}/reject', [Admin\TopupController::class, 'reject'])->name('topups.reject');

        // Template Catalog & Landing Page Settings
        Route::get('templates', [Admin\TemplateController::class, 'index'])->name('templates.index');
        Route::post('templates', [Admin\TemplateController::class, 'store'])->name('templates.store');
        Route::put('templates/{template}', [Admin\TemplateController::class, 'update'])->name('templates.update');
        Route::post('templates/{template}/toggle', [Admin\TemplateController::class, 'toggleActive'])->name('templates.toggle');
        Route::post('landing-settings', [Admin\TemplateController::class, 'updateLandingSettings'])->name('landing-settings.update');

        // Master Kategori Template (Induk & Sub-Kategori)
        Route::get('categories', [Admin\TemplateCategoryController::class, 'index'])->name('categories.index');
        Route::post('categories', [Admin\TemplateCategoryController::class, 'store'])->name('categories.store');
        Route::put('categories/{category}', [Admin\TemplateCategoryController::class, 'update'])->name('categories.update');
        Route::post('categories/{category}/toggle', [Admin\TemplateCategoryController::class, 'toggleActive'])->name('categories.toggle');
        Route::delete('categories/{category}', [Admin\TemplateCategoryController::class, 'destroy'])->name('categories.destroy');

        // Concierge ("Terima Jadi") Invitations & Client PIN Management
        Route::get('invitations', [Admin\InvitationController::class, 'index'])->name('invitations.index');
        Route::post('invitations', [Admin\InvitationController::class, 'store'])->name('invitations.store');
        Route::post('invitations/{invitation}/pin', [Admin\InvitationController::class, 'updatePin'])->name('invitations.pin');
        Route::post('invitations/{invitation}/transfer', [Admin\InvitationController::class, 'transferOwner'])->name('invitations.transfer');
    });

/*
|--------------------------------------------------------------------------
| Auth Redirect — redirect /home for admin users to /admin
|--------------------------------------------------------------------------
*/
Route::get('/home', function () {
    if (auth()->user()?->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('dashboard');
})->middleware('auth')->name('home');

require __DIR__ . '/auth.php';
