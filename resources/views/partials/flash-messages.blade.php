@php
    $flashes = [
        'success' => session('success') ?? session('status'),
        'error' => session('error'),
    ];
@endphp
@if ($flashes['success'] || $flashes['error'])
    <div class="container flash-zone">
        @foreach ($flashes as $type => $message)
            @if ($message)
                <div class="flash flash--{{ $type }}" role="{{ $type === 'error' ? 'alert' : 'status' }}">{{ $message }}</div>
            @endif
        @endforeach
    </div>
@endif
