<?php

use Illuminate\Support\Facades\Route;

// Auth
use App\Http\Controllers\Auth\LoginController;

// Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\TestPackageController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\ReportController;

// Peserta
use App\Http\Controllers\Peserta\TestController;
use App\Http\Controllers\Peserta\DashboardController as PesertaDashboard;

// ── AUTH ──────────────────────────────────────────────────────
Route::get('/',      [LoginController::class, 'showLogin'])->name('login');
Route::post('/login',[LoginController::class, 'login'])->name('login.post');
Route::post('/logout',[LoginController::class,'logout'])->name('logout')->middleware('auth');

// ── ADMIN / HR AREA ───────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Bank Soal
    Route::resource('questions', QuestionController::class);
    Route::post('questions/import', [QuestionController::class, 'import'])->name('questions.import');

    // Kategori Soal
    Route::resource('categories', CategoryController::class);

    // Paket Tes
    Route::resource('packages', TestPackageController::class);

    // Sesi Tes
    Route::resource('sessions', SessionController::class);
    Route::post('sessions/{session}/publish',       [SessionController::class, 'publish'])->name('sessions.publish');
    Route::post('sessions/{session}/cancel',        [SessionController::class, 'cancel'])->name('sessions.cancel');
    Route::post('sessions/{session}/invite',        [SessionController::class, 'invite'])->name('sessions.invite');
    Route::post('sessions/{session}/reminders',     [SessionController::class, 'sendReminders'])->name('sessions.reminders');
    Route::get('sessions/{session}/report',         [SessionController::class, 'report'])->name('sessions.report');
    Route::get('sessions/{session}/export',         [SessionController::class, 'exportReport'])->name('sessions.export');

    // Kandidat — route spesifik HARUS di atas {candidate} agar tidak conflict
    Route::get('candidates',                                [CandidateController::class, 'index'])->name('candidates.index');
    Route::get('candidates/result/{sessionCandidate}',      [CandidateController::class, 'resultDetail'])->name('candidates.result');
    Route::put('candidates/result/{result}',                [CandidateController::class, 'updateResult'])->name('candidates.result.update');
    Route::get('candidates/{candidate}',                    [CandidateController::class, 'show'])->name('candidates.show');
    Route::post('candidates/{sessionCandidate}/disqualify', [CandidateController::class, 'disqualify'])->name('candidates.disqualify');

    // Laporan Global
    Route::get('reports',                           [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export',                    [ReportController::class, 'export'])->name('reports.export');

    // Pengaturan Email
    Route::get('settings/email',       [\App\Http\Controllers\Admin\EmailSettingsController::class, 'index'])->name('settings.email');
    Route::post('settings/email/test', [\App\Http\Controllers\Admin\EmailSettingsController::class, 'test'])->name('settings.email.test');
});

// ── PESERTA AREA ──────────────────────────────────────────────
// Akses via token undangan (tidak perlu login akun biasa)
Route::prefix('test')->name('peserta.test.')->group(function () {
    Route::get('start/{token}',              [TestController::class, 'start'])->name('start');
    Route::post('begin/{token}',             [TestController::class, 'begin'])->name('begin');
    Route::get('question/{token}/{number}',  [TestController::class, 'question'])->name('question');
    Route::post('answer/{token}/{number}',   [TestController::class, 'answer'])->name('answer');
    Route::get('finish/{token}',             [TestController::class, 'finish'])->name('finish');
    Route::post('finish/{token}',            [TestController::class, 'finish'])->name('finish.post');
    Route::get('result/{token}',             [TestController::class, 'result'])->name('result');
    Route::post('tab-switch/{token}',        [TestController::class, 'tabSwitch'])->name('tab-switch');
});

// Peserta dashboard (jika login)
Route::prefix('peserta')->name('peserta.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [PesertaDashboard::class, 'index'])->name('dashboard');
});
