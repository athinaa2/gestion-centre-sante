{{--
    Interrupteur.
    mode="checkbox" : case cochable dans un formulaire plus grand (ex. horaires du planning). Le texte suit l'état via JS.
    mode="submit"   : bouton role="switch" qui ENVOIE le formulaire parent en POST (ex. Actif/Désactivé d'un compte).
                      Il envoie name=<nouvel état 0|1> ; le serveur devra de toute façon revérifier les droits.
    $label : contexte lu par les lecteurs d'écran (ex. "Compte de [Nom Prénom]").
--}}
@props(['name', 'label', 'checked' => false, 'onLabel' => 'Actif', 'offLabel' => 'Désactivé', 'mode' => 'checkbox', 'value' => '1'])
@php $checked = (bool) $checked; @endphp
@if ($mode === 'submit')
    <button {{ $attributes->class(['toggle']) }} type="submit" role="switch" name="{{ $name }}" value="{{ $checked ? '0' : '1' }}"
            aria-checked="{{ $checked ? 'true' : 'false' }}" aria-label="{{ $label }}">
        <span class="toggle__track" aria-hidden="true"></span>
        <span class="toggle__text">{{ $checked ? $onLabel : $offLabel }}</span>
    </button>
@else
    <label {{ $attributes->class(['toggle']) }}>
        <input type="checkbox" role="switch" name="{{ $name }}" value="{{ $value }}" @checked($checked) data-toggle>
        <span class="toggle__track" aria-hidden="true"></span>
        <span class="visually-hidden">{{ $label }} : </span>
        <span class="toggle__text" data-toggle-text data-on="{{ $onLabel }}" data-off="{{ $offLabel }}">{{ $checked ? $onLabel : $offLabel }}</span>
    </label>
@endif
