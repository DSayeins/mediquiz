@extends('admin.template')

@section('title', 'Questions')

@section('content')
    <x-section>
        <x-header>
            <h3>Liste des questions</h3>
            <p>
                <b>Quiz: </b> {{ $quiz->title }}
            </p>
        </x-header>

        <div class="hstack justify-content-between">
            <x-back-button href="{{ route('admin.quizzes.index').'#'.$quiz->id }}" />
            <x-add-button href="{{ route('admin.question.create', ['quiz' => $quiz]) }}"/>
        </div>

        <x-alert-message />

        @if($questions->count() > 0)
            <ul class="list-group">
                @foreach($questions as $question)
                    <li class="list-group-item hstack justify-content-between">
                        <div>
                            <b>{{ $question->title }}</b>
                            <span class="badge bg-primary">{{ $question->choices->count() }}</span>
                        </div>
                        <x-dropdown>
                            <a href="{{ route('admin.choice.index', ['question' => $question]) }}"
                               class="dropdown-item">Liste des choix</a>
                            <a href="{{ route('admin.question.edit', ['question' => $question]) }}"
                               class="dropdown-item">Modifier</a>
                        </x-dropdown>
                    </li>
                @endforeach
            </ul>
        @else
            <x-not-found />
        @endif
    </x-section>
@endsection