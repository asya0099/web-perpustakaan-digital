<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BorrowingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\User\CatalogController;
use App\Http\Controllers\User\FavoriteController;
use App\Http\Controllers\User\BorrowingController as UserBorrowingController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. RUTE HALAMAN UTAMA & KATALOG (UMUM)
// ==========================================
Route::get('/', function () {
    $books = \App\Models\Book::latest()->take(8)->get();
    return view('welcome', compact('books'));
})->name('welcome');

Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/{id}', [CatalogController::class, 'show'])->name('catalog.show');

Route::get('/clear-from', function() {
    $history = session('nav_history', []);
    $destination = array_pop($history); // ambil halaman terakhir
    session(['nav_history' => $history]); // simpan sisanya
    
    return redirect($destination ?? route('welcome'));
})->name('clear.from');

Route::get('/contact', function () {
    return redirect(route('welcome') . '#kontak');
})->name('contact');


// ==========================================
// 2. RUTE OTENTIKASI (GUEST / TAMU)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ==========================================
// 3. RUTE USER BIASA (MEMBER)
// ==========================================
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {

    Route::get('/dashboard', function () {
        $bukuFavorit = \App\Models\Favorite::with('book')
            ->where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->latest()
            ->get();

        $riwayatPeminjaman = \App\Models\Borrowing::with('book')
            ->where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->latest()
            ->get();

        return view('user.dashboard', compact('bukuFavorit', 'riwayatPeminjaman'));
    })->name('dashboard');

    Route::post('/favorites/{bookId}', [FavoriteController::class, 'toggle'])
        ->name('favorites.toggle');

    Route::post('/borrow/{bookId}', [UserBorrowingController::class, 'store'])
        ->name('borrow');

});


// ==========================================
// 4. RUTE KHUSUS ADMIN
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::resource('books', BookController::class);
    Route::resource('categories', CategoryController::class);

    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings');
    Route::post('/borrowings/{id}/approve', [BorrowingController::class, 'approve'])->name('borrowings.approve');
    Route::post('/borrowings/{id}/returned', [BorrowingController::class, 'returned'])->name('borrowings.returned');
    Route::delete('/borrowings/{id}', [BorrowingController::class, 'destroy'])->name('borrowings.destroy');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');

});