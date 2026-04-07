<?php

use App\Http\Controllers\Admin\AdminContentController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MyBookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SwapRequestController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

// Authenticated User Routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // My Books
    Route::get('/my-books', [MyBookController::class, 'index'])->name('my-books.index');
    Route::get('/my-books/create', [MyBookController::class, 'create'])->name('my-books.create');
    Route::post('/my-books', [MyBookController::class, 'store'])->name('my-books.store');
    Route::get('/my-books/{book}/edit', [MyBookController::class, 'edit'])->name('my-books.edit');
    Route::put('/my-books/{book}', [MyBookController::class, 'update'])->name('my-books.update');
    Route::delete('/my-books/{book}', [MyBookController::class, 'destroy'])->name('my-books.destroy');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{book}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Swap Requests
    Route::get('/swap-requests', [SwapRequestController::class, 'index'])->name('swap-requests.index');
    Route::post('/swap-requests', [SwapRequestController::class, 'store'])->name('swap-requests.store');
    Route::patch('/swap-requests/{swapRequest}/accept', [SwapRequestController::class, 'accept'])->name('swap-requests.accept');
    Route::patch('/swap-requests/{swapRequest}/reject', [SwapRequestController::class, 'reject'])->name('swap-requests.reject');
    Route::patch('/swap-requests/{swapRequest}/cancel', [SwapRequestController::class, 'cancel'])->name('swap-requests.cancel');
    Route::get('/swap-requests/{swapRequest}/completed', [SwapRequestController::class, 'completed'])->name('swap-requests.completed');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/toggle-ban', [AdminUserController::class, 'toggleBan'])->name('users.toggle-ban');
    Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.update-role');
    Route::get('/content', [AdminContentController::class, 'index'])->name('content.index');
    Route::post('/genres', [AdminContentController::class, 'storeGenre'])->name('genres.store');
    Route::put('/genres/{genre}', [AdminContentController::class, 'updateGenre'])->name('genres.update');
    Route::delete('/genres/{genre}', [AdminContentController::class, 'destroyGenre'])->name('genres.destroy');
    Route::post('/authors', [AdminContentController::class, 'storeAuthor'])->name('authors.store');
    Route::put('/authors/{author}', [AdminContentController::class, 'updateAuthor'])->name('authors.update');
    Route::delete('/authors/{author}', [AdminContentController::class, 'destroyAuthor'])->name('authors.destroy');
});

require __DIR__.'/auth.php';
