@extends('auth.template')

@section('title', 'Connexion')

@section('content')
    <form
            action="{{ route('auth.authenticate') }}"
            class="border rounded shadow position-absolute start-50 top-50 translate-middle p-2 vstack gap-3"
            style="width: 400px"
            method="post">
        @csrf
        <h3>Se connecter</h3>

        <p class="m-0">Veuillez renseigner vos informations pour avoir acces a la plateforme.</p>

        <x-alert-message />

        <x-input label="Email" id="email__field" name="email" type="email"/>
        <x-input label="Mot de passe" id="password__field" name="password" type="password" />
        <x-checkbox id="check__field" label="Afficher le mot de passe" />

        <x-button-submit>Connexion</x-button-submit>
    </form>
@endsection

@section('js')
    <script>
        const checkfield = document.getElementById('check__field')
        const passwordField = document.getElementById('password__field')

        if(checkfield) {
            checkfield.addEventListener('change', (e) => {
                if(passwordField) {
                    passwordField.type = e.target.checked ? 'text' : 'password'
                }
            })
        }
    </script>
@endsection