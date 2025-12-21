<?php

    namespace App\Http\Controllers\Api\Question;

    use App\Http\Controllers\Controller;
    use App\Models\Question;
    use Illuminate\Http\Request;

    class ApiQuestionController extends Controller
    {
        public function all(Request $request)
        {
            $questions = Question::where('quiz_id', $request->get('quiz'))
                ->with("choices:id,question_id,value")
                ->get(['id', 'title'])
                ->shuffle();

            return response()->json($questions);
        }
    }
