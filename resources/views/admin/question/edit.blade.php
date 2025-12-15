@extends('admin.template')

@section('title', 'Editer une question')

@section('content')
    <x-form action="{{ route('admin.question.update', ['question' => $question]) }}" method="put">
        <x-back-button href="{{ route('admin.question.index', ['quiz' => $question->quiz]) }}" />

        <h4 class="text-center">Editer une question</h4>

        <x-alert-message />

        <div class="vstack gap-2">
            <x-input name="title" id="question__title" label="Titre" value="{!! old('title', $question->title) !!} "/>
        </div>

        <x-button-submit>Enregistrer</x-button-submit>
    </x-form>
@endsection