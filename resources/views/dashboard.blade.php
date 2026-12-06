@extends('layouts.app')
@section('title', 'Dashboard')
@push('head')
    @vite('resources/js/dashboard.js')
@endpush
@section('content')
@php $user = auth()->user(); @endphp
@include('layouts.message')

<div class="hero-card mb-4">
    <div class="row g-4 align-items-center">
        <div class="col-lg-7">
            <div class="d-flex align-items-center gap-3 mb-3">
                <img src="{{ $user->avatarUrl(128) }}" alt="" class="hero-avatar" width="64" height="64">
                <div>
                    <div class="hero-eyebrow">{{ now()->format('l, j F') }}</div>
                    <h2 class="hero-title mb-1">Hi, {{ $user->name }}!</h2>
                    @if ($user->isAdmin())
                        <span class="tier-badge tier-badge-on-dark"><i data-feather="briefcase"></i>Company admin</span>
                    @else
                        <x-tier-badge :tier="$tier" class="tier-badge-on-dark" />
                    @endif
                </div>
            </div>
            @if ($user->isAdmin())
                <div class="xp">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Recognition coverage this month</span>
                        <span>{{ $participation }}% of employees recognised</span>
                    </div>
                    <div class="xp-track"><div class="xp-fill" style="width: {{ $participation }}%"></div></div>
                </div>
            @else
                <x-xp-bar :tier="$tier" />
            @endif
        </div>
        <div class="col-lg-5">
            <div class="hero-stats">
                @if ($user->isAdmin())
                    <div class="hero-stat"><span>{{ number_format($stats['points_this_month']) }}</span><small>pts this month</small></div>
                    <div class="hero-stat"><span>{{ number_format($stats['employees']) }}</span><small>employees</small></div>
                @else
                    <div class="hero-stat"><span>{{ number_format($user->points) }}</span><small>points</small></div>
                    <div class="hero-stat"><span><i data-feather="zap"></i>{{ $streak }}</span><small>day giving streak</small></div>
                @endif
                <div class="hero-stat"><span>{{ number_format($user->wallet_points) }}</span><small>to give</small></div>
            </div>
            <div class="d-flex gap-2 mt-3 justify-content-lg-end">
                <a href="{{ route('dashboard.mypoints') }}" class="btn btn-light btn-hero"><i data-feather="send"></i> Send points</a>
                @if ($user->isAdmin())
                    <a href="{{ route('dashboard.product') }}" class="btn btn-outline-light btn-hero-ghost"><i data-feather="shopping-cart"></i> Stock rewards</a>
                @else
                    <a href="{{ route('dashboard.redeem') }}" class="btn btn-outline-light btn-hero-ghost"><i data-feather="gift"></i> Rewards</a>
                @endif
            </div>
        </div>
    </div>
</div>

@php
    // Complements (not repeats) the hero card above.
    $cards = $user->isAdmin()
        ? [
            ['label' => 'Recognitions', 'value' => number_format($stats['recognitions_month']), 'hint' => 'Sent this month', 'icon' => 'heart', 'tone' => 'danger'],
            ['label' => 'Departments', 'value' => number_format($stats['departments']), 'hint' => 'Teams in your company', 'icon' => 'layers', 'tone' => 'primary'],
            ['label' => 'Rewards in stock', 'value' => number_format($stats['rewards_in_stock']), 'hint' => 'Ready to redeem', 'icon' => 'gift', 'tone' => 'warning'],
            ['label' => 'Redemptions', 'value' => number_format($stats['redemptions']), 'hint' => 'All time', 'icon' => 'shopping-bag', 'tone' => 'info'],
        ]
        : [
            ['label' => 'Received this month', 'value' => '+'.number_format($stats['my_received_month']), 'hint' => 'From your colleagues', 'icon' => 'heart', 'tone' => 'danger'],
            ['label' => 'Company rank', 'value' => '#'.$stats['my_rank'], 'hint' => 'of '.$stats['employees'].' employees', 'icon' => 'bar-chart-2', 'tone' => 'info'],
            ['label' => 'Recognitions sent', 'value' => number_format($stats['my_sent']), 'hint' => 'All time', 'icon' => 'send', 'tone' => 'success'],
            ['label' => 'Rewards redeemed', 'value' => number_format($stats['my_redeemed']), 'hint' => $stats['rewards_in_stock'].' rewards in stock', 'icon' => 'gift', 'tone' => 'warning'],
        ];
