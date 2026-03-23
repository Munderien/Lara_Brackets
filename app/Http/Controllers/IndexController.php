<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Support\Facades\Redirect;

use App\Models\Tournament;
use App\Models\Player;
use App\Models\Matches;
use App\Models\Score;
use Illuminate\Notifications\Action;

class IndexController extends Controller
{
    // Returnes the webpages of the website
    public function test()
    {
        return view('welcome');
    }
    public function index()
    {
        return view('index');
    }
    public function home()
    {
        return view('home');
    }
    public function AllTournaments()
    {
        return view('AllTournaments');
    }
    public function allPlayers($id)
    {
        $tournament = Tournament::findOrFail($id);
        $players = Player::where('t_id', $id)->get();

        return view('allPlayers', compact('tournament', 'players'));
    }
}
