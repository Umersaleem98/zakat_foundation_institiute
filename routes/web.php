<?php

use App\Http\Controllers\Home\About\AboutController;
use App\Http\Controllers\Home\Alumni\AlumniController;
use App\Http\Controllers\Home\Contact\ContactController;
use App\Http\Controllers\Home\Program\ProgramController;
use App\Http\Controllers\Home\Resources\ResourcesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('Who-We-Are', [AboutController::class, 'index'])->name('who.we.are');
Route::get('Management', [AboutController::class, 'Management'])->name('management');
Route::get('faculty', [AboutController::class, 'Faculty'])->name('faculty');
Route::get('partners', [AboutController::class, 'Partners'])->name('partners');

Route::get('Research/Publication', [ResourcesController::class, 'Research'])->name('research.publication');
Route::get('training/program', [ResourcesController::class, 'Training_program'])->name('training.program');
Route::get('contact-us', [ContactController::class, 'index'])->name('contact.us');

Route::get('programs', [ProgramController::class, 'index'])->name('programs.index');
Route::get('graducate.certificate', [ProgramController::class, 'GraducateCertificate'])->name('graducate.certificate');
Route::get('master-of-arts', [ProgramController::class, 'MasterofArts'])->name('master.of.arts');
Route::get('doctorate/prgrams', [ProgramController::class, 'DoctorateProgram'])->name('doctorate.program');
Route::get('graducate/certificate', [ProgramController::class, 'FellowShip'])->name('fellowship.program');

Route::get('alumni', [AlumniController::class, 'index'])->name('alumni.index');