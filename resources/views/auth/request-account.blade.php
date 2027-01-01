@extends('layouts.auth')

@section('title', 'Demande de compte')
@section('panel_badge', 'Nouveau patient')
@section('panel_title', 'Rejoignez notre centre d’imagerie.')
@section('panel_text', 'Votre demande est validée par l’administrateur, puis vous recevez vos accès.')
@section('footnote', 'Vos données de santé restent strictement confidentielles.')

@section('content')
    <h1>Demande de compte</h1>
    <p class="auth-lead">Compte patient : remplissez le formulaire.</p>

    <form method="POST" action="{{ Route::has('account-requests.store') ? route('account-requests.store') : '#' }}" novalidate>
        @csrf

        <div class="form-row">
            <div class="field">
                <label for="last_name">Nom</label>
                <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}" autocomplete="family-name" placeholder="Votre nom" required
                       aria-invalid="{{ $errors->has('last_name') ? 'true' : 'false' }}" @error('last_name') aria-describedby="last_name-error" @enderror>
                @error('last_name')
                    <p class="field-error" id="last_name-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="field">
                <label for="first_name">Prénom</label>
                <input id="first_name" name="first_name" type="text" value="{{ old('first_name') }}" autocomplete="given-name" placeholder="Votre prénom" required
                       aria-invalid="{{ $errors->has('first_name') ? 'true' : 'false' }}" @error('first_name') aria-describedby="first_name-error" @enderror>
                @error('first_name')
                    <p class="field-error" id="first_name-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="nom@exemple.com" required
                   aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @error('email') aria-describedby="email-error" @enderror>
            @error('email')
                <p class="field-error" id="email-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-row">
            <div class="field">
                <label for="phone">Téléphone</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="06 00 00 00 00" required
                       aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}" @error('phone') aria-describedby="phone-error" @enderror>
                @error('phone')
                    <p class="field-error" id="phone-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="field">
                <label for="birth_date">Date de naissance</label>
                <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date') }}" max="{{ now()->toDateString() }}" autocomplete="bday" required
                       aria-invalid="{{ $errors->has('birth_date') ? 'true' : 'false' }}" @error('birth_date') aria-describedby="birth_date-error" @enderror>
                @error('birth_date')
                    <p class="field-error" id="birth_date-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="field">
            <label for="gender">Sexe</label>
            <select id="gender" name="gender" required
                    aria-invalid="{{ $errors->has('gender') ? 'true' : 'false' }}" @error('gender') aria-describedby="gender-error" @enderror>
                <option value="" @selected(old('gender') === null || old('gender') === '')>Choisir</option>
                <option value="female" @selected(old('gender') === 'female')>Femme</option>
                <option value="male" @selected(old('gender') === 'male')>Homme</option>
            </select>
            @error('gender')
                <p class="field-error" id="gender-error">{{ $message }}</p>
            @enderror
        </div>

        <p class="info-note">Vous recevrez un lien pour choisir votre mot de passe après validation de votre demande.</p>

        <button class="btn btn--primary btn--block" type="submit">Envoyer la demande</button>
    </form>

    <p class="auth-switch">Déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></p>
@endsection
