<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Support\Facades\Redirect;

use App\Models\Tournament;
use App\Models\Player;

class TournamentController extends Controller
{
    /*
    Add tournament

    Get tournament model
    Add data given from the user and insert into the model
    Save model and add tournament to the database
    */
    public function add_tourney(Request $request)
    {
        $data = new Tournament;

        $data->t_name = $request->t_name;
        $data->t_date = $request->t_date;
        $data->t_started = false;

        $data->save();

        return redirect()->route('home')->with('success', 'toernooi toegevoegd');
    }
    /*
    Edit existing Tournament with the new values

    Find tournament based on the id in the url

    If tournament has already started, you cant make any changes to it
    Get new data given from user
    Save data with given values and update Tournament to the database

    Update: Had to count players and when it is less than 2, you cant start the tournament
    */
    public function edit_tourney(Request $request, $id)
    {
        $oldtournament = Tournament::findOrFail($id);

        if ($oldtournament->t_started === 1) {
            return redirect()->back()->with('error', 'Geen aanpassingen aan toernooi als die al gestart is');
        }
        $data = Tournament::find($id);

        $players = Player::where('t_id', $id)->get()->count();

        $data->t_name = $request->t_name;
        $data->t_date = $request->t_date;

        if ($players < 2 && $request->t_started) {

            $data->t_started = 0;

            $data->save();

            return redirect()
                ->route('tournament.show', $id)
                ->with('error', 'Kan geen toernooi starten met minder dan 2 spelers');
        } else {
            $data->t_started = $request->t_started ? 1 : 0;
        }
        $data->save();

        return redirect()->back()->with('success', 'toernooi gewijzigd!');
    }
    /*
    Delete tournament from database

    Get database from url 
    
    Delete tournament from database + everything linked to it
    This is not done through code but the database, bacause of its build in cascade function
    */
    public function delete_tourney(Request $request, $id)
    {
        Tournament::find($id)->delete();

        return redirect()->route('AllTournaments')->with('success', 'toernooi verwijderd!');
    }
    // Show every tournament in database
    public function show_Tournaments(): View
    {
        $tournaments = DB::table('tournaments')->get();

        return view('index', ['tournaments' => $tournaments]);
    }
    /*
    Show one tournament based on its id

    Get tournament based on its id
    Get players linked to the tournament aswell
    */
    public function show_One_Tourney($id)
    {
        $this->checkDate($id);

        $tournament = Tournament::findOrFail($id);
        $players = Player::where('t_id', $id)->get();
        $tournaments = Tournament::all();

        return view('Tournament', compact('tournament', 'players'));
    }
    /*
    Check date of today to determine of the tournament will start automatically

    Checks date of todate
    Get tournament with same id 
    Check if tournament date is already later than today and start it automatically

    Save changes of tournament and push it to database
    */
    public function checkDate($id)
    {
        $date = today()->format('Y-m-d');
        $tournament = Tournament::findOrFail($id);
        $players = Player::where('t_id', $id)->count();

        if ($tournament->t_date <= $date) {
            if ($players > 1)
                $tournament->t_started = 1;
            else
                return redirect()->route('tournament.show', $id)->with('error', 'Kan niet autostarten omdat er minder als 2 spelers zijn');
        }

        $tournament->save();
    }
}
