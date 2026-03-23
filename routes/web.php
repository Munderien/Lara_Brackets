<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\IndexController;
use App\Http\Controllers\TournamentController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\MatchController;

// if you do url/Index doet, then it calls the IndexController class and the function: test 
Route::get('/Index', [IndexController::class, 'index'])->name('index');

// If you do url/Index, it returns the Index page
/*
Route::get('/Index', function () {
    return view('index');
});
*/
Route::get('/Tournament/{id}', [TournamentController::class, 'show_One_Tourney'])->name('tournament.show');

Route::get('/Players/{id}', [IndexController::class, 'allPlayers'])->name('allPlayers');


Route::get('/Home', fn() => view('Home'))
    ->name('home');

Route::get('/Match/{id}', [MatchController::class, 'getAllMatches'])
    ->name('matches.show');

Route::get('/AllTournaments', fn() => view('AllTournaments'))
    ->name('AllTournaments');
/*
Route::get('/Home', function() {
    return view('Home');
});
*/

Route::post('/add_tourney', [TournamentController::class, 'add_tourney'])->name('add_tourney');

Route::post('/add_player', [PlayerController::class, 'add_player'])->name('add_player');

Route::post('/edit_tourney/{id}', [TournamentController::class, 'edit_tourney'])->name('edit_tourney');

Route::post('/edit_player', [PlayerController::class, 'edit_player'])->name('edit_player');

Route::post('/delete_tourney/{id}', [TournamentController::class, 'delete_tourney'])->name('delete_tourney');

Route::post('/tournament/{id}/delete-player', [PlayerController::class, 'delete_player'])->name('delete_player');

Route::get('t_started');

//Route::get('/Tournament/{id}', [IndexController::class, 'show_Players'])->name('tournament.show');

Route::get('/generate_Matches/{id}', [MatchController::class, 'generate_Matches'])
    ->name('generate_Matches');
//Route::get('/getAllMatches/{id}', [IndexController::class, 'getAllMatches'])->name('getAllMatches');

Route::post('/giveScores', [MatchController::class, 'giveScores'])->name('giveScores');

Route::get('/', [IndexController::class, 'index']);
