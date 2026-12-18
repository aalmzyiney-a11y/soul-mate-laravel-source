<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ItemVariantController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SelectionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// الصفحة العامة للزوار
Route::get('/', [HomeController::class, 'index'])->name('home');

// لوحة الإدارة على رابط خاص، محمية بتسجيل الدخول وصلاحية المدير
Route::prefix('soul-admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->except('show');
        Route::post('/categories/{category}/move', [CategoryController::class, 'move'])->name('categories.move');
        Route::post('/categories/{category}/toggle', [CategoryController::class, 'toggle'])->name('categories.toggle');

        Route::resource('items', MenuItemController::class)->except('show');
        Route::post('/items/{item}/move', [MenuItemController::class, 'move'])->name('items.move');
        Route::post('/items/{item}/variants', [ItemVariantController::class, 'store'])->name('items.variants.store');
        Route::put('/items/{item}/variants/{variant}', [ItemVariantController::class, 'update'])->name('items.variants.update');
        Route::delete('/items/{item}/variants/{variant}', [ItemVariantController::class, 'destroy'])->name('items.variants.destroy');

        Route::get('/review', [ReviewController::class, 'index'])->name('review.index');
        Route::post('/review/{item}/confirm', [ReviewController::class, 'confirm'])->name('review.confirm');
        Route::delete('/review/{item}', [ReviewController::class, 'destroy'])->name('review.destroy');

        Route::get('/selections/{type}', [SelectionController::class, 'index'])->name('selections.index');
        Route::post('/selections/{type}', [SelectionController::class, 'store'])->name('selections.store');
        Route::post('/selections/{type}/{id}/move', [SelectionController::class, 'move'])->whereNumber('id')->name('selections.move');
        Route::post('/selections/{type}/{id}/toggle', [SelectionController::class, 'toggle'])->whereNumber('id')->name('selections.toggle');
        Route::delete('/selections/{type}/{id}', [SelectionController::class, 'destroy'])->whereNumber('id')->name('selections.destroy');

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
        Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
    });
});
