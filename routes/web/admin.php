<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\IndexController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\AccessController;
use App\Http\Controllers\Admin\SettingController;

Route::get('/', [IndexController::class, 'index'])->name('index');
Route::resource('/user', UserController::class)->except('show');
Route::resource('/product', ProductController::class)->except('show');
Route::post('/product/sub-category/{category}', [ProductController::class, 'loadSubCategory']);
Route::post('/brand/create', [ProductController::class, 'createBrand'])->name('create.brand');
Route::post('/color/create', [ProductController::class, 'createColor'])->name('create.color');
Route::post('/size/create', [ProductController::class, 'createSize'])->name('create.size');
Route::get('/product/{product}/gallery', [ProductController::class, 'gallery'])->name('product.gallery');
Route::post('/product/{product}/gallery', [ProductController::class, 'storeGallery']);
Route::delete('/product/{product}/productImage/{image}', [ProductController::class, 'deleteImage']);
Route::get('/product/{product}/review', [ProductController::class, 'review'])->name('product.review');
Route::post('/product/{product}/review', [ProductController::class, 'storeReview']);
Route::patch('/product/review/{review}', [ProductController::class, 'editReview']);
Route::delete('/product/{product}/review/{review}', [ProductController::class, 'deleteReview']);
Route::patch('/product/{product}/special', [ProductController::class, 'makeSpecial'])->name('product.make-special');
Route::patch('/product/{product}/remove-special', [ProductController::class, 'removeSpecial'])->name('product.remove-special');

Route::resource('/comment', CommentController::class)->only(['index', 'destroy']);
Route::patch('/comment/{comment}/approve', [CommentController::class, 'approve'])->name('comment.approve');

// roles & permissions (superusers only, checked in the controller)
Route::prefix('access')->name('access.')->controller(AccessController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/users/{user}', 'editUser')->name('user.edit');
    Route::put('/users/{user}', 'updateUser')->name('user.update');
    Route::get('/roles', 'roles')->name('roles');
    Route::get('/roles/create', 'createRole')->name('role.create');
    Route::post('/roles', 'storeRole')->name('role.store');
    Route::get('/roles/{role}/edit', 'editRole')->name('role.edit');
    Route::put('/roles/{role}', 'updateRole')->name('role.update');
    Route::delete('/roles/{role}', 'destroyRole')->name('role.destroy');
});

// site settings
Route::prefix('setting')->name('setting.')->controller(SettingController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::put('/', 'update')->name('update');
    Route::post('/reset', 'reset')->name('reset');
});
