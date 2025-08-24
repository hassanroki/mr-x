<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ResumeController;
use Illuminate\Support\Facades\Route;

// Page Routes
Route::get('/', [HomeController::class,'page'])->name('home');
Route::get('/contact', [ContactController::class,'page'])->name('contact.page');
Route::get('/resume', [ResumeController::class,'page'])->name('resume.page');
Route::get('/projects', [ProjectController::class,'page'])->name('projects.page');

// Ajax Routes
Route::get('/heroData', [HomeController::class,'heroData'])->name('hero.data');
Route::get('/about-data', [HomeController::class,'aboutData'])->name('about.data');
Route::get('/social-data', [HomeController::class,'socialData'])->name('social.data');
Route::get('/resume-link', [ResumeController::class,'resumeLink'])->name('resume.link');
Route::get('/experience-data', [ResumeController::class,'experienceData'])->name('experience.data');
Route::get('/education-data', [ResumeController::class,'educationData'])->name('education.data');
Route::get('/skills-data', [ResumeController::class,'skillsData'])->name('skills.data');
Route::get('/language-data', [ResumeController::class,'languageData'])->name('language.data');
Route::get('/project-data', [ProjectController::class,'projectData'])->name('project.data');
Route::post('/contact-request', [ContactController::class,'contactRequest'])->name('contact.request');
