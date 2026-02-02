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
        return $this->belongsTo(Score::class);
    }
    public function players() {
        return $this->belongsTo(Player::class);
    }
    public function tournaments() {
        return $this->belongsTo(Tournament::class);
    }
}
