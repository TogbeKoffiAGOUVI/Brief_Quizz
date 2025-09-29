<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Option;

class QuestionSeeder extends Seeder
{
    public function run()
    {
     
        $q1 = Question::create([
            'content' => 'Quel est le système de numération utilisé par les ordinateurs ?',
            'theme_id' => 1
        ]);

        Option::insert([
            ['text' => 'Décimal', 'is_correct' => false, 'question_id' => $q1->id],
            ['text' => 'Binaire', 'is_correct' => true, 'question_id' => $q1->id],
            ['text' => 'Hexadécimal', 'is_correct' => false, 'question_id' => $q1->id],
            ['text' => 'Octal', 'is_correct' => false, 'question_id' => $q1->id],
        ]);

        
        $q2 = Question::create([
            'content' => 'Quelle boucle est utilisée pour répéter tant qu’une condition est vraie ?',
            'theme_id' => 2
        ]);

        Option::insert([
            ['text' => 'for', 'is_correct' => false, 'question_id' => $q2->id],
            ['text' => 'while', 'is_correct' => true, 'question_id' => $q2->id],
            ['text' => 'do-while', 'is_correct' => false, 'question_id' => $q2->id],
            ['text' => 'foreach', 'is_correct' => false, 'question_id' => $q2->id],
        ]);

      
        $q3 = Question::create([
            'content' => 'Quel mot-clé permet de créer une classe en PHP ?',
            'theme_id' => 4
        ]);

        Option::insert([
            ['text' => 'object', 'is_correct' => false, 'question_id' => $q3->id],
            ['text' => 'class', 'is_correct' => true, 'question_id' => $q3->id],
            ['text' => 'function', 'is_correct' => false, 'question_id' => $q3->id],
            ['text' => 'new', 'is_correct' => false, 'question_id' => $q3->id],
        ]);
    }
}
