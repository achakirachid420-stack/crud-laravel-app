<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LogementController;

Route::get('/', fn() => redirect('/logements'));

// Affichage + recherche
Route::get('/logements', [LogementController::class, 'index']);

// Ajouter
Route::get('/ajouter', [LogementController::class, 'ajouter']);
Route::post('/inserer', [LogementController::class, 'inserer']);

// Modifier
Route::get('/modifier/{id}', [LogementController::class, 'modifier']);
Route::post('/enregistrer/{id}', [LogementController::class, 'enregistrer']);

// Supprimer
Route::delete('/supprimer/{id}', [LogementController::class, 'supprimer']);