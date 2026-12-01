@props(['user' => null, 'name' => null, 'size' => null])
@php
    $displayName = $user?->name ?? $name ?? '?';
    $initial = mb_strtoupper(mb_substr($displayName, 0, 1));
    $avatarUrl = $user?->avatar_url;
    $sizeClass = match ($size) {
        'lg' => 'avatar-lg',
        'xl' => 'avatar-xl',
        default => '',
    };
@endphp
<span {{ $attributes->class(['avatar', $sizeClass, 'has-photo' => (bool) $avatarUrl]) }}>
    @if ($avatarUrl)
        <img src="{{ $avatarUrl }}" alt="{{ $displayName }}">
    @else
        {{ $initial }}
    @endif
</span>
