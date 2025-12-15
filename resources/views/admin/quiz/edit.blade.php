@extends('admin.template')

@section('title', 'Editer un quiz')

@section('content')
    <x-form action="{{ route('admin.quizzes.update', ['quiz' => $quiz]) }}" method="put">
        <x-back-button href="{{ route('admin.quizzes.index') }}"/>

        <h4 class="text-center">Editer un quizz</h4>
        <x-alert-message />

        <div class="vstack gap-2">
            <x-input id="quiz__title" name="title" label="Titre" value="{{ old('title', $quiz->title) }}"/>
            <div>
                <label for="quiz__level" class="form-label">Niveau de difficulte</label>
                <select name="level" id="quiz__level" class="form-select">
                    <option value="facile" @selected(old('level', $quiz->level) == 'facile')>Facile</option>
                    <option value="moyen" @selected(old('level', $quiz->level) == 'moyen')>Moyen</option>
                    <option value="difficile" @selected(old('level', $quiz->level) == 'difficile')>Difficile</option>
                </select>
            </div>
            <x-input id="quiz__score" name="minimum_score" label="Score minimum" type="number"
                     value="{{ old('minimum_score', $quiz->minimum_score) }}"/>
            <x-input id="quiz__success" name="success_message" label="Message de succes"
                     value="{{ old('success_message', $quiz->success_message) }}"/>
            <x-input id="quiz__failed" name="failed_message" label="Message d'echec"
                     value="{{ old('failed_message', $quiz->failed_message) }}"/>
        </div>
        <x-button-submit>Enregistrer</x-button-submit>
    </x-form>
@endsection