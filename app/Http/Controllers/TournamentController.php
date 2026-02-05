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
    public function add_tourney(Request $request)
    {
        $data = new Tournament;

        $data->t_name = $request->t_name;
        $data->t_date = $request->t_date;
        $data->t_started = false;

        $data->save();

        return redirect()->back();
    }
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
    public function delete_tourney(Request $request, $id)
    {
        Tournament::find($id)->delete();

        return redirect::to("http://127.0.0.1:8000/");
    }
    public function show_Tournaments(): View
    {
        $tournaments = DB::table('tournaments')->get();

        return view('index', ['tournaments' => $tournaments]);
    }
    public function show_One_Tourney($id)
    {
        $this->checkDate($id);

        $tournament = Tournament::findOrFail($id);
        $players = Player::where('t_id', $id)->get();

        return view('Tournament', compact('tournament', 'players'));
    }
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