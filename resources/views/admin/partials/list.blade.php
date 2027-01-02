@include('admin.partials.tabs')

<h1>{{ $title }}</h1>

@error('name')
    <p class="field-error" role="alert">{{ $message }}</p>
@enderror

<p><a class="btn btn--primary" href="{{ route("admin.$resource.create") }}">Ajouter</a></p>

<div class="card">
    <x-data-table :caption="$title" :columns="['Nom', 'Modifier', 'Supprimer']">
        @forelse ($items as $item)
            <tr>
                <th scope="row">{{ $item->name }}</th>
                <td><a class="btn btn--outline btn--sm" href="{{ route("admin.$resource.edit", $item) }}">Modifier<span class="visually-hidden"> {{ $item->name }}</span></a></td>
                <td>
                    <form method="POST" action="{{ route("admin.$resource.destroy", $item) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn--danger-outline btn--sm" type="submit">Supprimer<span class="visually-hidden"> {{ $item->name }}</span></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3">Aucun élément.</td></tr>
        @endforelse
    </x-data-table>
</div>

<div class="btn-row">
    @if ($items->previousPageUrl())
        <a class="btn btn--outline btn--sm" href="{{ $items->previousPageUrl() }}">Précédent</a>
    @endif
    @if ($items->nextPageUrl())
        <a class="btn btn--outline btn--sm" href="{{ $items->nextPageUrl() }}">Suivant</a>
    @endif
</div>
