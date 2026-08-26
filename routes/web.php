<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');

Route::get('/practice-areas', [PublicController::class, 'practiceAreas'])->name('practice-areas.index');
Route::get('/practice-areas/{practiceArea}', [PublicController::class, 'practiceAreaShow'])->name('practice-areas.show');

Route::get('/attorneys', [PublicController::class, 'attorneys'])->name('attorneys.index');
Route::get('/attorneys/{attorney}', [PublicController::class, 'attorneyShow'])->name('attorneys.show');

Route::get('/case-studies', [PublicController::class, 'caseStudies'])->name('case-studies.index');
Route::get('/case-studies/{caseStudy}', [PublicController::class, 'caseStudyShow'])->name('case-studies.show');

Route::get('/testimonials', [PublicController::class, 'testimonials'])->name('testimonials');

Route::get('/blog', [PublicController::class, 'blog'])->name('blog.index');
Route::get('/blog/{post}', [PublicController::class, 'blogShow'])->name('blog.show');

Route::get('/faqs', [PublicController::class, 'faqs'])->name('faqs');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::get('/consultation', [PublicController::class, 'consultation'])->name('consultation');

Route::get('/careers', [PublicController::class, 'careers'])->name('careers');
Route::get('/careers/{career}', [PublicController::class, 'careerShow'])->name('careers.show');

Route::get('/resources', [PublicController::class, 'resources'])->name('resources');
Route::get('/locations', [PublicController::class, 'locations'])->name('locations');


// Public form submissions
Route::post('/contact', [FormController::class, 'contact'])->name('contact.submit');
Route::post('/consultation', [FormController::class, 'consultation'])->name('consultation.submit');
Route::post('/newsletter', [FormController::class, 'newsletter'])->name('newsletter.subscribe');
Route::post('/careers/{career}/apply', [FormController::class, 'applyCareer'])->name('careers.apply');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Admin / staff area & Client portal
|--------------------------------------------------------------------------
*/
require __DIR__ . '/admin.php';
require __DIR__ . '/client.php';
