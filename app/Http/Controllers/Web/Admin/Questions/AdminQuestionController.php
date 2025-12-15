<?php

    namespace App\Http\Controllers\Web\Admin\Questions;

    use App\Http\Controllers\Controller;
    use App\Models\Question;
    use App\Models\Quiz;
    use Illuminate\Http\Request;

    class AdminQuestionController extends Controller
    {
        public function index(Request $request, Quiz $quiz)
        {
            $questions = Question::where('quiz_id', $quiz->id)->get();

            return view('admin.question.index', compact('questions', 'quiz'));
        }

        public function create(Quiz $quiz)
        {
            return view('admin.question.create', compact('quiz'));
        }

        public function store(Request $request, Quiz $quiz)
        {
            $validated = $request->validate([
                'title' => ['required']
            ]);

            $question = Question::where('quiz_id', $quiz->id)
                ->where('title', $validated['title'])
                ->first();

            if ($question) {
                return back()->with(['error' => "Cette question existe deja dans le quiz ($quiz->title)"]);
            }

            $validated['quiz_id'] = $quiz->id;

            Question::create($validated);

            return back()->with(['success' => "Votre question a ete enregistrer avec succes."]);
        }

        public function edit(Question $question)
        {
            return view('admin.question.edit', compact('question'));
        }

        public function update(Request $request, Question $question)
        {
            $validated = $request->validate([
                'title' => ['required']
            ]);

            $isset = Question::where('title', $validated['title'])
                ->where('quiz_id', $question->quiz_id)
                ->with('quiz')
                ->first();

            if ($isset && $isset->id != $question->id) {
                return back()->with(['error' => "Cette question existe deja dans le quiz ({$isset->quiz->title})"]);
            }

            $question->update($validated);

            return to_route('admin.question.index', ['quiz' => $question->quiz])
                ->with(['success' => 'Votre question a ete mis a jour.']);
        }
    }
