<?php

use Illuminate\Support\Facades\Route;
use App\Models\Pokemon;
use App\Models\Trainer;
use App\Models\Pokedex;

use App\Http\Controllers\TrainerController;
use App\Http\Controllers\PokemonController;
use App\Http\Controllers\TypeController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/test', function() {
    return view('layouts.layout-hyperspace');
});





Route::resource('trainers', TrainerController::class);
Route::resource('pokemons', PokemonController::class);
Route::resource('types', TypeController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);
/*
Route::get('/trainers/create', [TrainerController::class, 'create']);
Route::get('/trainers/{trainer}', [TrainerController::class, 'show']);
Route::get('/trainers',  [TrainerController::class, 'index']);
Route::post('/trainers',  [TrainerController::class, 'store']);
Route::get('/trainers/{trainer}/edit',  [TrainerController::class, 'edit']);
Route::patch('/trainers/{trainer}',  [TrainerController::class, 'update']);
Route::delete('/trainers/{trainer}',  [TrainerController::class, 'destroy']);
*/