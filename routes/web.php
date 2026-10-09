<?php

use App\Http\Controllers\Admin\AdminAlumniController;
use App\Http\Controllers\Admin\AdminStudentStoriesController;
use App\Http\Controllers\Admin\AdminTeamController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Home\About\AboutController;
use App\Http\Controllers\Home\Alumni\AlumniController;
use App\Http\Controllers\Home\Contact\ContactController;
use App\Http\Controllers\Home\HomeController;
use App\Http\Controllers\Home\Program\ProgramController;
use App\Http\Controllers\Home\Resources\ResourcesController;
use Illuminate\Support\Facades\Route;



/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/

Route::get(
    '/',
    [HomeController::class, 'index']
)->name('home');


/*
|--------------------------------------------------------------------------
| Student Success Stories
|--------------------------------------------------------------------------
*/

/*
| All Stories Page
|
| URL:
| /student-stories
*/
Route::get(
    '/student-stories',
    [HomeController::class, 'stories']
)->name('student-stories.index');


/*
| Single Story Page
|
| URL:
| /student-stories/{slug}
|
| Because StudentStory model uses:
|
| public function getRouteKeyName(): string
| {
|     return 'slug';
| }
|
*/
Route::get(
    '/student-stories/{studentStory}',
    [HomeController::class, 'story']
)->name('student-stories.show');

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

Route::get('/Message-fromChairmain', [
    AboutController::class,
    'MessageFromChairmain',
])->name('message.from.chairman');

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

Route::get('/professional/training/program', [
    ResourcesController::class,
    'Professional_Training_program',
])->name('professional.training.program');
/*
|--------------------------------------------------------------------------
| Contact Route
|--------------------------------------------------------------------------
*/

Route::get('/contact-us', [
    ContactController::class,
    'index',
])->name('contact.us');
Route::post(
    '/contact/submit',
    [ContactController::class, 'store']
)
    ->middleware('throttle:5,1')
    ->name('contact.submit');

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

Route::middleware('auth')->group(function () {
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

});

// Display all alumni
Route::get('/admin/alumni', [AdminAlumniController::class, 'index'])
    ->middleware('auth')
    ->name('admin.alumni.index');

// Display the create form
Route::get('/admin/alumni/create', [AdminAlumniController::class, 'create'])
    ->middleware('auth')
    ->name('admin.alumni.create');

// Save a new alumni story
Route::post('/admin/alumni', [AdminAlumniController::class, 'store'])
    ->middleware('auth')
    ->name('admin.alumni.store');

// Display one alumni record
Route::get('/admin/alumni/{alumni}', [AdminAlumniController::class, 'show'])
    ->middleware('auth')
    ->name('admin.alumni.show');

// Display the edit form
Route::get('/admin/alumni/{alumni}/edit', [AdminAlumniController::class, 'edit'])
    ->middleware('auth')
    ->name('admin.alumni.edit');

// Update an alumni record
Route::put('/admin/alumni/{alumni}', [AdminAlumniController::class, 'update'])
    ->middleware('auth')
    ->name('admin.alumni.update');

// Delete an alumni record
Route::delete('/admin/alumni/{alumni}', [AdminAlumniController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.alumni.destroy');

    // Display all student stories
Route::get(
    '/admin/student-stories',
    [AdminStudentStoriesController::class, 'index']
)
    ->middleware('auth')
    ->name('admin.student-stories.index');

// Display create form
Route::get(
    '/admin/student-stories/create',
    [AdminStudentStoriesController::class, 'create']
)
    ->middleware('auth')
    ->name('admin.student-stories.create');

// Store new story
Route::post(
    '/admin/student-stories',
    [AdminStudentStoriesController::class, 'store']
)
    ->middleware('auth')
    ->name('admin.student-stories.store');

// Display edit form
Route::get(
    '/admin/student-stories/{studentStory}/edit',
    [AdminStudentStoriesController::class, 'edit']
)
    ->middleware('auth')
    ->name('admin.student-stories.edit');

// Update story
Route::put(
    '/admin/student-stories/{studentStory}',
    [AdminStudentStoriesController::class, 'update']
)
    ->middleware('auth')
    ->name('admin.student-stories.update');

// Delete story
Route::delete(
    '/admin/student-stories/{studentStory}',
    [AdminStudentStoriesController::class, 'destroy']
)
    ->middleware('auth')
    ->name('admin.student-stories.destroy');
// Informational destinations used by the public navigation.
Route::get('/message-from-chairman', [AboutController::class, 'MessageFromChairmain'])->name('chairman.message');
Route::get('/careers', [\App\Http\Controllers\Home\SitePageController::class, 'careers'])->name('careers');
Route::get('/volunteer-opportunities', [\App\Http\Controllers\Home\SitePageController::class, 'volunteer'])->name('volunteer.opportunities');
Route::get('/library', [\App\Http\Controllers\Home\SitePageController::class, 'library'])->name('library');
Route::get('/lms', [\App\Http\Controllers\Home\SitePageController::class, 'lms'])->name('lms');
Route::get('/humanitarian-review', [\App\Http\Controllers\Home\SitePageController::class, 'review'])->name('resources.review');
Route::get('/faculty-student-blogs', [\App\Http\Controllers\Home\SitePageController::class, 'blogs'])->name('resources.blogs');
Route::redirect('/muslim.humanitarian.review', '/humanitarian-review');
Route::redirect('/faculty.student.blogs', '/faculty-student-blogs');

Route::post('/api/chatbot', \App\Http\Controllers\Home\ChatbotController::class)->middleware('throttle:10,1')->name('chatbot.answer');
