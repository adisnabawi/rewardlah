<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PointsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RedeemController;
use Illuminate\Support\Facades\Route;

// Public marketing page: features, levels and FAQ.
Route::view('/', 'landing')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login/verify', [AuthController::class, 'verify'])
        ->middleware('throttle:login')
        ->name('login.verify');

    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])
        ->middleware('throttle:password-reset')
        ->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])
        ->middleware('throttle:password-reset')
        ->name('password.update');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register/store', [AuthController::class, 'registerCompany'])
        ->middleware('throttle:register')
        ->name('register.store');
});

Route::middleware('auth')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    Route::put('/', [ProfileController::class, 'update'])->middleware('throttle:actions')->name('update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->middleware('throttle:actions')->name('password');
    Route::delete('/avatar', [ProfileController::class, 'destroyAvatar'])->name('avatar.destroy');
});

// Logout must be a POST so it cannot be triggered cross-site (CSRF-protected).
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->name('dashboard.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('index');
    Route::get('/mypoints', [DashboardController::class, 'mypoints'])->name('mypoints');
    Route::get('/leaderboard', [DashboardController::class, 'leaderboard'])->name('leaderboard');

    Route::post('/points/send', [PointsController::class, 'send'])
        ->middleware('throttle:actions')
        ->name('points.send');

    Route::get('/redeem', [RedeemController::class, 'index'])->name('redeem');
    Route::post('/redeem/add', [RedeemController::class, 'redeem'])
        ->middleware('throttle:actions')
        ->name('redeem.add');

    Route::get('/mentor', [MentorController::class, 'index'])->name('mentor');
    Route::post('/mentor/book', [MentorController::class, 'book'])
        ->middleware('throttle:actions')
        ->name('mentor.book');
    Route::get('/mentor/book/list', [MentorController::class, 'list'])->name('mentor.book.list');

    // Company administration (level 1 users only).
    Route::middleware('can:admin')->group(function () {
        Route::get('/employee', [EmployeeController::class, 'index'])->name('employee');
        Route::get('/employee/create', [EmployeeController::class, 'create'])->name('employee.create');
        Route::post('/employee/store', [EmployeeController::class, 'store'])->name('employee.store');

        Route::get('/department', [DepartmentController::class, 'index'])->name('department');
        Route::get('/department/create', [DepartmentController::class, 'create'])->name('department.create');
        Route::post('/department/store', [DepartmentController::class, 'store'])->name('department.store');

        Route::get('/product', [ProductController::class, 'index'])->name('product');
        Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
        Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
        Route::post('/product/add', [ProductController::class, 'add'])->name('product.add');
    });
});
