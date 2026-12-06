@extends('layouts.app')
@section('title', 'Leaderboard')
@section('content')
@include('layouts.page-header', ['title' => 'Leaderboard', 'subtitle' => 'Top performers in your company'])

@if ($climb)
    <div class="climb-banner mb-4">
        <div class="climb-rank">#{{ $climb['rank'] }}</div>
        <div class="flex-grow-1">
            @if ($climb['rank'] === 1)
                <b>You're at the top!</b> Keep recognising others to stay there.
            @else
                <b>You're ranked #{{ $climb['rank'] }}.</b>
                Just {{ number_format($climb['gap']) }} pts to climb to #{{ $climb['rank'] - 1 }}.
            @endif
        </div>
        <a href="{{ route('dashboard.mentor') }}" class="btn btn-sm btn-primary">Learn from the best</a>
    </div>
@endif

@if ($tops->isEmpty())
    <div class="card"><div class="card-body">@include('layouts.empty', ['icon' => 'bar-chart-2', 'message' => 'No employees on the leaderboard yet'])</div></div>
@else
    @php
        // Podium order: 2nd, 1st, 3rd (only the places that exist).
        $medals = [1 => 'silver', 0 => 'gold', 2 => 'bronze'];
    @endphp
    <div class="row g-4 align-items-end mb-4 podium">
        @foreach ($medals as $index => $medal)
            @continue(! isset($tops[$index]))
            @php($top = $tops[$index])
            <div class="{{ $index === 0 ? 'col-md-6 order-first order-md-0' : 'col-md-3' }}">
                <div class="card text-center mb-0 podium-card podium-{{ $medal }} {{ $top->is(auth()->user()) ? 'is-me' : '' }}">
                    <div class="card-body">
                        <img src="{{ asset('img/'.$medal.'.png') }}" alt="{{ ucfirst($medal) }} medal" height="{{ $index === 0 ? 56 : 44 }}">
                        <div class="my-3">
                            <img src="{{ $top->avatarUrl(128) }}" alt="" class="rounded-circle" width="{{ $index === 0 ? 96 : 72 }}" height="{{ $index === 0 ? 96 : 72 }}">
                        </div>
                        <h5 class="mb-1">{{ $top->name }}</h5>
                        <p class="text-muted small mb-2">{{ $top->department?->name ?? 'No department' }}</p>
                        <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap">
                            <x-tier-badge :tier="$tiers[$top->id]" />
                            <span class="badge bg-primary-subtle text-primary fs-6">{{ number_format($top->points) }} pts</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($employees->isNotEmpty())
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Top 10</h5>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Rank</th>
                                <th scope="col">Name</th>
                                <th scope="col">Department</th>
                                <th scope="col">Level</th>
                                <th scope="col" class="text-end">Points</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($employees as $employee)
                                <tr class="{{ $employee->is(auth()->user()) ? 'is-me' : '' }}">
                                    <th scope="row" class="text-muted">#{{ $loop->iteration + 3 }}</th>
                                    <td>
                                        <img src="{{ $employee->avatarUrl(40) }}" alt="" class="rounded-circle me-2" width="32" height="32">
                                        {{ $employee->name }}
                                        @if ($employee->is(auth()->user()))
                                            <span class="badge bg-primary ms-1">You</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($employee->department)
                                            <span class="dept-dot" style="background: {{ $employee->department->color }}"></span>{{ $employee->department->name }}
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td><x-tier-badge :tier="$tiers[$employee->id]" /></td>
                                    <td class="text-end fw-semibold">{{ number_format($employee->points) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endif
@endsection
