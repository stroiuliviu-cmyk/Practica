<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

// === Pagini publice ===
Route::get('/',         [HomeController::class, 'index'])->name('home');
Route::get('/despre',   [HomeController::class, 'despre'])->name('despre');

Route::get('/catalog',          [CatalogController::class, 'index'])->name('catalog');
Route::get('/produs/{slug}',    [CatalogController::class, 'produs'])->name('produs');

// === Coș ===
Route::get   ('/cos',        [CartController::class, 'index']) ->name('cart.index');
Route::post  ('/cos/adauga', [CartController::class, 'add'])   ->name('cart.add');
Route::post  ('/cos/update', [CartController::class, 'update'])->name('cart.update');
Route::post  ('/cos/sterge', [CartController::class, 'remove'])->name('cart.remove');
Route::post  ('/cos/goleste',[CartController::class, 'clear']) ->name('cart.clear');

// === Checkout ===
Route::get ('/checkout',         [CheckoutController::class, 'show']   )->name('checkout.show');
Route::post('/checkout',         [CheckoutController::class, 'place']  )->name('checkout.place');
Route::get ('/checkout/succes',  [CheckoutController::class, 'success'])->name('checkout.success');

// === Contact (3 mesaje/min protecție anti-spam) ===
Route::get ('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:3,1')->name('contact.send');

// === Cont client (autentificat) ===
Route::middleware('auth')->group(function () {
    Route::get ('/cont',            [ContController::class, 'index'])->name('cont');
    Route::patch('/cont/profil',    [ContController::class, 'updateProfile' ])->name('cont.profile');
    Route::patch('/cont/parola',    [ContController::class, 'updatePassword'])->name('cont.password');
});

// === Pagini legale ===
Route::get('/termeni',           [LegalController::class, 'termeni'])         ->name('legal.termeni');
Route::get('/confidentialitate', [LegalController::class, 'confidentialitate'])->name('legal.confidentialitate');
Route::get('/retur',             [LegalController::class, 'retur'])           ->name('legal.retur');
Route::get('/livrare',           [LegalController::class, 'livrare'])         ->name('legal.livrare');
Route::get('/faq',               [LegalController::class, 'faq'])             ->name('legal.faq');

// === SEO ===
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt',  [SeoController::class, 'robots'])->name('robots');

// === Rute auth Breeze (login/register/forgot/etc.) ===
require __DIR__.'/auth.php';
