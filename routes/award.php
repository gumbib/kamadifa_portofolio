<?php


use App\Http\Controllers\awardController;
use App\Models\AwardModel;
use Illuminate\Support\Facades\Route;

// back-end routes
Route::middleware(['auth'])->prefix('admin')->controller(awardController::class)->group(function (){
    Route::get('award', function () {
        return view('admin.award.award_default', [
            'data' => AwardModel::latest()->get()
        ]);
    })->name('award-show');
    Route::view('award/add', 'admin.award.award_add')->name('award-add');
    Route::post('award/create', 'awardCreate')->name('award-create');
    Route::get('award/edit/{id}', 'awardEdit')->name('award-edit');
    Route::post('award/update', 'awardUpdate')->name('award-update');
    Route::post('award/delete', 'awardRemove')->name('award-remove');
});

// front-end routes
Route::controller(awardController::class)->group(function (){
    Route::get('/awards', 'HomeAward')->name('award.list');
});
