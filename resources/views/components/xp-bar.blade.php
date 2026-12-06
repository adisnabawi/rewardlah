@props(['tier'])
<div {{ $attributes->class('xp') }}>
    <div class="d-flex justify-content-between small mb-1">
        <span>Level {{ $tier['level'] }} · {{ $tier['name'] }}</span>
        <span>
            @if ($tier['next'])
                {{ number_format($tier['to_next']) }} XP to {{ $tier['next']['name'] }}
            @else
                Max level reached
            @endif
        </span>
    </div>
    <div class="xp-track" role="progressbar" aria-valuenow="{{ $tier['progress'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progress to next level">
        <div class="xp-fill" style="width: {{ $tier['progress'] }}%"></div>
    </div>
</div>
