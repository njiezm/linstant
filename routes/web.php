<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Pages statiques
Route::get('/a-propos', [HomeController::class, 'about'])->name('about');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/tarifs', [HomeController::class, 'prices'])->name('prices');
Route::get('/galerie', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/temoignages', [HomeController::class, 'testimonials'])->name('testimonials');

// Formulaire de contact
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
