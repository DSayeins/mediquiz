<?php

namespace App\Http\Controllers\Api\Quiz;

use App\Http\Controllers\Controller;
use App\Models\Quiz;

class ApiQuizController extends Controller
{
    public function all()
    {
        $quizzes = Quiz::all(['id', 'title', 'level'])->shuffle();
        return response()->json($quizzes);
    }

    public function one(int $id)
    {
        $quiz = Quiz::where('id', $id)
            ->with(['questions:id,title' => function ($q) {
                $q->with('choices:id,value');
            }])
            ->get(['id', 'title']);

        return response()->json($quiz);
    }
}
