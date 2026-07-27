<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\EventController as EventAdminController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\PengurusController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\ReviewController;
// Route public
Route::view('/profil', 'profil')->name('profil');
Route::view('/katalog', 'katalog')->name('katalog');
Route::view('/bantuan', 'bantuan')->name('bantuan');
Route::view('/menu', 'menu_utama')->name('menu');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/login/customer', 'auth.customer-login')
    ->name('customer.login');

Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('google.login');

Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

Route::get('/event/{id}', [EventController::class, 'show'])->name('events.show');

Route::middleware('customer')->group(function () {

    Route::get('/checkout/{event}', [CheckoutController::class, 'create'])
        ->name('checkout.create');

    Route::post('/checkout/{event}', [CheckoutController::class, 'store'])
        ->name('checkout.store');

        Route::get('/tes-review', function () {
    return 'TES BERHASIL';
});

Route::get('/review-test/{id}', function ($id) {
    dd($id);
});
    Route::get('/review/{transaction}', [ReviewController::class, 'create'])
        ->name('review.create');

    Route::post('/review/{transaction}', [ReviewController::class, 'store'])
        ->name('review.store');
});

Route::get('/my-ticket/{transaction}', [CheckoutController::class, 'ticket'])->name('ticket.show');

Route::get(
    '/payment/{order_id}',
    [CheckoutController::class, 'payment']
)->name('payment');

Route::get('/success/{order_id}', [\App\Http\Controllers\CheckoutController::class, 'success'])->name('checkout.success');

Route::post('/midtrans/callback', [MidtransWebhookController::class, 'handle']);

// Redirect default login Laravel ke login admin
Route::get('/login', function () {
    return redirect()->route('customer.login');
})->name('login');

// Route admin
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::middleware(['admin'])->group(function () {

        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        });

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('partners', PartnerController::class)->except(['show']);
        Route::resource('events', EventAdminController::class);

        Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');

        Route::resource('jabatan', JabatanController::class);
        Route::resource('pengurus', PengurusController::class);

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});
