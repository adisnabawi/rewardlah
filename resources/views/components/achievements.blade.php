@props(['achievements'])
<div class="row g-3">
    @foreach ($achievements as $a)
        <div class="col-sm-6">
            <div class="achievement {{ $a['unlocked'] ? 'is-unlocked' : 'is-locked' }}" title="{{ $a['description'] }}">
                <div class="achievement-icon"><i data-feather="{{ $a['unlocked'] ? $a['icon'] : 'lock' }}"></i></div>
                <div class="min-w-0">
                    <div class="fw-semibold text-truncate">{{ $a['name'] }}</div>
                    <div class="small text-muted text-truncate">
                        {{ $a['unlocked'] ? 'Unlocked' : $a['description'].' · '.$a['progress'].'/'.$a['goal'] }}
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
