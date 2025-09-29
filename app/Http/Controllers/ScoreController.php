<?php

namespace App\Http\Controllers;

use App\Models\Score;

class ScoreController extends Controller
{
    public function show($userId)
    {
        return Score::with('phase')
            ->where('user_id', $userId)
            ->get(); 
    }
}
