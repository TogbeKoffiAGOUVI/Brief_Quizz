<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['content', 'theme_id'];

    // Une question appartient à un thème
    public function theme()
    {
        return $this->belongsTo(Theme::class);
    }

    // Une question a plusieurs options de réponse
    public function options()
    {
        return $this->hasMany(Option::class);
    }

    // Une question peut avoir plusieurs réponses d'utilisateurs
    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}

