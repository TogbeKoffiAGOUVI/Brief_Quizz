<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    protected $fillable = ['title', 'phase_id'];

    // Un thème appartient à une phase
    public function phase()
    {
        return $this->belongsTo(Phase::class);
    }

    // Un thème contient plusieurs questions
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
