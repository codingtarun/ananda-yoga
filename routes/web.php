<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RetreatController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TeacherTrainingController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\WorkshopController;
use Illuminate\Support\Facades\Route;

// ── Public Routes ──────────────────────────────────────────────────────────────

Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/new-students', fn() => view('new-students'))->name('new-students');
Route::get('/faq', fn() => view('faq'))->name('faq');
Route::get('/testimonials', TestimonialController::class)->name('testimonials');

// Classes & Schedule
Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
Route::get('/pricing', PricingController::class)->name('pricing');

// On-Demand Videos
Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
Route::get('/videos/{slug}', [VideoController::class, 'show'])->name('videos.show');

// Instructors
Route::get('/instructors', [InstructorController::class, 'index'])->name('instructors.index');
Route::get('/instructors/{slug}', [InstructorController::class, 'show'])->name('instructors.show');

// Retreats
Route::get('/retreats', [RetreatController::class, 'index'])->name('retreats.index');
Route::get('/retreats/{slug}', [RetreatController::class, 'show'])->name('retreats.show');

// Workshops
Route::get('/workshops', [WorkshopController::class, 'index'])->name('workshops.index');
Route::get('/workshops/{slug}', [WorkshopController::class, 'show'])->name('workshops.show');

// Teacher Training
Route::get('/teacher-training', [TeacherTrainingController::class, 'index'])->name('teacher-training.index');
Route::get('/teacher-training/{slug}', [TeacherTrainingController::class, 'show'])->name('teacher-training.show');

// Blog
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// ── Authenticated Routes ────────────────────────────────────────────────────────

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});

// ── Admin Routes ───────────────────────────────────────────────────────────────

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::get('/bookings', [AdminDashboardController::class, 'bookings'])->name('bookings');
    Route::get('/blog', [AdminDashboardController::class, 'blog'])->name('blog');
});

require __DIR__.'/auth.php';
