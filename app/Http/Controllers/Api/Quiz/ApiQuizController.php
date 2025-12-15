<?php

namespace App\Http\Controllers\Api\Quiz;

use App\Http\Controllers\Controller;
use App\Models\Quiz;

class ApiQuizController extends Controller
{
    public function all()
    {
        $quizzes = Quiz::all(['id', 'title', 'minimum_score', 'success_message', 'failed_message']);
//        $quizzes = Quiz::with(['questions' => function ($q) {
//            $q->with('choices');
//        }])->get();

        return response()->json($quizzes);
    }
}
