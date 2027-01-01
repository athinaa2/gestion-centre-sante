@props(['icon' => 'bars', 'value', 'label', 'tone' => 'default'])
@php $tone = in_array($tone, ['default', 'danger'], true) ? $tone : 'default'; @endphp
<div {{ $attributes->class(['stat-card', "stat-card--$tone"]) }}>
    <span class="stat-card__icon"><x-icon :name="$icon" /></span>
    <div>
        <p class="stat-card__value">{{ $value }}</p>
        <p class="stat-card__label">{{ $label }}</p>
    </div>
</div>
