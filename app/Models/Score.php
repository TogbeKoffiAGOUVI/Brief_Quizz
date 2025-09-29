<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    protected $fillable = ['user_id', 'phase_id', 'points'];

    // Un score appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un score est lié à une phase
    public function phase()
    {
        return $this->belongsTo(Phase::class);
    }
}

