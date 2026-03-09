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

        return redirect()->back();
    }
    /*
    Edit existing Tournament with the new values

    Find tournament based on the id in the url

    If tournament has already started, you cant make any changes to it
    Get new data given from user
    Save data with given values and update Tournament to the database
    */
    public function edit_tourney(Request $request, $id)
    {
        $data = Tournament::find($id);

        if ($data->t_started) {
            return redirect()->back()->with('error', 'Toernooi is al begonnen en kan geen aanpassingen bevatten');
        }

        $data->t_name = $request->t_name;
        $data->t_date = $request->t_date;
        $data->t_started = request('t_started') ? 1 : 0;
        $data->save();

        return redirect()->back();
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

        return redirect()->back();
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

        if ($tournament->t_date <= $date) {
            $tournament->t_started = 1;
        }
        $tournament->save();
    }
}
?>