<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\VoitureController;
use App\Http\Controllers\SalariéController;

Route::resource('/employees', EmployeeController::class);


Route::get('/voitures', [VoitureController::class, 'afficher'])->name('voiture.afficher');
Route::get('/voiture/creer', [VoitureController::class, 'créer'])->name('voiture.creer');
Route::post('/voiture/ajouter', [VoitureController::class, 'ajouter'])->name('voiture.ajouter');
Route::delete('/voiture/{id}', [VoitureController::class, 'supprimer'])->name('voiture.supprimer');


Route::get('/salaries', [SalariéController::class, 'afficher'])->name('salarie.afficher');
Route::get('/salarie/creer', [SalariéController::class, 'créer'])->name('salarie.creer');
Route::post('/salarie/ajouter', [SalariéController::class, 'ajouter'])->name('salarie.ajouter');
Route::get('/salarie/{id}', [SalariéController::class, 'rechercher'])->name('salarie.rechercher');
Route::delete('/salarie/{id}', [SalariéController::class, 'supprimer'])->name('salarie.supprimer');