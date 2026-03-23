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
    /*
    Generate matches based on tournament id 
    
    Get the round number based on which and if there was a last round, if not its round 1 otherwise its lastround plus 1
    Check if there are unfinished matches from previous round (if there are, there cant be a next round)
    
    If it is round one, get all players and put them in a match, else get the previous round winners 
    If there is only one player found, then he or she wins the tournament

    For the first round, check if bye function is needed and put the players against other players OR a bye if they have no opponent
    */
    public function generate_Matches($t_id)
    {

        $tournament = Tournament::findOrFail($t_id);

        if ($tournament->t_started != 1) {
            return redirect()->route('matches.show', $t_id)->with('error', 'Start eerst het toernooi!');
        }

        $lastRound = Matches::where('t_id', $t_id)->max('m_round');
        $m_round = $lastRound ? $lastRound + 1 : 1;

        if ($m_round > 1) {
            $unfinished = Matches::where('t_id', $t_id)
                ->where('m_round', $m_round - 1)
                ->whereNull('p_wid')
                ->exists();

            if ($unfinished) {
                return redirect()->route('matches.show', $t_id)->with('error', 'Finish current round first');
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
            return redirect()->route('matches.show', $t_id)->with('success', "{$winner->p_name} heeft gewonnen!");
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
        return redirect()->route('matches.show', $t_id)->with('success', "Round {$m_round} generated");
    }
    /*
    Calculates how many byés are needed in a tournament

    Get tot number of players in the tournament
    Find the nearest power of 2 that is greater than or equal to the player count
    Calculate the difference between the power of 2 and the player count
    Return the number of byes required to complete the bracket
    */
    public function byeFunctionality($t_id)
    {
        $s = Player::where('t_id', $t_id)->count();
        $m = 1;

        while ($m < $s) {
            $m *= 2;
        }

        return $m - $s;
    }
    /*
    Get all matches based on if played or not

    update: had to give player id with the match model so the player data got send instead of only the id
    */
    public function getAllMatches($id)
    {
        $tournament = Tournament::findOrFail($id);

        $matches = Matches::with(['player1', 'player2'])
            ->where('t_id', $id)
            ->orderBy('m_round')
            ->get();

        $rounds = $matches->groupBy('m_round');

        return view('Match', [
            'tournament' => $tournament,

            'openMatches' => $matches->whereNull('p_wid'),
            'scoredMatches' => $matches->whereNotNull('p_wid'),

            'rounds' => $rounds 
        ]);
    }
    /*
    Give score to match 

    Get match from request form
    Fill in player's score
    Compare players score to see who won 
    Update match row with score and the player who won

    If there are no more matches to be played, the matches will be generated automatically
    */
    public function giveScores(Request $request)
    {
        $match = Matches::where('id', $request->match_id)
            ->whereNull('s_id')
            ->firstOrFail();

        $s1 = (int) $request->s1;
        $s2 = (int) $request->s2;

        if ($s1 < 0 || $s2 < 0) {
            return back()->with('error', 'Mag geen scores lager dan 0');
        }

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


        return redirect()->route('matches.show', $tournamentId)->with('success', 'Score gegeven!');
    }
}
