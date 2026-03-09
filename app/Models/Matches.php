<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matches extends Model
{
    //
    protected $fillable = [
        'm_round',
        't_id',
        'p_id1',
        'p_id2',
        's_id',
        'p_wid' // player winner id
    ];
    public function scores() {
        return $this->belongsTo(Score::class, 's_id', 'id');
    }
    public function players() {
        return $this->belongsTo(Player::class);
    }
    public function player1() {
        return $this->belongsTo(Player::class, 'p_id1');
    }
    public function player2() {
        return $this->belongsTo(Player::class, 'p_id2');
    }
    public function tournaments() {
        return $this->belongsTo(Tournament::class);
    }
}
