<?php

use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProgrammeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Same addresses as the original rsmartedu.in site (WordPress used a trailing
| slash; public/.htaccess redirects those to the address without one).
|
*/

Route::get('/', HomeController::class)->name('home');

Route::get('/{programme}', ProgrammeController::class)
    ->whereIn('programme', array_keys(ProgrammeController::PROGRAMMES))
    ->name('programmes.show');

Route::get('/admission-2026-27', AdmissionController::class)->name('admission');

Route::view('/campus', 'campus.index')->name('campus');
Route::view('/placements', 'placements.index')->name('placements');
Route::view('/team', 'team.index')->name('team');

Route::get('/contact-us', [ContactController::class, 'show'])->name('contact');
Route::post('/contact-us', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

Route::view('/privacy-policy', 'privacy-policy.index')->name('privacy-policy');

Route::post('/enquiry', [EnquiryController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('enquiries.store');
