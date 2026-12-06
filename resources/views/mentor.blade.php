@extends('layouts.app')
@section('title', 'Mentoring')
@section('actions')
    <a href="{{ route('dashboard.mentor.book.list') }}" class="btn btn-outline-primary"><i data-feather="calendar"></i> My bookings</a>
@endsection
@section('content')
@include('layouts.page-header', ['title' => 'Mentoring', 'subtitle' => 'Book a session with your company\'s top performers'])

<div class="row g-4">
    @forelse ($mentors as $mentor)
        <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="card text-center h-100 mb-0">
                <div class="card-body d-flex flex-column">
                    <img src="{{ $mentor->avatarUrl(128) }}" alt="" class="rounded-circle mx-auto mb-3" width="80" height="80">
                    <h5 class="mb-1">{{ $mentor->name }}</h5>
                    <p class="text-muted small mb-1">{{ $mentor->department?->name ?? 'No department' }}</p>
                    <div class="d-flex justify-content-center align-items-center gap-2 mb-3">
                        <x-tier-badge :tier="$tiers[$mentor->id]" />
                        <span class="small text-muted">{{ number_format($mentor->points) }} pts</span>
                    </div>
                    {{-- Values are passed through data attributes (HTML-escaped) instead of inline JS to avoid XSS. --}}
                    <button type="button" class="btn btn-primary mt-auto"
                        data-bs-toggle="modal" data-bs-target="#bookModal"
                        data-mentor-id="{{ $mentor->id }}" data-mentor-name="{{ $mentor->name }}">
                        Book a session
                    </button>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card"><div class="card-body">@include('layouts.empty', ['icon' => 'user-check', 'message' => 'No mentors available yet'])</div></div></div>
    @endforelse
</div>

<div class="modal fade" id="bookModal" tabindex="-1" aria-labelledby="bookModalLabel" aria-hidden="true" data-reopen="{{ $errors->any() ? 'true' : 'false' }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('dashboard.mentor.book') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="bookModalLabel">Book a session</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="mentor_id" id="mentor_id" value="{{ old('mentor_id') }}">
                    <div class="mb-3">
                        <label for="mentor_name" class="form-label">Mentor</label>
                        <input type="text" id="mentor_name" class="form-control" value="{{ $mentors->firstWhere('id', (int) old('mentor_id'))?->name }}" disabled>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="start_date" class="form-label">Start</label>
                            <input type="datetime-local" name="start_date" id="start_date" class="form-control" value="{{ old('start_date') }}" min="{{ now()->format('Y-m-d\TH:i') }}" required>
                        </div>
                        <div class="col-sm-6">
                            <label for="end_date" class="form-label">End</label>
                            <input type="datetime-local" name="end_date" id="end_date" class="form-control" value="{{ old('end_date') }}" min="{{ now()->format('Y-m-d\TH:i') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="book_points" class="form-label">Points</label>
                        <input type="number" name="points" id="book_points" class="form-control" min="1" step="1" value="{{ old('points', 10) }}" required>
                        <div class="form-text">Points are deducted once the session is accepted and completed.</div>
                    </div>
                    <div class="mb-0">
                        <label for="book_remarks" class="form-label">Remarks <span class="text-muted">(optional)</span></label>
                        <textarea name="remarks" id="book_remarks" class="form-control" maxlength="255" rows="2" placeholder="What would you like to learn?">{{ old('remarks') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Book</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
