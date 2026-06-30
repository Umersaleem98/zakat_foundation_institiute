<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Home\AboutController;
use App\Http\Controllers\Home\AdmissionContoller;
use App\Http\Controllers\Home\ALumniContoller;
use App\Http\Controllers\Home\Applications\DHLApplicationController;
use App\Http\Controllers\Home\Applications\GCApplicationController;
use App\Http\Controllers\Home\Applications\MAApplicationController;
use App\Http\Controllers\Home\FacultyContoller;
use App\Http\Controllers\Home\HomeController;
use App\Http\Controllers\Home\ManagementContoller;
use App\Http\Controllers\Home\ProfessionalDevelopmentContoller;
use App\Http\Controllers\Home\Program\FellowshipContrller;
use App\Http\Controllers\Home\Program\GraducateCertificateContrller;
use App\Http\Controllers\Home\Program\MasterOfArtsContrller;
use App\Http\Controllers\Home\Program\ProfessionalDoctorateContrller;
use App\Http\Controllers\Home\ProgramController;
use App\Http\Controllers\Home\ResearchandPublicationContoller;
use App\Http\Controllers\Home\WebinarTrainingContoller;
use Illuminate\Support\Facades\Route;




Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about-us', [AboutController::class, 'index'])->name('about.us');
Route::get('/admision', [AdmissionContoller::class, 'index'])->name('admission');
Route::get('/faculty', [FacultyContoller::class, 'index'])->name('faculty');
Route::get('/management', [ManagementContoller::class, 'index'])->name('management');
Route::get('/research-and-publication', [ResearchandPublicationContoller::class, 'index'])->name('research.and.publication');
Route::get('/professional-developement', [ProfessionalDevelopmentContoller::class, 'index'])->name('professional.developement');
Route::get('/webinar-training', [WebinarTrainingContoller::class, 'index'])->name('webinar.training');
Route::get('/alumni', [ALumniContoller::class, 'index'])->name('alumni');

// programs
Route::get('/programs', [ProgramController::class, 'index'])->name('programs');
Route::get('/graducate-certificate', [GraducateCertificateContrller::class, 'index'])->name('graducate.certificate');
Route::get('/master-of-arts', [MasterOfArtsContrller::class, 'index'])->name('master-of-arts');
Route::get('/Professional-Doctorate', [ProfessionalDoctorateContrller::class, 'index'])->name('Professional-Doctorate');
Route::get('/fellowship', [FellowshipContrller::class, 'index'])->name('fellowshp');

// applications routes
Route::get('/graducate/certificate/programs', [GCApplicationController::class, 'index'])->name('graducate.application');
Route::post('/graducate/certificate/programs', [GCApplicationController::class, 'store'])->name('graducate-application.store');
Route::get('/master-of-arts/programs', [MAApplicationController::class, 'index'])->name('ma.application');
Route::post('/master-of-arts/programs', [MAApplicationController::class, 'store'])->name('ma-application.store');
Route::get('/doctorate-certificate/programs', [DHLApplicationController::class, 'index'])->name('dhl.application');
Route::post('/doctorate-certificate/programs', [DHLApplicationController::class, 'store'])->name('dhl-application.store');




Route::get('/login', [AuthController::class, 'login_index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth', 'single.session')->name('dashboard');


