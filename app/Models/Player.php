<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    //
    protected $fillable = [
        'p_name',
        'p_school',
        't_id'
    ];
    public function tournaments() {
        return $this->hasMany(Tournament::class);
    }
    public function matches() {
        return $this->hasMany(Matches::class);
    }
}
