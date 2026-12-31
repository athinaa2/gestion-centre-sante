{{-- Usage : <x-alert type="danger" title="Contre-indication : pacemaker">Texte…</x-alert> --}}
@props(['type' => 'info', 'title' => null])
@php
    $type = in_array($type, ['danger', 'warning', 'info'], true) ? $type : 'info';
@endphp
<div {{ $attributes->class(['alert', "alert--$type"]) }} role="{{ $type === 'danger' ? 'alert' : 'note' }}">
    <x-icon :name="$type === 'info' ? 'info' : 'alert'" class="alert__icon" />
    <div class="alert__body">
        @if ($title)
            <p class="alert__title">{{ $title }}</p>
        @endif
        <div class="alert__text">{{ $slot }}</div>
    </div>
</div>
