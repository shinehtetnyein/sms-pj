<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\ClassTypeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ExamResultController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\HomeworkController;
use App\Http\Controllers\HomeworkSubmissionController;
use App\Http\Controllers\ImageTypeController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherGradeSubjectController;
use App\Http\Controllers\UnitOwnerController;
use App\Http\Controllers\UserAlumniController;
use App\Http\Controllers\UserEventController;
use App\Http\Controllers\UserGalleryController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn() => Inertia::render('Welcome'))->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

//file
Route::get('/file/{path}', function($path){
    if(storage_path('app/upload/').$path){
        return response()->file(storage_path('app/upload/').$path);
    } else {
        abort(404, 'File Not Found');
    }
})->name('file')->where('path', '.*');

Route::middleware('auth')->group(function () {
    Route::resource('user', UserManagementController::class);
    Route::resource('teacher', TeacherGradeSubjectController::class);
    Route::resource('course', CourseController::class);
    Route::resource('exam', ExamController::class);
    Route::resource('grade', GradeController::class);
    Route::resource('subject', SubjectController::class);
    Route::resource('homework', HomeworkController::class);
    Route::resource('exam_result', ExamResultController::class);
    Route::get('/exam-result/{exam_result}/download', [ExamResultController::class, 'download'])->name('exam_result.download');
    Route::resource('homework_submission', HomeworkSubmissionController::class);
    Route::resource('library', LibraryController::class);
    Route::resource('role', RoleController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
