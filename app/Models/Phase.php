<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Phase extends Model
{
    protected $fillable = ['title', 'points'];

    // Une phase contient plusieurs thèmes
    public function themes()
    {
        return $this->hasMany(Theme::class);
    }

    // Une phase a des scores pour chaque utilisateur
    public function scores()
    {
        return $this->hasMany(Score::class);
    }
}
