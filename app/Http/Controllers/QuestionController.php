<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Option;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index()
    {
        return Question::with('options', 'theme')->get(); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string',
            'theme_id' => 'required|exists:themes,id',
            'options' => 'required|array|min:2',
            'options.*.text' => 'required|string',
            'options.*.is_correct' => 'required|boolean'
        ]);

        $question = Question::create([
            'content' => $request->content,
            'theme_id' => $request->theme_id
        ]);

        foreach ($request->options as $opt) {
            Option::create([
                'text' => $opt['text'],
                'is_correct' => $opt['is_correct'],
                'question_id' => $question->id
            ]);
        }

        return $question->load('options');
    }

    public function show($id)
    {
        return Question::with('options')->findOrFail($id);
    }

    public function destroy($id)
    {
        Question::destroy($id);
        return response()->json(['message' => 'Question supprimée']);
    }
}

