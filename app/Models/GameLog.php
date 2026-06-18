<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameLog extends Model
{
    protected $fillable = ['team_name', 'total_stores', 'mvp_drinker', 'vomit_king'];
}
