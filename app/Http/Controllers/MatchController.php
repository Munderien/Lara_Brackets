<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Tournament;
use App\Models\Player;
use App\Models\Matches;
use App\Models\Score;

class MatchController extends Controller
{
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

            if ($isbye) {
                $bye--;
                $i--;
            }
        }
        return redirect()->back()->with('success', "Round {$m_round} generated");
    }
    public function byeFunctionality($t_id)
    {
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

        // Volgende round

        $currentRound = $match->m_round;
        $tournamentId = $match->t_id;

        $openMatches = Matches::where('t_id', $tournamentId)
            ->where('m_round', $currentRound)
            ->whereNull('p_wid')
            ->count();

        if ($openMatches == 0) {
            $this->generate_Matches($tournamentId);
        }


        return redirect()->back();
    }
}
