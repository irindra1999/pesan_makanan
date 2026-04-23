<?php

use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\AdminAnnouncementController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\AdminStudentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

Route::get('/', [StudentController::class, 'index'])->name('home');
Route::post('/check', [StudentController::class, 'check'])->name('students.check');
Route::get('/result/{token}', [StudentController::class, 'show'])->name('students.show');
Route::get('/download/{token}', [StudentController::class, 'download'])->name('students.download');

Route::get('/public-storage/{path}', function (string $path) {
    $normalizedPath = str_replace(['\\', "\0"], '/', $path);

    if (preg_match('#(^|/)\.\.(/|$)#', $normalizedPath) === 1) {
        abort(404);
    }

    if (! Str::startsWith($normalizedPath, ['signatures/', 'stamps/', 'kop-logos/'])) {
        abort(404);
    }

    if (! Storage::disk('public')->exists($normalizedPath)) {
        abort(404);
    }

    $fullPath = Storage::disk('public')->path($normalizedPath);
    $mimeType = File::mimeType($fullPath) ?: 'application/octet-stream';

    return response()->file($fullPath, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where('path', '.*')->name('public.storage');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/students/import', [AdminStudentController::class, 'import'])->name('admin.students.import');
    Route::get('/students/export', [AdminStudentController::class, 'export'])->name('admin.students.export');
    Route::get('/students/template', [AdminStudentController::class, 'template'])->name('admin.students.template');
    Route::get('/students/{student}/download', [AdminStudentController::class, 'download'])->name('admin.students.download');
    Route::delete('/students/delete-all', [AdminStudentController::class, 'deleteAll'])->name('admin.students.delete-all');
    Route::resource('students', AdminStudentController::class)->names('admin.students');
    Route::get('/announcement', [AdminAnnouncementController::class, 'index'])->name('admin.announcement.index');
    Route::post('/announcement', [AdminAnnouncementController::class, 'update'])->name('admin.announcement.update');
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('admin.settings.index');
    Route::post('/settings', [AdminSettingController::class, 'update'])->name('admin.settings.update');

    // Subject Management Routes
    Route::get('/subjects', [SubjectController::class, 'index'])->name('admin.subjects.index');
    Route::post('/subjects/category', [SubjectController::class, 'storeCategory'])->name('admin.subjects.store-category');
    Route::put('/subjects/category/{category}', [SubjectController::class, 'updateCategory'])->name('admin.subjects.update-category');
    Route::delete('/subjects/category/{category}', [SubjectController::class, 'destroyCategory'])->name('admin.subjects.destroy-category');
    Route::post('/subjects/subject', [SubjectController::class, 'storeSubject'])->name('admin.subjects.store-subject');
    Route::put('/subjects/subject/{subject}', [SubjectController::class, 'update'])->name('admin.subjects.update');
    Route::delete('/subjects/subject/{subject}', [SubjectController::class, 'destroy'])->name('admin.subjects.destroy');

    Route::get('/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::post('/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
});
