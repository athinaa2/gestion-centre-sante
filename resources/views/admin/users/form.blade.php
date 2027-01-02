@extends('layouts.dashboard', ['role' => 'admin', 'unreadCount' => 0])
@section('title', $user->exists ? 'Modifier le compte' : 'Nouveau compte')

@section('content')
    <form class="card form-card" method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        @foreach (['last_name' => 'Nom', 'first_name' => 'Prénom', 'email' => 'Adresse e-mail'] as $name => $label)
            <div class="field">
                <label for="{{ $name }}">{{ $label }}</label>
                <input id="{{ $name }}" name="{{ $name }}" type="{{ $name === 'email' ? 'email' : 'text' }}" value="{{ old($name, $user->$name) }}" required
                       aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}">
                @error($name)<p class="field-error">{{ $message }}</p>@enderror
            </div>
        @endforeach

        @unless ($user->exists)
            <div class="field">
                <label for="role">Rôle</label>
                <select id="role" name="role" required>
                    @foreach (['doctor', 'nurse', 'admin'] as $key)
                        <option value="{{ $key }}" @selected(old('role') === $key)>{{ $roles[$key] }}</option>
                    @endforeach
                </select>
                @error('role')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        @endunless

        <button class="btn btn--primary" type="submit">Enregistrer</button>
        <a class="btn btn--outline" href="{{ route('admin.users') }}">Annuler</a>
    </form>
@endsection
