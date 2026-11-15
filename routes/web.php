<?php

use App\Http\Controllers\Admin;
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
    return view('welcome', ['pageTitle' => 'Gempita Invitation — Setiap Kabar Bahagia Layak Dirayakan dengan Meriah']);
})->name('home');

Route::get('/tentang', function () {
    return view('welcome', ['pageTitle' => 'Tentang Kami — Dari Berkah Bahagia Menjadi Gempita Invitation']);
})->name('about');

Route::get('/harga', function () {
    return view('welcome', ['pageTitle' => 'Daftar Harga & Paket — Gempita Invitation']);
})->name('pricing');

Route::get('/layanan/undangan-fisik', function () {
    return view('welcome', ['pageTitle' => 'Undangan Cetak & Hardcover Mewah (Segera Hadir) — Gempita Invitation']);
})->name('services.physical');

Route::get('/template', function () {
    return view('welcome', ['pageTitle' => 'Katalog Desain Template Undangan — Gempita Invitation']);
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
        // Invitations
        Route::resource('invitations', Customer\InvitationController::class)
            ->except(['destroy']);
        Route::post('invitations/{invitation}/publish', [Customer\InvitationController::class, 'publish'])
            ->name('invitations.publish');
        Route::post('invitations/{invitation}/unpublish', [Customer\InvitationController::class, 'unpublish'])
            ->name('invitations.unpublish');

        // Invitation Module AJAX Endpoints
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
        Route::post('invitations/{invitation}/wishes/{wish}/toggle-pin', [Customer\InvitationController::class, 'toggleWishPin'])->name('invitations.wishes.pin');
        Route::delete('invitations/{invitation}/wishes/{wish}', [Customer\InvitationController::class, 'deleteWish'])->name('invitations.wishes.delete');

        // Wallet & Top-up
        Route::get('wallet', [Customer\TopupController::class, 'index'])->name('wallet.index');
        Route::get('wallet/topup', [Customer\TopupController::class, 'create'])->name('wallet.topup');
        Route::post('wallet/topup', [Customer\TopupController::class, 'store'])->name('wallet.topup.store');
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
