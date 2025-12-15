@php
/** @var \App\Models\User $user */
    $user = \Illuminate\Support\Facades\Auth::user();
@endphp
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin | @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="#">MediQuizz</a>
                <div class="nav ms-auto">
                    <a href="#offcanvas" class="nav-link" data-bs-toggle="offcanvas" role="link">Options</a>
                </div>
            </div>
        </nav>

        <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvas">
            <div class="offcanvas-header">
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body vstack gap-3">
                <div class="border-bottom rounded border-2">
                    <h3>{{ $user->name }}</h3>
                    <h5>{{ $user->email }}</h5>
                </div>

                <h4>Menu</h4>
                <div class="vstack gap-2">
                    <a href="{{ route('admin.index') }}" class="btn btn-primary">Home</a>
                    <a href="{{ route('admin.quizzes.index') }}" class="btn btn-primary">Quizzes</a>
                </div>
            </div>
        </div>
    </header>
    <main class="container position-relative pt-3">
        @yield('content')
    </main>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>