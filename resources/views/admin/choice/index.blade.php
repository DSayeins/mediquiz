@extends('admin.template')

@section('title', 'Reponse')

@section('content')
    <x-section>
        <x-header>
            <h3>Liste des reponses</h3>
            <p>
                <b>Question: </b> {{ $question->title }}
            </p>
        </x-header>

        <div class="hstack justify-content-between">
            <x-back-button href="{{ route('admin.question.index', ['quiz' => $question->quiz])}}" />
            <x-add-button href="{{ route('admin.choice.create', ['question' => $question]) }}"/>
        </div>

        <x-alert-message />

        @if($choices->count() > 0)
            <ul class="list-group">
                @foreach($choices as $choice)
                    <li class="list-group-item hstack justify-content-between">
                        <div>
                            <b>{{ $choice->value }}</b>
                            @if($choice->is_answer == 1)
                                <span class="badge bg-primary">reponse</span>
                            @endif
                        </div>
                        <x-dropdown>
                            <a href="{{ route('admin.choice.edit', ['choice' => $choice]) }}"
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