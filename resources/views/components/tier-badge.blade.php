@props(['tier', 'size' => 'sm'])
<span {{ $attributes->class(['tier-badge', 'tier-badge-lg' => $size === 'lg']) }} style="--tier: {{ $tier['color'] }}" title="Level {{ $tier['level'] }} · {{ $tier['name'] }}">
    <i data-feather="{{ $tier['icon'] }}"></i>{{ $tier['name'] }}
</span>
