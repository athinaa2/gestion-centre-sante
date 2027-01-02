@extends('layouts.dashboard', ['role' => 'admin'])
@section('title', 'Demandes de compte')

@section('content')
    @if (session('reset_link'))
        <x-alert type="warning" title="Lien à remettre au patient (60 min, affiché une seule fois)">
            <input type="text" readonly value="{{ session('reset_link') }}" aria-label="Lien de choix du mot de passe" size="80">
        </x-alert>
    @endif

    @error('rejection_reason')
        <x-alert type="danger">{{ $message }}</x-alert>
    @enderror

    <section class="card">
        <x-data-table caption="Demandes de compte" :columns="['Demandeur', 'Contact', 'Naissance', 'Statut', 'Décision']">
            @forelse ($requests as $item)
                <tr>
                    <th scope="row">{{ $item->last_name }} {{ $item->first_name }}</th>
                    <td>{{ $item->email }}<br>{{ $item->phone }}</td>
                    <td>{{ $item->birth_date->format('d/m/Y') }}</td>
                    <td><x-badge :status="['pending' => 'En attente', 'approved' => 'Validée', 'rejected' => 'Refusée'][$item->status]" /></td>
                    <td>
                        @if ($item->status === 'pending')
                            <form method="POST" action="{{ route('admin.account-requests.approve', $item) }}">
                                @csrf
                                <button class="btn btn--primary btn--sm" type="submit">Approuver</button>
                            </form>
                            <form method="POST" action="{{ route('admin.account-requests.reject', $item) }}">
                                @csrf
                                <div class="field">
                                    <label for="reason-{{ $item->id }}">Motif du refus</label>
                                    <input id="reason-{{ $item->id }}" name="rejection_reason" type="text" maxlength="255" required>
                                </div>
                                <button class="btn btn--danger-outline btn--sm" type="submit">Refuser</button>
                            </form>
                        @else
                            {{ $item->reviewed_at?->format('d/m/Y H:i') }} UTC
                            @if ($item->rejection_reason)<br>{{ $item->rejection_reason }}@endif
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Aucune demande.</td></tr>
            @endforelse
        </x-data-table>

        @if ($requests->previousPageUrl())<a class="btn btn--outline btn--sm" href="{{ $requests->previousPageUrl() }}">Précédent</a>@endif
        @if ($requests->hasMorePages())<a class="btn btn--outline btn--sm" href="{{ $requests->nextPageUrl() }}">Suivant</a>@endif
    </section>
@endsection
