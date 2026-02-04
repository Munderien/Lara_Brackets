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
use XMLReader;

class IndexController extends Controller
{
    // Returned the welcome page from the controller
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
    public function add_player(Request $request)
    {
        if ($request->hasFile('XMLfile')) {
            $file = $request->file('XMLfile');
            $this->readXML($file->getRealPath(), $request->t_id);
            return redirect()->back()->with('success', 'Players imported');
        }

        $data = new Player;

        $data->p_name = $request->p_name;
        $data->p_school = $request->p_school;
        $data->t_id = $request->t_id;

        $data->save();

        return redirect()->back();
    }
    public function edit_player(Request $request, $id)
    {
        $data = Player::find($id);

        $data->p_name = $request->p_name;
        $data->p_school = $request->p_school;
        $data->t_id = $request->t_id;

        $data->save();

        return redirect()->back();
    }
    public function delete_player(Request $request, $tournamentId)
    {
        Player::where('id', $request->player_id)
            ->where('t_id', $tournamentId)
            ->delete();

        return redirect()->back()->with('success', 'Player deleted');
    }
    public function show_Players()
    {
        $players = DB::table('players')->get();

        return view('Tournament', compact('players'));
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

    public function generate_Matches($t_id)
    {
        $lastRound = Matches::where('t_id', $t_id)->max('m_round');
        $m_round = $lastRound ? $lastRound + 1 : 1;

        if ($m_round > 1) {
            $unfinished = Matches::where('t_id', $t_id)
                ->where('m_round', $m_round - 1)
                ->whereNull('p_wid')
                ->exists();

            if ($unfinished) {
                return redirect()->back()->with('error', 'Finish current round first');
            }
        }

        if ($m_round == 1) {
            $players = Player::where('t_id', $t_id)->pluck('id');
        } else {
            $players = Matches::where('t_id', $t_id)
                ->where('m_round', $m_round - 1)
                ->whereNotNull('p_wid')
                ->pluck('p_wid');
        }

        if ($players->count() === 1) {
            $winner = Player::find($players->first());
            return redirect()->back()->with('success', "{$winner->p_name} heeft gewonnen!");
        }

        $bye = $m_round == 1 ? $this->byeFunctionality($t_id) : 0;
        for ($i = 0; $i < $players->count(); $i += 2) {
            $isbye = $bye > 0;

            Matches::create([
                'm_round' => $m_round,
                't_id'    => $t_id,
                'p_id1'   => $players[$i],
                'p_id2'   => $isbye ? null : $players[$i + 1],
                's_id'    => null,
                'p_wid'   => $isbye ? $players[$i] : null,
            ]);

            if($isbye) {
                $bye--;
                $i--;
            }

        }
        return redirect()->back()->with('success', "Round {$m_round} generated");
    }

    public function byeFunctionality($t_id) {
        $s = Player::where('t_id', $t_id)->count();
        $m = 1;

        while ($m < $s) {
            $m *= 2;
        }

        return $m - $s;
    }
    public function getAllMatches($id)
    {
        return view('Match', [
            'tournament' => Tournament::findOrFail($id),

            'openMatches' => Matches::where('t_id', $id)
                ->whereNull('p_wid')
                ->get(),

            'scoredMatches' => Matches::where('t_id', $id)
                ->whereNotNull('s_id')
                ->get(),
        ]);
    }
    public function giveScores(Request $request)
    {
        $match = Matches::where('id', $request->match_id)
            ->whereNull('s_id')
            ->firstOrFail();

        $s1 = (int) $request->s1;
        $s2 = (int) $request->s2;

        $score = Score::create([
            's_str' => $s1 . '-' . $s2
        ]);

        if ($s1 > $s2) {
            $winnerId = $match->p_id1;
        } elseif ($s2 > $s1) {
            $winnerId = $match->p_id2;
        } else {
            return back()->with('error', 'Mag geen gelijkspel'); 
        }

        $match->update([
            's_id'  => $score->id,
            'p_wid' => $winnerId,
        ]);

        return redirect()->back();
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
    public function readXML($path, $t_id)
    {
        $batchSize = 100;
        $batchData = [];

        $reader = new XMLReader();
        $reader->open($path);

        while ($reader->read()) {
            if ($reader->nodeType === XMLReader::ELEMENT && $reader->name === 'aanmelding') {
                $aanmeldingXML = $reader->readOuterXml();

                $innerReader = new XMLReader();
                $innerReader->xml($aanmeldingXML);

                $aanmeldingData = [];
                while ($innerReader->read()) {
                    if ($innerReader->nodeType === XMLReader::ELEMENT && $innerReader->depth === 1) {
                        $field = $innerReader->name;
                        $innerReader->read();
                        $value = $innerReader->value;
                        $aanmeldingData[$field] = $value;
                    }
                }
                $batchData[] = [
                    'p_name' => trim(
                        ($aanmeldingData['spelervoornaam']) . ' ' .
                            ($aanmeldingData['spelertussenvoegsels']) . ' ' .
                            ($aanmeldingData['spelerachternaam'])
                    ),
                    'p_school' => $aanmeldingData['schoolnaam'],
                    't_id' => $t_id,
                ];

                if (count($batchData) >= $batchSize) {
                    DB::table('players')->insert($batchData);

                    $batchData = [];
                }
                $innerReader->close();
            }
        }

        if (!empty($batchData)) {
            DB::table('players')->insert($batchData);
        }
        $reader->close();
    }
}
