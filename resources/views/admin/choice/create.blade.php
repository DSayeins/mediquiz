@extends('admin.template')

@section('title', 'Ajouter un choix')

@section('content')
    <x-form action="{{ route('admin.choice.store', ['question' => $question]) }}" method="post">
        <x-back-button href="{{ route('admin.choice.index', ['question' => $question]) }}" />

        <h4 class="text-center">Ajouter un choix</h4>

        <x-alert-message />
        <p>
            <b>Question: </b>{{ $question->title }}
        </p>

        <div class="vstack gap-2">
            <x-input name="value" id="choice__value" label="Choix" value="{{ old('choice') }} "/>
            <div>
                <label for="select__answer" class="form-label">Est-ce la reponse</label>
                <select name="is_answer" id="select__answer" class="form-control @error('is_answer') is-invalid
                @enderror">
                    <option value="1" @selected(old('is_answer') == 1)>Oui</option>
                    <option value="0" @selected(old('is_answer') == 0)>Non</option>
                </select>
                @error('is_answer')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <x-button-submit>Enregistrer</x-button-submit>
    </x-form>
@endsection