<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Home\About\AboutController;
use App\Http\Controllers\Home\Alumni\AlumniController;
use App\Http\Controllers\Home\Contact\ContactController;
use App\Http\Controllers\Home\Program\ProgramController;
use App\Http\Controllers\Home\Resources\ResourcesController;
use App\Http\Controllers\Admin\AdminTeamController;
use App\Http\Controllers\Home\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/

Route::get("/", [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| About Routes
|--------------------------------------------------------------------------
*/

Route::get('/who-we-are', [
    AboutController::class,
    'index',
])->name('who.we.are');

Route::get('/management', [
    AboutController::class,
    'Management',
])->name('management');

Route::get('/faculty', [
    AboutController::class,
    'Faculty',
])->name('faculty');

Route::get('/partners', [
    AboutController::class,
    'Partners',
])->name('partners');

/*
|--------------------------------------------------------------------------
| Resource Routes
|--------------------------------------------------------------------------
*/

Route::get('/research/publication', [
    ResourcesController::class,
    'Research',
])->name('research.publication');

Route::get('/training/program', [
    ResourcesController::class,
    'Training_program',
])->name('training.program');

/*
|--------------------------------------------------------------------------
| Contact Route
|--------------------------------------------------------------------------
*/

Route::get('/contact-us', [
    ContactController::class,
    'index',
])->name('contact.us');

/*
|--------------------------------------------------------------------------
| Program Routes
|--------------------------------------------------------------------------
*/

Route::get('/programs', [
    ProgramController::class,
    'index',
])->name('programs.index');

Route::get('/graduate-certificate', [
    ProgramController::class,
    'GraducateCertificate',
])->name('graducate.certificate');

Route::get('/master-of-arts', [
    ProgramController::class,
    'MasterofArts',
])->name('master.of.arts');

Route::get('/doctorate/programs', [
    ProgramController::class,
    'DoctorateProgram',
])->name('doctorate.program');

Route::get('/fellowship-program', [
    ProgramController::class,
    'FellowShip',
])->name('fellowship.program');

/*
|--------------------------------------------------------------------------
| Alumni Route
|--------------------------------------------------------------------------
*/

Route::get('/alumni', [
    AlumniController::class,
    'index',
])->name('alumni.index');

/*
|--------------------------------------------------------------------------
| Guest Authentication Routes
|--------------------------------------------------------------------------
|
| Only users who are not logged in can access these routes.
|
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [
        AuthenticatedSessionController::class,
        'create',
    ])->name('login');

    Route::post('/login', [
        AuthenticatedSessionController::class,
        'store',
    ])->name('login.store');
});

/*
|--------------------------------------------------------------------------
| Authenticated Admin Routes
|--------------------------------------------------------------------------
|
| Only logged-in users can access these routes.
|
*/

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [
        DashboardController::class,
        'index',
    ])->name('dashboard');

    Route::post('/logout', [
        AuthenticatedSessionController::class,
        'destroy',
    ])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Optional Admin Entry Route
|--------------------------------------------------------------------------
|
| /admin sends logged-in users to dashboard and guests to login.
|
*/

Route::get('/admin', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('admin.entry');

// All team members
Route::get(
    '/admin/teams',
    [AdminTeamController::class, 'index']
)->name('admin.teams.index');

// Create team member page
Route::get(
    '/admin/teams/create',
    [AdminTeamController::class, 'create']
)->name('admin.teams.create');

// Store team member
Route::post(
    '/admin/teams',
    [AdminTeamController::class, 'store']
)->name('admin.teams.store');

// Management team
Route::get(
    '/admin/teams/management',
    [AdminTeamController::class, 'management']
)->name('admin.teams.management');

// Faculty team
Route::get(
    '/admin/teams/faculty',
    [AdminTeamController::class, 'faculty']
)->name('admin.teams.faculty');

// Edit team member page
Route::get(
    '/admin/teams/{team}/edit',
    [AdminTeamController::class, 'edit']
)->name('admin.teams.edit');

// Update team member
Route::put(
    '/admin/teams/{team}',
    [AdminTeamController::class, 'update']
)->name('admin.teams.update');

// Change active/inactive status
Route::patch(
    '/admin/teams/{team}/status',
    [AdminTeamController::class, 'changeStatus']
)->name('admin.teams.status');

// Delete team member
Route::delete(
    '/admin/teams/{team}',
    [AdminTeamController::class, 'destroy']
)->name('admin.teams.destroy');