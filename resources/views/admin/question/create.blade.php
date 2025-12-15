@extends('admin.template')

@section('title', 'Ajouter une question')

@section('content')
    <x-form action="{{ route('admin.question.store', ['quiz' => $quiz]) }}" method="post">
        <x-back-button href="{{ route('admin.question.index', ['quiz' => $quiz]) }}" />

        <h4 class="text-center">Ajouter une question</h4>

        <x-alert-message />

        <div class="vstack gap-2">
            <x-input name="title" id="question__title" label="Titre" value="{{ old('title') }} "/>
        </div>

        <x-button-submit>Enregistrer</x-button-submit>
    </x-form>
@endsection