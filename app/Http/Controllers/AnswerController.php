<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Option;
use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnswerController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'question_id' => 'required|exists:questions,id',
            'option_id' => 'required|exists:options,id'
        ]);

        $existing = Answer::where('user_id', $request->user_id)
            ->where('question_id', $request->question_id)
            ->first();

        if ($existing) {
            return response()->json(['message' => 'Déjà répondu à cette question'], 403);
        }

        $answer = Answer::create($request->all());

        $option = Option::find($request->option_id);
        if ($option->is_correct) {
            $phaseId = $option->question->theme->phase->id;
            $points = $option->question->theme->phase->points;

            Score::updateOrCreate(
                ['user_id' => $request->user_id, 'phase_id' => $phaseId],
                ['points' => DB::raw("points + $points")]
            );
        }

        return response()->json(['message' => 'Réponse enregistrée']);
    }
}
