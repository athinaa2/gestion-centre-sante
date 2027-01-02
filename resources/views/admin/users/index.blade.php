@extends('layouts.dashboard', ['role' => 'admin', 'unreadCount' => 0])
@section('title', 'Utilisateurs')

@section('content')
    @if (session('reset_link'))
        <x-alert type="warning" title="Lien à remettre à l’utilisateur (60 min, affiché une seule fois)">
            <input type="text" readonly value="{{ session('reset_link') }}" aria-label="Lien de choix du mot de passe" size="80">
        </x-alert>
    @endif

    <p>
        <a class="btn btn--primary btn--sm" href="{{ route('admin.users.create') }}">Ajouter un compte</a>
        <a class="btn btn--outline btn--sm" href="{{ route('admin.users') }}" @if ($role === '') aria-current="page" @endif>Tous</a>
        @foreach ($roles as $key => $label)
            <a class="btn btn--outline btn--sm" href="{{ route('admin.users', ['role' => $key]) }}" @if ($role === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </p>

    <section class="card">
        <x-data-table caption="Comptes utilisateurs" :columns="['Nom', 'E-mail', 'Rôle', 'Statut', 'Actions']">
            @forelse ($users as $item)
                <tr>
                    <th scope="row">{{ $item->last_name }} {{ $item->first_name }}</th>
                    <td>{{ $item->email }}</td>
                    <td>{{ $roles[$item->role] ?? $item->role }}</td>
                    <td><x-badge :status="$item->is_active ? 'Actif' : 'Désactivé'" /></td>
                    <td>
                        <a class="btn btn--outline btn--sm" href="{{ route('admin.users.edit', $item) }}">Modifier</a>
                        @unless ($item->is(auth()->user()))
                            <form method="POST" action="{{ route('admin.users.toggle', $item) }}">
                                @csrf
                                <button class="btn btn--sm {{ $item->is_active ? 'btn--danger-outline' : 'btn--primary' }}" type="submit">
                                    {{ $item->is_active ? 'Désactiver' : 'Activer' }}
                                </button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Aucun compte trouvé.</td></tr>
            @endforelse
        </x-data-table>

        @if ($users->previousPageUrl())<a class="btn btn--outline btn--sm" href="{{ $users->previousPageUrl() }}">Précédent</a>@endif
        @if ($users->hasMorePages())<a class="btn btn--outline btn--sm" href="{{ $users->nextPageUrl() }}">Suivant</a>@endif
    </section>
@endsection
