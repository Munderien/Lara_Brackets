<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Player;

class Tournament extends Model
{
    //
    protected $fillable = [
        't_name',
        't_date',
        't_started'
    ];
    public function matches() {
        return $this->hasMany(Matches::class);
    }
    public function players() {
        return $this->belongsTo(Player::class, 't_id', 'id');
    }
}
