<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    //
    protected $fillable = [
        's_str'
    ];
    public function matches() {
        return $this->hasMany(Matches::class);
    }
}