@endphp

<div class="row g-4 mb-4">
    @foreach ($cards as $card)
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100 mb-0">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon text-{{ $card['tone'] }} bg-{{ $card['tone'] }}-subtle">
                        <i data-feather="{{ $card['icon'] }}"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ $card['label'] }}</div>
                        <div class="fs-3 fw-semibold lh-sm">{{ $card['value'] }}</div>
                        <div class="text-muted small">{{ $card['hint'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card h-100 mb-0">
            <div class="card-body">
                <h5 class="card-title">Recognition – last 14 days</h5>
                <div id="points-chart" role="img" aria-label="Points recognised per day over the last 14 days"></div>
                <script type="application/json" id="points-chart-data">@json($chart)</script>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card h-100 mb-0">
            <div class="card-body">
                <h5 class="card-title">Top departments</h5>
                @php($maxDept = max(1, (float) $departments->max('users_sum_points')))
                @forelse ($departments as $department)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span><span class="dept-dot" style="background: {{ $department->color }}"></span>{{ $department->name }}</span>
                            <span class="text-muted">{{ number_format($department->users_sum_points ?? 0) }} pts</span>
                        </div>
                        <div class="progress" style="height: 6px">
                            <div class="progress-bar" role="progressbar" style="width: {{ round(($department->users_sum_points ?? 0) / $maxDept * 100) }}%; background: {{ $department->color }}"></div>
                        </div>
                    </div>
                @empty
                    @include('layouts.empty', ['icon' => 'layers', 'message' => 'No departments yet'])
                @endforelse
            </div>
        </div>
    </div>
    @if ($achievements->isNotEmpty())
        <div class="col-xl-5">
            <div class="card h-100 mb-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Achievements</h5>
                        <span class="badge bg-primary-subtle text-primary">{{ $achievements->where('unlocked', true)->count() }}/{{ $achievements->count() }} unlocked</span>
                    </div>
                    <x-achievements :achievements="$achievements" />
                </div>
            </div>
        </div>
    @endif
    <div class="{{ $achievements->isNotEmpty() ? 'col-xl-7' : 'col-12' }}">
        <div class="card h-100 mb-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Recent recognition</h5>
                    <a href="{{ route('dashboard.mypoints') }}" class="small">View my points</a>
                </div>
                @forelse ($recent as $tx)
                    <div class="d-flex align-items-center gap-3 py-2 {{ $loop->last ? '' : 'border-bottom' }}">
                        <img src="{{ $tx->sender?->avatarUrl(40) }}" alt="" class="rounded-circle" width="36" height="36">
                        <div class="flex-grow-1">
                            <b>{{ $tx->sender?->name ?? 'Deleted user' }}</b>
                            <span class="text-muted">recognised</span>
                            <b>{{ $tx->receiver?->name ?? 'Deleted user' }}</b>
                            @if ($tx->remarks)
                                <div class="small text-muted">“{{ $tx->remarks }}”</div>
                            @endif
                        </div>
                        <span class="badge bg-primary-subtle text-primary">+{{ number_format($tx->points) }}</span>
                        <small class="text-muted d-none d-md-inline">{{ $tx->created_at->diffForHumans() }}</small>
                    </div>
                @empty
                    @include('layouts.empty', ['icon' => 'heart', 'message' => 'No recognition yet. Be the first to send points!'])
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
