<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FormSettingController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TelegramController;

Route::get('/', function () { return redirect('/login'); });

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/pengajuan', [LeaveController::class, 'pengajuan']);
    Route::post('/pengajuan', [LeaveController::class, 'store']);
    Route::get('/pengajuan/cetak_draft', [LeaveController::class, 'cetakDraft']);
    Route::get('/pengajuan/cetak/{id}', [LeaveController::class, 'cetak']);
    Route::get('/riwayat', [LeaveController::class, 'riwayat']);
    Route::post('/riwayat/cancel/{id}', [LeaveController::class, 'cancel']);
    
    Route::get('/approval', [AdminController::class, 'approval']);
    Route::post('/approval/{id}', [AdminController::class, 'approve']);
    Route::get('/pemotongan', [AdminController::class, 'pemotongan']);
    Route::post('/pemotongan', [AdminController::class, 'storePemotongan']);
    Route::get('/staff', [AdminController::class, 'staffMonitoring']);
    Route::post('/staff/create', [AdminController::class, 'createStaff']);
    Route::get('/staff/{id}', [AdminController::class, 'staffDetail']);
    Route::post('/staff/{id}/update', [AdminController::class, 'updateStaff']);
    Route::post('/staff/{id}/delete', [AdminController::class, 'deleteStaff']);
    Route::post('/staff/{id}/reset-password', [AdminController::class, 'resetPassword']);
    
    Route::get('/profile', [ProfileController::class, 'index']);
    Route::post('/profile', [ProfileController::class, 'update']);
    Route::get('/profile/password', [ProfileController::class, 'showPassword']);
    Route::post('/profile/password', [ProfileController::class, 'changePassword']);

    Route::get('/form-settings', [FormSettingController::class, 'index']);
    Route::post('/form-settings', [FormSettingController::class, 'update']);
    Route::post('/form-settings/test-telegram', [FormSettingController::class, 'testTelegram']);

    Route::get('/schedules', [ScheduleController::class, 'index']);
    Route::post('/schedules/save', [ScheduleController::class, 'save']);
    Route::post('/schedules/initials', [ScheduleController::class, 'updateInitials']);
});

// Telegram Webhook (Tanpa Auth, sudah dikecualikan dari CSRF di bootstrap/app.php)
Route::post('/telegram/webhook/{token}', [\App\Http\Controllers\TelegramController::class, 'handleWebhook']);