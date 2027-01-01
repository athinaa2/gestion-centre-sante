{{--
    Pastilles de filtre.
    mode="link"   : liens GET (?statut=confirme), la page se recharge (aucune modification de données).
    mode="button" : boutons aria-pressed filtrant en JS les éléments [data-status] du conteneur $target (ex. "#rdv-list").
    $items : [['label' => 'Tous', 'value' => 'all', 'count' => 5], ...]  (le premier est la valeur par défaut)
--}}
@props(['items', 'param' => 'statut', 'active' => null, 'label' => 'Filtres', 'mode' => 'link', 'target' => null])
@php
    $active = (string) ($active ?? request($param, $items[0]['value'] ?? ''));
    $buttons = $mode === 'button';
@endphp
<div class="chips-wrap" @if ($buttons) data-chip-filter="{{ $target }}" @endif>
    <div {{ $attributes->class(['chips']) }} role="group" aria-label="{{ $label }}">
        @foreach ($items as $item)
            @php $isActive = (string) $item['value'] === $active; @endphp
            @if ($buttons)
                <button class="pill pill--button" type="button" data-filter-value="{{ $item['value'] }}" aria-pressed="{{ $isActive ? 'true' : 'false' }}">
                    {{ $item['label'] }}@isset($item['count']) ({{ $item['count'] }})@endisset
                </button>
            @else
                <a class="pill pill--link" href="{{ request()->fullUrlWithQuery([$param => $item['value']]) }}" @if ($isActive) aria-current="true" @endif>
                    {{ $item['label'] }}@isset($item['count']) ({{ $item['count'] }})@endisset
                </a>
            @endif
        @endforeach
    </div>
    @if ($buttons)
        <p class="visually-hidden" role="status" data-chip-status></p>
    @endif
</div>
