<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PollController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\User\UserController as UserDashboardController;
use App\Http\Controllers\User\VoteController;

// 🏠 Home Page - PUBLIC
Route::get('/', [HomeController::class, 'index'])->name('home');

// ========================
// 🔐 AUTH ROUTES - GUEST ONLY
// ========================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ========================
// 👤 USER ROUTES - AUTH ONLY
// ========================
// routes/web.php


Route::middleware('auth')->group(function () {
    Route::prefix('user')->name('user.')->group(function () {
        
        // --- 1. Dashboard & Profile ---
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [UserDashboardController::class, 'profile'])->name('profile');
        
        // --- 2. User Polling Management ---
        // GUNAKAN VoteController, bukan UserDashboardController
        Route::get('/polling-management', [VoteController::class, 'availablePolls'])->name('polling-management');
        
        
        // --- 3. Voting & Results ---
        Route::get('/vote/{poll}', [VoteController::class, 'show'])->name('vote.show');
        Route::post('/vote/{poll}', [VoteController::class, 'store'])->name('vote.store');
        Route::get('/vote/{poll}/result', [VoteController::class, 'result'])->name('vote.result');
        

        // --- 4. Other User Settings ---
        Route::get('/reset-password', [UserDashboardController::class, 'resetPassword'])->name('reset-password');
    });
});


// ========================
// 🛠️ ADMIN ROUTES - AUTH ONLY
// ========================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // --- Dashboard ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');

    // --- User Management (Resource & Soft Deletes) ---
    // Menggunakan Route::resource untuk 7 method CRUD (index, create, store, show, edit, update, destroy)
    Route::resource('user-management', AdminUserController::class)->except(['show']); // Asumsi 'show' tidak perlu

    // Static/Custom Routes (Soft Deletes & Export) - Diletakkan sebelum Route::resource untuk menghindari konflik ID
    Route::get('/users/trash', [AdminUserController::class, 'trash'])->name('users.trash');
    Route::post('/users/{id}/restore', [AdminUserController::class, 'restore'])->name('users.restore');
    Route::delete('/users/{id}/force-delete', [AdminUserController::class, 'forceDelete'])->name('users.force-delete');
    Route::patch('/user-management/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('user-management.toggle-status');
    Route::get('/users/export/excel', [AdminUserController::class, 'exportExcel'])->name('users.export.excel');
    Route::get('/users/export/csv', [AdminUserController::class, 'exportCsv'])->name('users.export.csv');


    // --- Polling Management (Resource & Soft Deletes) ---
    Route::resource('polls', PollController::class); // Membuat 7 route CRUD dasar

    // Static/Custom Routes (Soft Deletes & Export) - Diletakkan sebelum Route::resource
    Route::get('/polls/trash', [PollController::class, 'trash'])->name('polls.trash');
    Route::post('/polls/{id}/restore', [PollController::class, 'restore'])->name('polls.restore');
    Route::delete('/polls/{id}/force-delete', [PollController::class, 'forceDelete'])->name('polls.force-delete');
    Route::get('/polls/export/excel', [PollController::class, 'exportExcel'])->name('polls.export.excel');
    Route::get('/polls/export/csv', [PollController::class, 'exportCsv'])->name('polls.export.csv');


    // --- Categories Management (Resource & Soft Deletes) ---
    Route::resource('categories', CategoryController::class); // Membuat 7 route CRUD dasar

    // Static/Custom Routes (Soft Deletes & Export) - Diletakkan sebelum Route::resource
    Route::get('/categories/trash', [CategoryController::class, 'trash'])->name('categories.trash');
    Route::post('/categories/{id}/restore', [CategoryController::class, 'restore'])->name('categories.restore');
    Route::delete('/categories/{id}/force-delete', [CategoryController::class, 'forceDelete'])->name('categories.force-delete');
    Route::get('/categories/export/excel', [CategoryController::class, 'exportExcel'])->name('categories.export.excel');
    Route::get('/categories/export/csv', [CategoryController::class, 'exportCsv'])->name('categories.export.csv');

    
    

    // --- Polling Database View ---
    Route::view('/polling-database', 'admin.polling-database')->name('polling-database');
});

// ========================
// 🚪 LOGOUT - HANYA POST
// ========================
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
