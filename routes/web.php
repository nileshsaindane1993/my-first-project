<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use InertiaUI\Notifications\Inbox;

Route::inertia('/', 'Welcome')->name('home');

Route::inertiaNotifications();

Route::get('/notifications', function () {
    return Inertia::render('Notifications', Inbox::page());
})->middleware('auth');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('Dashboard', [
            'total_users' => User::count(),
            'total_categories' => Category::query()->where('status', true)->count(),
            'total_products' => Product::query()->where('status', true)->count(),
        ]);
    })->name('dashboard');

    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class);
});

require __DIR__.'/settings.php';
