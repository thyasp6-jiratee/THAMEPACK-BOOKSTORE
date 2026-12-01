<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\MessageController;

// ==========================================
// 1. ROUTE PUBLIK
// ==========================================
Route::get('/', function () {
    $books = \App\Models\Book::latest()->take(8)->get();
    return view('home', compact('books'));
})->name('home');;

Route::get('/about', function () {
    return view('pages.about');
})->name('about');


// ==========================================
// 2. ROUTE DASHBOARD (Cek Role Admin/User)
// ==========================================
Route::get('/dashboard', function () {
    $books = \App\Models\Book::latest()->take(8)->get(); 
    
    // Jika Admin, tampilkan dashboard admin
    if (auth()->user()->role === 'admin') {
        return view('dashboard', compact('books')); 
    }
    
    // Jika User, tampilkan dashboard user
    return view('dashboard-user', compact('books')); 
})->middleware(['auth', 'verified'])->name('dashboard');


// ==========================================
// 3. ROUTE USER (Harus Login)
// ==========================================
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Kontak
    Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
    
    // Buku & Pencarian
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    
    // Keranjang (Cart)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    
    // Checkout
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success/{orderId}', [CheckoutController::class, 'success'])->name('checkout.success');

    // Riwayat Transaksi User
    Route::get('/history', [OrderHistoryController::class, 'index'])->name('history.index');
});


// ==========================================
// 4. ROUTE ADMIN (Harus Login & Role Admin)
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // List User
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    
    // Pesanan
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    
    // Pesan Masuk (Pakai MessageController)
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');

    // CRUD Kategori & Buku Admin
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class)->except(['create', 'edit', 'update', 'show']);
    Route::resource('books', App\Http\Controllers\Admin\BookController::class)->except(['edit', 'update', 'show']);
});

require __DIR__.'/auth.php';