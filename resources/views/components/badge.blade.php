{{--
    Pastille de statut. Le texte est TOUJOURS affiché : la couleur n'est jamais le seul indicateur.
    Usage : <x-badge status="Confirmé" />   ou   <x-badge tone="danger">Pacemaker</x-badge>
--}}
@props(['status' => null, 'tone' => null])
@php
    $tones = [
        'Confirmé' => 'success', 'Prêt' => 'success', 'Actif' => 'success', 'Résolu' => 'success',
        'Succès' => 'success', 'Validé' => 'success', 'Validée' => 'success',
        'En attente' => 'warning', 'À préparer' => 'warning', 'En cours' => 'warning',
        'Reporté' => 'warning', 'Reportée' => 'warning', 'Maintenance' => 'warning', 'Brouillon' => 'warning',
        'Annulé' => 'danger', 'Échec' => 'danger', 'Refusé' => 'danger', 'Refusée' => 'danger',
        'Terminé' => 'neutral', 'Désactivé' => 'neutral',
        'À venir' => 'info',
    ];
    $tone = $tone ?? ($tones[$status] ?? 'neutral');
    $tone = in_array($tone, ['success', 'warning', 'danger', 'neutral', 'info'], true) ? $tone : 'neutral';
    $text = trim((string) $slot) !== '' ? $slot : $status;
@endphp
<span {{ $attributes->class(['badge', "badge--$tone"]) }}>{{ $text }}</span>
