<p>
    <a href="{{ route('admin.specialties.index') }}">Spécialités</a> ·
    <a href="{{ route('admin.services.index') }}">Services</a> ·
    <a href="{{ route('admin.rooms.index') }}">Salles</a> ·
    <a href="{{ route('admin.exam-types.index') }}">Examens</a> ·
    <a href="{{ route('admin.doctors.index') }}">Médecins</a> ·
    <a href="{{ route('admin.nurses.index') }}">Infirmiers</a>
</p>

<h1>{{ $title }}</h1>

@if (session('success'))
    <p class="success">{{ session('success') }}</p>
@endif
@error('name')
    <p class="error">{{ $message }}</p>
@enderror

<p><a href="{{ route("admin.$resource.create") }}">Ajouter</a></p>

<ul>
    @forelse ($items as $item)
        <li>
            <p>{{ $item->name }} · <a href="{{ route("admin.$resource.edit", $item) }}">Modifier</a></p>
            <form method="POST" action="{{ route("admin.$resource.destroy", $item) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer {{ $item->name }}</button>
            </form>
        </li>
    @empty
        <li>Aucun élément.</li>
    @endforelse
</ul>

@if ($items->previousPageUrl())
    <a href="{{ $items->previousPageUrl() }}">Précédent</a>
@endif
@if ($items->nextPageUrl())
    <a href="{{ $items->nextPageUrl() }}">Suivant</a>
@endif
