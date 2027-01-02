@extends('layouts.dashboard', ['role' => 'doctor'])
@section('title', 'Ordonnances')
@section('subtitle', 'Choisissez un patient pour rédiger ou consulter ses ordonnances.')

@section('content')
    <div class="card stack">
        <x-data-table caption="Examens" :columns="['Date', 'Patient', 'Examen', 'État', 'Action']">
            @forelse ($examens as $examen)
                <tr>
                    <th scope="row">{{ \Carbon\Carbon::parse($examen->starts_at)->format('d/m/Y H:i') }}</th>
                    <td>{{ $examen->last_name }} {{ $examen->first_name }}</td>
                    <td>{{ $examen->examen }}</td>
                    <td><x-badge :tone="$examen->nombre ? 'success' : 'warning'">{{ $examen->nombre ? 'Rédigée ('.$examen->nombre.')' : 'À rédiger' }}</x-badge></td>
                    <td><a class="btn btn--sm btn--outline" href="{{ route('ordonnances.create', $examen->id) }}">Ouvrir</a></td>
                </tr>
            @empty
                <tr><td colspan="5">Aucun examen.</td></tr>
            @endforelse
        </x-data-table>

        <div class="btn-row">
            @if ($examens->previousPageUrl()) <a class="btn btn--sm btn--outline" href="{{ $examens->previousPageUrl() }}">← Précédent</a> @endif
            @if ($examens->nextPageUrl()) <a class="btn btn--sm btn--outline" href="{{ $examens->nextPageUrl() }}">Suivant →</a> @endif
        </div>
    </div>
@endsection
