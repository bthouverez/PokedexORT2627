<?php

use Illuminate\Support\Facades\Route;
use App\Models\Pokemon;
use App\Models\Trainer;
use App\Models\Pokedex;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/bonjour/{prenom}/{humeur?}', function (string $prenom, ?string $humeur = 'peureux') {

    return view('accueil', compact('prenom', 'humeur'));
});


Route::get('/pokemons', function() {

    $pokemons = Pokemon::all();

    return view('pokemons.index', compact('pokemons'));
});


Route::get('/pokemons/create', function() {
    return view('pokemons.create');
});

Route::get('/pokemons/{pokemon}', function (Pokemon $pokemon) {
    return view('pokemons.show', compact('pokemon'));
});




Route::get('/test', function() {
    return view('layouts.layout-hyperspace');
});


Route::post('/pokemons', function() {
    // valide les données
    request()->validate([
        'name' => ['required', 'max:12', 'min:3'],
        'height' => ['required', 'decimal:2'],
        'weight' => ['required', 'decimal:2'],
        'image' => [],
        'is_shiny' => [],
        'captured_at' => ['required', 'date'],
        'level' => ['required', 'integer', 'min:1', 'max:100'],
        'life' => ['required', 'integer'],
        'genre' => ['required', 'boolean'],
    ]);


    // persister les données
    $pok = new Pokemon;
    $pok->name = request('name');
    $pok->height = request('height');
    $pok->weight = request('weight');
    $pok->image = request('image');
    $pok->life = request('life');
    $pok->genre = request('genre');
    $pok->captured_at = request('captured_at');
    $pok->level = request('level');
    $pok->is_shiny = request('is_shiny') == "on" ? 1 : 0;
    $pok->save();
    return redirect('/pokemons/'.$pok->id);
});





Route::get('/trainers/create', function() {
    return view('trainers.create');
});

Route::get('/trainers/{trainer}', function(Trainer $trainer) {
    return view('trainers.show', compact('trainer'));
});

Route::get('/trainers', function() {
    $trainers = Trainer::all();
    return view('trainers.index', compact('trainers'));
});


Route::post('/trainers', function() {
    // valide les données
    request()->validate([
        'name' => ['required', 'min:2', 'max:25'],
        'genre' => ['required', 'boolean'],
        'level' => ['required', 'integer', 'min:1', 'max:99'],
        'image' => ['nullable'],
    ]);

    // créer le dresseur et le sauvegarder
    $t = new Trainer;
    $t->name = request('name');
    $t->genre = request('genre');
    $t->level = request('level');
    $t->image = request('image');
    $t->save();
    return redirect('/trainers/'.$t->id);

});

// Route pour edit : renvoie sur un form pré-rempli 
// RMB : route model binding
Route::get('/trainers/{trainer}/edit', function(Trainer $trainer) {
    return view('trainers.edit', compact('trainer'));
});

// Route pour update : traiter la modif et la sauvegarder en BDD
Route::patch('/trainers/{trainer}', function(Trainer $trainer) {
    // valide les données
    request()->validate([
        'name' => ['required', 'min:2', 'max:25'],
        'genre' => ['required', 'boolean'],
        'level' => ['required', 'integer', 'min:1', 'max:99'],
        'image' => ['nullable'],
    ]);

    // mettre à jour le dresseur et le sauvegarder
    $trainer->name = request('name');
    $trainer->genre = request('genre');
    $trainer->level = request('level');
    $trainer->image = request('image');
    $trainer->save();
    return redirect('/trainers/'.$trainer->id);
});

// Route pour destroy : traiter la suppression
Route::delete('/trainers/{trainer}', function(Trainer $trainer) {
    $trainer->delete();
    return redirect('/trainers');
});