{{--
    Partial commun aux 4 menus.
    Variables : $heading, $items [route, libellé, icône, (compteur), (texte du compteur)],
                $context [label, title, text], $contextPosition ('before' | 'after')
--}}
@php $contextPosition = $contextPosition ?? 'before'; @endphp

@if ($contextPosition === 'before')
    @include('partials.sidebar-context', ['context' => $context])
@endif

<nav class="sidebar-nav" aria-labelledby="sidebar-heading">
    <p class="sidebar-heading" id="sidebar-heading">{{ $heading }}</p>
    <ul>
        @foreach ($items as $item)
            @php
                [$routeName, $label, $icon] = $item;
                $count = $item[3] ?? null;
                $countLabel = $item[4] ?? '';
                $url = Route::has($routeName) ? route($routeName) : '#';
                $current = request()->routeIs($routeName, $routeName.'.*');
            @endphp
            <li>
                <a class="nav-link" href="{{ $url }}" @if ($current) aria-current="page" @endif>
                    <span class="nav-link__icon"><x-icon :name="$icon" /></span>
                    <span class="nav-link__label">{{ $label }}</span>
                    @if ($count)
                        <span class="nav-badge">{{ $count }}<span class="visually-hidden"> {{ $countLabel }}</span></span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
</nav>

@if ($contextPosition === 'after')
    @include('partials.sidebar-context', ['context' => $context])
@endif
