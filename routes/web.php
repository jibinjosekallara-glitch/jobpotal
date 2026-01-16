<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobController;
use App\Http\Middleware\UserTypeMiddleware;

// ----------------------
// Authenticated Users
// ----------------------
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [IndexController::class, 'index'])->name('home');
    Route::get('/index', [IndexController::class, 'index']);

    // ----------------------
    // Profile Routes
    // ----------------------
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // Seeker profile
    Route::get('/profile/seeker', [ProfileController::class, 'seekerProfile'])
        ->middleware(UserTypeMiddleware::class . ':1')
        ->name('profile/seeker');

    // Company profile
    Route::get('/profile/company', [ProfileController::class, 'companyProfile'])
        ->middleware(UserTypeMiddleware::class . ':2')
        ->name('profile/company');
    Route::get('/about', [IndexController::class, 'about']);

    // ----------------------
    // COMPANY → JOB MANAGEMENT
    // ----------------------
    Route::middleware(UserTypeMiddleware::class . ':2')->group(function () {

        // Post Job
        Route::get('/job/post-job', [JobController::class, 'postJob'])->name('job.post-job');
        Route::post('/job/post-job', [JobController::class, 'postJobProcess'])->name('job.postJobProcess');

        // View My Jobs
        Route::get('/job/view-job', [JobController::class, 'viewJob'])->name('job.view-job');

        // My Posted Jobs (Better name)
        Route::get('/job/my-jobs', [JobController::class, 'myJobs'])->name('job.myJobs');

        // Edit Job
        Route::get('/job/edit/{id}', [JobController::class, 'editJob'])->name('job.edit');

        // Update Job
        Route::post('/job/update', [JobController::class, 'updateJob'])->name('job.update');

        // Delete Job
        Route::delete('/job/delete/{id}', [JobController::class, 'delete'])->name('job.delete');
        Route::get('/job/{id}', [JobController::class, 'jobDetails'])->name('job.details');
    });

     // ----------------------
    // SEEKER → JOB MANAGEMENT
    // ----------------------

    Route::middleware(UserTypeMiddleware::class . ':1')->group(function () {

        Route::get('/jobs', [JobController::class, 'listJobs'])->name('job.list');
        Route::get('/job/view/{id}', [JobController::class, 'viewSingleJob'])->name('job.view');
        // View apply job form
        Route::get('/job/apply/{id}', [JobController::class, 'apply'])->name('job.apply');

        // Submit application
        Route::post('/job/apply/submit', [JobController::class, 'applySubmit'])->name('job.apply.submit');

        // Route::get('/jobs', [JobController::class, 'index'])->name('jobs.search');




    });

});

// ----------------------
// Auth Routes
// ----------------------
Route::get('/login', [LoginController::class, 'index'])->name('login'); 
Route::post('/login', [LoginController::class, 'doLogin']);
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// Register
Route::post('/register', [RegisterController::class, 'register'])->name('register.store');
