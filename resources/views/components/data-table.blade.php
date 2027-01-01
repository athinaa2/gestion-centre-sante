{{--
    Tableau accessible : <caption>, en-têtes scope="col", zone défilable au clavier.
    $bodyId : identifiant du <tbody> (utile pour le filtre en JS : <x-filter-chips target="#id">).
    Usage :
    <x-data-table caption="Mes rendez-vous" :columns="['Date et heure','Examen','Statut','Action']">
        <tr><th scope="row">22/12/2026 · 10:30</th><td>IRM</td>…</tr>
    </x-data-table>
--}}
@props(['caption', 'columns' => [], 'hideCaption' => true, 'bodyId' => null])
<div {{ $attributes->class(['table-wrap']) }} role="region" aria-label="{{ $caption }}" tabindex="0">
    <table class="data-table">
        <caption @class(['visually-hidden' => $hideCaption, 'table-caption' => ! $hideCaption])>{{ $caption }}</caption>
        <thead>
            <tr>
                @foreach ($columns as $column)
                    <th scope="col">{{ $column }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody @if ($bodyId) id="{{ $bodyId }}" @endif>
            {{ $slot }}
        </tbody>
    </table>
</div>
