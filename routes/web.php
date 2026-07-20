<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ProfileController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/extracurriculars', [AdminController::class, 'extracurriculars'])->name('extracurriculars');
    Route::get('/extracurriculars/create', [AdminController::class, 'createExtracurricular'])->name('extracurriculars.create');
    Route::post('/extracurriculars', [AdminController::class, 'storeExtracurricular'])->name('extracurriculars.store');
    Route::get('/extracurriculars/{extracurricular}/edit', [AdminController::class, 'editExtracurricular'])->name('extracurriculars.edit');
    Route::put('/extracurriculars/{extracurricular}', [AdminController::class, 'updateExtracurricular'])->name('extracurriculars.update');
    Route::delete('/extracurriculars/{extracurricular}', [AdminController::class, 'destroyExtracurricular'])->name('extracurriculars.destroy');
    Route::get('/registrations', [AdminController::class, 'registrations'])->name('registrations');
    Route::get('/schedule', [AdminController::class, 'schedule'])->name('schedule');
    Route::get('/schedule/export', [AdminController::class, 'exportSchedule'])->name('schedule.export');
    Route::get('/schedule/print', [AdminController::class, 'printSchedule'])->name('schedule.print');
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
    Route::get('/activities', [AdminController::class, 'allActivities'])->name('activities');
    Route::get('/analytics/export', [AdminController::class, 'exportAnalytics'])->name('analytics.export');
    Route::get('/analytics/print', [AdminController::class, 'printAnalytics'])->name('analytics.print');
    Route::get('/directory', [AdminController::class, 'directory'])->name('directory');
    Route::delete('/extracurriculars/{extracurricular}/members/{user}', [AdminController::class, 'removeMember'])->name('extracurriculars.members.remove');
    Route::delete('/students/{user}', [AdminController::class, 'removeStudent'])->name('students.remove');
    Route::delete('/registrations/{registration}', [AdminController::class, 'destroyRegistration'])->name('registrations.destroy');
    Route::post('/notifications/read', function () {
        session(['admin_notifications_read_at' => now()]);
        return response()->json(['ok' => true]);
    })->name('notifications.read');
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::post('/profile/avatar', [AdminController::class, 'updateAvatar'])->name('profile.avatar');
    Route::post('/registration-period/toggle', function () {
        $end = session('reg_period_end');
        if ($end && now()->lessThan($end)) {
            session()->forget('reg_period_end');
            \App\Models\Extracurricular::query()->update(['is_open' => false]);
            return back()->with('success', 'Periode pendaftaran ditutup.');
        } else {
            session(['reg_period_end' => now()->addDays(30)]);
            \App\Models\Extracurricular::query()->update(['is_open' => true]);
            return back()->with('success', 'Periode pendaftaran dibuka (30 hari).');
        }
    })->name('registration-period.toggle');
});

Route::middleware(['auth', 'role:pembina'])->prefix('pembina')->name('pembina.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\PembinaController::class, 'dashboard'])->name('dashboard');
    Route::get('/students', [\App\Http\Controllers\PembinaController::class, 'students'])->name('students');
    Route::put('/students/{registration}/score', [\App\Http\Controllers\PembinaController::class, 'updateScore'])->name('students.score');
    Route::delete('/students/{registration}', [\App\Http\Controllers\PembinaController::class, 'removeMember'])->name('students.remove');
    Route::get('/notify', [\App\Http\Controllers\PembinaController::class, 'notifyForm'])->name('notify');
    Route::post('/notify/send', [\App\Http\Controllers\PembinaController::class, 'sendNotification'])->name('notify.send');
    Route::post('/notify/send-all', [\App\Http\Controllers\PembinaController::class, 'sendNotificationToAll'])->name('notify.send-all');
    Route::get('/profile', [\App\Http\Controllers\PembinaController::class, 'profile'])->name('profile');
    Route::post('/profile/avatar', [\App\Http\Controllers\PembinaController::class, 'updateAvatar'])->name('profile.avatar');
    Route::post('/notifications/read', function () {
        session(['pembina_notifications_read_at' => now()]);
        return response()->json(['ok' => true]);
    })->name('notifications.read');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [CatalogController::class, 'index'])->name('home');
    Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
    Route::post('/activities/{extracurricular}/register', [ActivityController::class, 'store'])->name('activities.store');
    Route::delete('/activities/{extracurricular}/leave', [ActivityController::class, 'leave'])->name('activities.leave');
    Route::get('/activities/{extracurricular}/members', [ActivityController::class, 'members'])->name('activities.members');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [\App\Http\Controllers\ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::get('/help', function () { return view('help'); })->name('help');
    Route::post('/notifications/{notification}/dismiss', function (\App\Models\StudentNotification $notification) {
        $notification->update(['read_at' => now()]);
        return response()->json(['ok' => true]);
    })->name('notifications.dismiss');
});
