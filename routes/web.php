<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// 1. Route có tham số động {page}
Route::get('/articles/page/{page}', function ($page) {
    return "Trang bài viết số: " . (int)$page;
})->whereNumber('page')->name('articles.page');

// 2. Route có tham số tùy chọn {slug?} + regex
Route::get('/articles/slug/{slug?}', function ($slug = 'khong-co-slug') {
    return "Slug: " . $slug;
})->where('slug', '[a-z0-9-]+');

// 3. Route group với prefix admin
Route::prefix('admin')->group(function () {
    Route::get('/articles', function () {
        return "Quản trị bài viết";
    })->name('admin.articles.index');
});

use App\Http\Controllers\ArticleController;

Route::resource('articles', ArticleController::class);

use App\Models\Article;

Route::get('/articles/show/{article}', function ($article) {
    return "Chi tiết bài viết: #{$article->id} - {$article->title}";
});

Route::delete('/articles/{id}', function ($id) {
    // Tạm demo, chưa cần DB
    return "Bài viết #$id đã bị xoá thành công!";
})->name('articles.destroy');
