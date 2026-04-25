<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PenaltyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (require authentication)
Route::middleware('auth')->group(function () {
    // Book Routes
    Route::resource('books', BookController::class)->except(['show']);

    // Member Routes
    Route::resource('members', MemberController::class)->except(['show']);

    // Borrowing Routes
    Route::resource('borrowings', BorrowingController::class)->except(['show']);

    // Penalty Routes
    Route::resource('penalties', PenaltyController::class)->except(['show']);

    // Redirect any /dashboard attempts to books
    Route::get('/dashboard', function () {
        return redirect('/books');
    })->name('dashboard');
});

// Welcome page (public)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');