@extends('layouts.app')
@section('title', 'My Points')
@section('actions')
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#sendPointModal" @disabled(auth()->user()->wallet_points < 1)>
        <i data-feather="send"></i> Send points
    </button>
@endsection
@section('content')
@include('layouts.page-header', ['title' => 'My Points', 'subtitle' => 'Recognise your colleagues and track your points'])

@php $user = auth()->user(); @endphp
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card level-card mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="{{ $user->avatarUrl(96) }}" alt="" class="rounded-circle" width="64" height="64">
                    <div>
                        <div class="fs-2 fw-bold lh-sm">
                            {{ number_format($user->points) }}
                            @if ($percentage > 0)
                                <small class="fs-6 text-success fw-semibold">+{{ $percentage }}% today</small>
                            @endif
                        </div>
                        <div class="text-muted small">Points accumulated</div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <x-tier-badge :tier="$tier" />
                    <span class="streak-chip {{ $streak > 0 ? 'is-active' : '' }}" title="Consecutive days you recognised someone">
                        <i data-feather="zap"></i>{{ $streak }} day streak
                    </span>
                </div>
                <x-xp-bar :tier="$tier" class="xp-light" />
            </div>
        </div>
        <div class="card stat-card mb-0">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon text-success bg-success-subtle"><i data-feather="repeat"></i></div>
                <div class="flex-grow-1">
                    <div class="fs-2 fw-semibold lh-sm">{{ number_format($user->wallet_points) }}</div>
                    <div class="text-muted small">Points you can send</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-0">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h5 class="card-title mb-0">Latest transactions</h5>
                    <form method="GET" action="{{ route('dashboard.mypoints') }}">
                        <label for="send" class="visually-hidden">Transaction type</label>
                        <select name="send" id="send" class="form-select form-select-sm" data-autosubmit>
                            <option value="">Received</option>
                            <option value="1" @selected($sent)>Sent</option>
                        </select>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th class="text-center">Points</th>
                                <th>{{ $sent ? 'Sent to' : 'Given by' }}</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transactions as $transaction)
                                @php($other = $sent ? $transaction->receiver : $transaction->sender)
                                <tr>
                                    <td class="text-nowrap">{{ $transaction->created_at->format('d M Y') }}</td>
                                    <td class="text-center"><span class="badge bg-primary-subtle text-primary">{{ $sent ? '-' : '+' }}{{ number_format($transaction->points) }}</span></td>
                                    <td>{{ $other?->name ?? 'Deleted user' }}</td>
                                    <td class="text-muted">{{ $transaction->remarks ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4">@include('layouts.empty', ['icon' => 'inbox', 'message' => 'No transactions yet'])</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $transactions->links() }}</div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="sendPointModal" tabindex="-1" aria-labelledby="sendPointLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('dashboard.points.send') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="sendPointLabel">Reward a buddy</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="employee_id" class="form-label">Colleague</label>
                        <select name="employee_id" id="employee_id" class="form-select" required>
                            <option value="" disabled @selected(! old('employee_id'))>Select a colleague…</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>{{ $employee->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="points" class="form-label">Points</label>
                        <input type="number" name="points" id="points" class="form-control" min="1" max="{{ (int) $user->wallet_points }}" step="1" value="{{ old('points') }}" placeholder="Enter points" required>
                        <div class="form-text">You have {{ number_format($user->wallet_points) }} points in your wallet.</div>
                    </div>
                    <div class="mb-0">
                        <label for="remarks" class="form-label">Remarks <span class="text-muted">(optional)</span></label>
                        <input type="text" name="remarks" id="remarks" class="form-control" maxlength="150" value="{{ old('remarks') }}" placeholder="Thanks for…">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Send points</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
