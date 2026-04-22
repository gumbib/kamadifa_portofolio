<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\adminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/lang/web/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'id'])) {
        session()->put('web_locale', $locale);
    }
    return back();
})->name('lang.web');

Route::get('/lang/admin/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'id'])) {
        session()->put('admin_locale', $locale);
    }
    return back();
})->name('lang.admin')->middleware('auth');


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', [adminController::class, 'dashboard'])
    ->middleware(['auth'])->name('dashboard');

Route::get('/admin/search', [adminController::class, 'search'])
    ->middleware(['auth'])->name('admin.search');

Route::get('/admin', function () {
    return redirect()->route('dashboard');
})->middleware(['auth'])->name('admin');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/home_banner.php';
require __DIR__.'/about.php';
require __DIR__.'/portfolio.php';
require __DIR__.'/blog.php';
require __DIR__.'/contact.php';
require __DIR__.'/award.php';
