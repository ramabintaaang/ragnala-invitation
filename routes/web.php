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
    return view('welcome');
});

// Public Invitation — Guest-facing
Route::get('/u/{slug}', [PublicInvitationController::class, 'show'])->name('invitation.public');
Route::post('/u/{slug}/rsvp', [PublicInvitationController::class, 'rsvp'])->name('invitation.rsvp');
Route::post('/u/{slug}/wish', [PublicInvitationController::class, 'wish'])->name('invitation.wish');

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
