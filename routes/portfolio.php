<?php


use App\Http\Controllers\portfolioController;
use App\Models\portfolioModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// back-end routes – portfolio category
Route::middleware(['auth'])->prefix('admin')->controller(portfolioController::class)->group(function (){
    Route::get('portfolio_category', function () {
        return view('admin.portfolio.categories.category_add', [
            'categories' => DB::table('portfolio_category')->get()
        ]);
    })->name('portfolio-category-add');
    Route::post('portfolio_category_create', 'portfolioCategoryCreate')->name('portfolio-category-create');
    Route::post('portfolio_category_update', 'portfolioCategoryUpdate')->name('portfolio-category-update');
    Route::post('portfolio_category_remove', 'portfolioCategoryRemove')->name('portfolio-category-remove');
});

// back-end routes
Route::middleware(['auth'])->prefix('admin')->controller(portfolioController::class)->group(function (){
    Route::get('portfolio', function () {
        $data = portfolioModel::with('category')->get()->map(function ($item) {
            $item->Portfolio_id = $item->id;
            $item->category_name = optional($item->category)->category_name ?? '-';
            return $item;
        });
        return view('admin.portfolio.portfolio_default', ['data' => $data]);
    })->name('portfolio-show');
    Route::post('portfolio/delete', 'portfolioRemove')->name('portfolio-remove');
    Route::get('portfolio/edit/{id}', 'portfolioEdit')->name('portfolio-edit');
    Route::post('portfolio/update', 'portfolioUpdate')->name('portfolio-update');
    Route::get('portfolio/add', function () {
        return view('admin.portfolio.portfolio_add', [
            'categories' => DB::table('portfolio_category')->select('id', 'category_name')->get()
        ]);
    })->name('portfolio-add');
    Route::post('portfolio/create', 'portfolioCreate')->name('portfolio-create');
});

// front-end routes
Route::controller(portfolioController::class)->group(function (){
    
    // Halaman List Portfolio (Ini sudah oke, tapi bisa dirapikan)
    Route::get('/portfolio', function() {
        return view('frontend.pages.portfolio.portfolio', [
            'data' => portfolioModel::all(),
            'categories' => DB::table('portfolio_category')->get()
        ]);
    })->name('portfolio-full-page');

    // Halaman Detail Portfolio (INI YANG KITA UBAH)
    // Kita ubah jadi 'get' dan arahkan ke fungsi 'portfolioDetails' di controller
    Route::get('/portfolio_details/{id}', 'portfolioDetails')->name('portfolio-details-page');

    Route::get('/portfolio_details_latest/show', 'latestProject')->name('portfolio-details-page-latest');

});
