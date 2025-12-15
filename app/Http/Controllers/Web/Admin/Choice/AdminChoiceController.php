<?php

    namespace App\Http\Controllers\Web\Admin\Choice;

    use App\Http\Controllers\Controller;
    use App\Models\Choice;
    use App\Models\Question;
    use Illuminate\Http\Request;

    class AdminChoiceController extends Controller
    {
        public function index(Question $question)
        {
            $choices = Choice::where('question_id', $question->id)->get();

            return view('admin.choice.index', compact('question', 'choices'));
        }

        public function create(Question $question)
        {
            return view('admin.choice.create', compact('question'));
        }

        public function store(Request $request, Question $question)
        {
            $validated = $request->validate([
                'value' => ['required'],
                'is_answer' => ['required', 'numeric', 'in:0,1']
            ]);

            $choice = Choice::where('value', $validated['value'])
                ->where('question_id', $question->id)->first();

            if ($choice) {
                return back()->with(['error' => "Ce choix existe pour la question ($question->title)"]);
            }

            $validated['question_id'] = $question->id;

            if($validated['is_answer'] == 1) {
                Choice::where('question_id', $question->id)->update(['is_answer' => 0]);
            }

            Choice::create($validated);

            return back()->with(['success' => "Choix ajouter pour la question ($question->title)"]);
        }

        public function edit(Choice $choice)
        {
            return view('admin.choice.edit', compact('choice'));
        }

        public function update(Request $request, Choice $choice)
        {
            $validated = $request->validate([
                'value' => ['required'],
                'is_answer' => ['required', 'numeric', 'in:0,1']
            ]);

            $isset = Choice::where('value', $validated['value'])
                ->where('question_id', $choice->question_id)->first();

            if ($isset && $isset->id != $choice->id) {
                return back()->with(['error' => "Ce choix existe pour la question ({$choice->question->title})"]);
            }

            if($validated['is_answer'] == 1) {
                Choice::where('question_id', $choice->question_id)->update(['is_answer' => 0]);
            }

            $choice->update($validated);

            return to_route('admin.choice.index', ['question' => $choice->question])
                ->with(['success' => "Choix mis a jour pour la question ({$choice->question->title})"]);
        }
    }
