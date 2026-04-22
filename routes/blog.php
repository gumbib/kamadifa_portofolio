<?php


use App\Http\Controllers\blogCategoryController;
use App\Http\Controllers\blogController;
use App\Http\Controllers\portfolioController;
use App\Models\blogModel;
use App\Models\portfolioModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// back-end routes – blog category
Route::middleware(['auth'])->prefix('admin')->controller(blogController::class)->group(function (){
    Route::get('blog_category', function () {
        return view('admin.blog.categories.category_add', [
            'categories' => DB::table('blog_category')->get()
        ]);
    })->name('blog-category-add');
    Route::post('blog_category_create', 'blogCategoryCreate')->name('blog-category-create');
    Route::post('blog_category_update', 'blogCategoryUpdate')->name('blog-category-update');
    Route::post('blog_category_remove', 'blogCategoryRemove')->name('blog-category-remove');
});

// back-end routes
Route::middleware(['auth'])->prefix('admin')->controller(blogController::class)->group(function (){
    Route::get('blog', function () {
        $data = blogModel::join('blog_category', 'blog.category_id', '=', 'blog_category.id')
            ->select('blog.id as post_id', 'blog.title', 'blog.image', 'blog_category.name')
            ->get();
        return view('admin.blog.blog_default', ['data' => $data]);
    })->name('blog-show');
    Route::get('blog_add', function () {
        return view('admin.blog.blog_add', [
            'categories' => DB::table('blog_category')->get()
        ]);
    })->name('blog-add');
    Route::post('blog_create', 'blogCreate')->name('blog-create');
    Route::get('blog_edit/{id}', 'blogEdit')->name('blog-edit');
    Route::post('blog_update', 'blogUpdate')->name('blog-update');
    Route::post('blog_remove', 'blogRemove')->name('blog-remove');
});

// front-end routes
Route::controller(blogController::class)->group(function (){
    Route::get('/blog', 'HomeBlog')->name('blog.list'); 

    Route::get('/blog_details/{id}', 'BlogDetails')->name('blog.details');

});
