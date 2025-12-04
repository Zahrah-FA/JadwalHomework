<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\DeadlineController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController; // PASTIKAN HOME CONTROLLER SUDAH DI-IMPORT

// Arahkan halaman utama ke login (sudah benar)
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // MATA KULIAH
    Route::get('/matakuliah', [MataKuliahController::class, 'index'])->name('matakuliah');
    Route::get('/matakuliah/create', [MataKuliahController::class, 'create'])->name('matakuliah.create');
    Route::post('/matakuliah', [MataKuliahController::class, 'store'])->name('matakuliah.store');
    Route::get('/matakuliah/{id}/edit', [MataKuliahController::class, 'edit'])->name('matakuliah.edit');
    Route::put('/matakuliah/{id}', [MataKuliahController::class, 'update'])->name('matakuliah.update');
    Route::delete('/matakuliah/{id}', [MataKuliahController::class, 'destroy'])->name('matakuliah.destroy');
    Route::get('/matakuliah/check-duplicate', [MataKuliahController::class, 'checkDuplicate'])->name('matakuliah.checkDuplicate');

    // REPORT ROUTES
    Route::get('/matakuliah/{id}/report', [App\Http\Controllers\MataKuliahController::class, 'report'])->name('matakuliah.report');
    Route::get('/matakuliah/{id}/report/pdf', [App\Http\Controllers\MataKuliahController::class, 'downloadPdf'])->name('matakuliah.report.pdf');

    // DEADLINE
    Route::get('/deadline', [DeadlineController::class, 'index'])->name('deadline');
    Route::post('/tugas/{tugas}/complete', [DeadlineController::class, 'markAsCompleted'])->name('tugas.complete');
    Route::get('/tugas/{tugas}/detail', [DeadlineController::class, 'show'])->name('tugas.detail');

    // TUGAS CRUD
    Route::get('/tugas', [TugasController::class, 'listTugas'])->name('tugas');
    Route::get('/tugas/create', [TugasController::class, 'create'])->name('tugas.create');
    Route::post('/tugas', [TugasController::class, 'store'])->name('tugas.store');
    Route::get('/tugas/{id}/edit', [TugasController::class, 'edit'])->name('tugas.edit');
    Route::put('/tugas/{id}', [TugasController::class, 'update'])->name('tugas.update');
    Route::delete('/tugas/{id}', [TugasController::class, 'destroy'])->name('tugas.destroy');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});


// 🆕 Tambahan baru untuk Edit dan Delete
Route::get('/tugas/{id}/edit', [TugasController::class, 'edit'])->name('tugas.edit');
Route::put('/tugas/{id}', [TugasController::class, 'update'])->name('tugas.update');
Route::delete('/tugas/{id}', [TugasController::class, 'destroy'])->name('tugas.destroy');

// HOME TANPA HARUS LOGIN
    Route::get('/home', function () {
        return view('home'); // ganti dengan nama file home kamu
    })->name('public.home');

// ABOUT
    Route::get('/about', function () {
    return view('about');
    })->name('about');

// 🔑 Arahkan root (/) langsung ke halaman login
    Route::get('/', function () {
        return redirect()->route('login');
    });

// Route bawaan Auth (login, register, reset password) (sudah benar)
Auth::routes();

// --- AUTHENTICATED ROUTES GROUP ---
Route::middleware(['auth'])->group(function () {

    // 1. RUTE HOME (Halaman ringkasan setelah login)
    // HARUS menunjuk ke HomeController.
    Route::get('/dashboard', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

    // 2. DASHBOARD
    // Hapus duplikasi. Biarkan hanya satu.
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 3. MATA KULIAH (CRUD)
    Route::get('/matakuliah', [MataKuliahController::class, 'index'])->name('matakuliah');
    Route::get('/matakuliah/create', [MataKuliahController::class, 'create'])->name('matakuliah.create');
    Route::post('/matakuliah', [MataKuliahController::class, 'store'])->name('matakuliah.store');

    // 4. DEADLINE
    Route::get('/deadline', [DeadlineController::class, 'index'])->name('deadline');
    // Toggle Tugas Complete
    Route::post('/tugas/{tugas}/complete', [DeadlineController::class, 'markAsCompleted'])->name('tugas.complete');

    // 5. TUGAS (List & Create)
    Route::get('/tugas', [TugasController::class, 'listTugas'])->name('tugas');
    // Sebaiknya rute create berada di bawah nama resource yang jelas
    Route::get('/tugas/create', [TugasController::class, 'create'])->name('tugas.create'); // Ubah dari /create menjadi /tugas/create
    Route::post('/tugas', [TugasController::class, 'store'])->name('tugas.store');

    // 6. PROFILE
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 7. PROFILE SETTINGS
    Route::get('/profile/settings', [ProfileController::class, 'showSettings'])->name('profile.settings');
    Route::post('/profile/settings', [ProfileController::class, 'updateSettings'])->name('profile.settings.update');

    // 8. NOTIFICATION HISTORY
    Route::get('/profile/notification-history', [ProfileController::class, 'showNotificationHistory'])->name('profile.notification.history');
    Route::post('/profile/notification/{notification}/mark-read', [ProfileController::class, 'markNotificationAsRead'])->name('profile.notification.markRead');
    Route::post('/profile/notifications/mark-all-read', [ProfileController::class, 'markAllNotificationsAsRead'])->name('profile.notification.markAllRead');
    Route::post('/profile/notification/{notification}/delete', [ProfileController::class, 'deleteNotification'])->name('profile.notification.delete');
    Route::post('/profile/notifications/clear-all', [ProfileController::class, 'clearAllNotifications'])->name('profile.notification.clearAll');
    Route::post('/profile/notification/{notification}/restore', [ProfileController::class, 'restoreNotification'])->name('profile.notification.restore');

    
});

// Catatan: Anda tidak memerlukan baris LOGOUT yang di-comment di bagian bawah karena Auth::routes() sudah menanganinya.