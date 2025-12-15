<?php

namespace App\Http\Controllers\Web\Admin\Quiz;

use App\Http\Controllers\Controller;
use App\Models\Choice;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

class AdminQuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::all();
        return view('admin.quiz.index', compact('quizzes'));
    }

    public function create()
    {
        return view('admin.quiz.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required'],
            'minimum_score' => ['required','numeric'],
            'success_message' => ['required'],
            'failed_message' => ['required'],
            'level' => ['required', 'in:facile,difficile,moyen']
        ]);

        $quiz = Quiz::where('title', $validated['title'])->first();

        if($quiz) {
            return back()->with(['error' => 'Ce quiz est deja enregistrer.']);
        }

        Quiz::create($validated);

        return back()->with(['success' => 'Votre quiz a ete enregistrer avec succes.']);
    }

    public function edit(Quiz $quiz)
    {
        return view('admin.quiz.edit', compact('quiz'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'title' => 'required',
            'minimum_score' => 'required|numeric',
            'success_message' => 'required',
            'failed_message' => 'required',
            'level' => ['required', 'in:facile,difficile,moyen']
        ]);

        $old = Quiz::where('title', $validated['title'])->first();

        if($old && $old->id != $quiz->id) {
            return back()->with(['error' => 'Ce quiz est deja enregistrer.']);
        }

        $quiz->update($validated);

        return to_route('admin.quizzes.index')->with(['success' => "Votre quiz a ete mis a jour"]);
    }

    public function destroy(Quiz $quiz)
    {
        Choice::join('questions', 'choices.question_id', '=', 'questions.id')
            ->where('questions.quiz_id', $quiz->id)->delete();

        Question::where('quiz_id', $quiz->id)->delete();

        $quiz->delete();

        return back()->with(['success' => "Votre quiz a ete supprimer avec succes"]);
    }
}
