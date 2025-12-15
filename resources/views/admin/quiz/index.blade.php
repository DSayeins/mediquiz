@extends('admin.template')

@section('title', 'Quizzes')

@section('content')
    <x-section>
        <x-header>
            <h3>Liste des quizzes</h3>
        </x-header>

        <div class="hstack">
            <x-add-button href="{{ route('admin.quizzes.create') }}" class="ms-auto" />
        </div>

        @if($quizzes->count() > 0)
            <ul class="list-group">
                @foreach($quizzes as $quiz)
                    <li class="list-group-item">
                        <span class="badge text-bg-info">{{ $quiz->level }}</span>
                        <div class="hstack justify-content-between">
                            <div>
                                <b>{{ $quiz->title }}</b>
                                <span class="badge text-bg-primary rounded-pill">{{ $quiz->questions->count() }}</span>
                            </div>
                            <x-dropdown>
                                <a href="{{ route('admin.question.index', ['quiz' => $quiz]) }}"
                                   class="dropdown-item">Liste des questions</a>
                                <a href="{{ route('admin.quizzes.edit', ['quiz' => $quiz]) }}"
                                   class="dropdown-item">modifier</a>

                                <x-modal-button label="supprimer" target="modal__{{ $quiz->id }}" class="dropdown-item"/>
                            </x-dropdown>
                        </div>
                        <x-modal id="modal__{{ $quiz->id }}">
                            <p>
                                Voulez-vous supprimer le quiz <b>{{ $quiz->title }} ?</b>
                            </p>
                            <form action="{{ route('admin.quizzes.destroy', ['quiz' => $quiz]) }}">
                                @method('DELETE')
                                @csrf
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                        </x-modal>
                    </li>
                @endforeach
            </ul>
        @else
            <x-not-found />
        @endif
    </x-section>
@endsection