<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\IndexController;

// if you do url/Index doet, then it calls the IndexController class and the function: test 
Route::get('/Index', [IndexController::class, 'index'])->name('index');

// If you do url/Index, it returns the Index page
/*
Route::get('/Index', function () {
    return view('index');
});
*/
Route::get('/Tournament/{id}', [IndexController::class, 'show_One_Tourney'])->name('tournament.show');


Route::get('/Home', fn() => view('Home'))
    ->name('home');

Route::get('/Match/{id}', [IndexController::class, 'getAllMatches'])
    ->name('matches.show');
/*
Route::get('/Home', function() {
    return view('Home');
});
*/

Route::post('/add_tourney', [IndexController::class, 'add_tourney'])->name('add_tourney');

Route::post('/add_player', [IndexController::class, 'add_player'])->name('add_player');

Route::post('/edit_tourney/{id}', [IndexController::class, 'edit_tourney'])->name('edit_tourney');

route::post('/edit_player/{id}', [IndexController::class, 'edit_player'])->name('edit_player');

route::post('/delete_tourney/{id}', [IndexController::class, 'delete_tourney'])->name('delete_tourney');

Route::post('/tournament/{id}/delete-player', [IndexController::class, 'delete_player'])
    ->name('delete_player');

Route::get('t_started');

//Route::get('/Tournament/{id}', [IndexController::class, 'show_Players'])->name('tournament.show');

Route::get('/generate_Matches/{id}', [IndexController::class, 'generate_Matches'])
    ->name('generate_Matches');
//Route::get('/getAllMatches/{id}', [IndexController::class, 'getAllMatches'])->name('getAllMatches');

Route::post('/giveScores', [IndexController::class, 'giveScores'])->name('giveScores');

route::get('/', [IndexController::class, 'index']);
