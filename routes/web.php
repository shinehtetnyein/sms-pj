<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\ClassTypeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ImageTypeController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\UnitOwnerController;
use App\Http\Controllers\UserAlumniController;
use App\Http\Controllers\UserEventController;
use App\Http\Controllers\UserGalleryController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn() => Inertia::render('Welcome'))->name('home');
Route::get('/about', fn() => Inertia::render('AboutUs'))->name('about');
Route::get('/admission', fn() => Inertia::render('Admission'))->name('admission');
Route::get('/partnership', fn() => Inertia::render('Partnership'))->name('partnership');
Route::get('/academic', [AcademicController::class, 'index'])->name('academic');
Route::get('/user_gallery', [UserGalleryController::class, 'index'])->name('user_gallery');
Route::get('/user_event', [UserEventController::class, 'index'])->name('user_event');
Route::get('/user_alumni', [UserAlumniController::class, 'index'])->name('user_alumni');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/send_mail', [ContactController::class, 'mail'])->name('send_mail');

// Route::get('/dashboard', function () {
//     return Inertia::render('Dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

//file
Route::get('/file/{path}', function($path){
    if(storage_path('app/upload/').$path){
        return response()->file(storage_path('app/upload/').$path);
    } else {
        abort(404, 'File Not Found');
    }
})->name('file')->where('path', '.*');

Route::middleware('auth')->group(function () {
    Route::resource('event', EventController::class);
    Route::resource('image_type', ImageTypeController::class);
    Route::resource('alumni', controller: AlumniController::class);
    Route::resource('gallery', GalleryController::class);
    Route::resource('program', ProgramController::class);
    Route::resource('class_type', ClassTypeController::class);
    Route::resource('unit_owner', UnitOwnerController::class);
    Route::resource('major', MajorController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
