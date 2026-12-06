@extends('layouts.app')
@section('title', 'My Bookings')
@section('actions')
    <a href="{{ route('dashboard.mentor') }}" class="btn btn-light"><i data-feather="arrow-left"></i> Mentors</a>
@endsection
@section('content')
@include('layouts.page-header', ['title' => 'My bookings'])

@php($statusTone = ['pending' => 'warning', 'accepted' => 'info', 'completed' => 'success', 'cancelled' => 'secondary'])
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Mentor</th>
                        <th>Schedule</th>
                        <th>Status</th>
                        <th class="text-end">Points</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>
                                <img src="{{ $booking->mentor?->avatarUrl(40) }}" alt="" class="rounded-circle me-2" width="32" height="32">
                                {{ $booking->mentor?->name ?? 'Deleted user' }}
                            </td>
                            <td class="text-nowrap">
                                {{ $booking->start_date->format('d M Y, h:i A') }}
                                <span class="text-muted">→ {{ $booking->end_date->isSameDay($booking->start_date) ? $booking->end_date->format('h:i A') : $booking->end_date->format('d M Y, h:i A') }}</span>
                            </td>
                            <td><span class="badge bg-{{ $statusTone[$booking->status] ?? 'secondary' }}-subtle text-{{ $statusTone[$booking->status] ?? 'secondary' }}-emphasis">{{ Str::title($booking->status) }}</span></td>
                            <td class="text-end">{{ number_format($booking->points) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4">@include('layouts.empty', ['icon' => 'calendar', 'message' => 'You have no bookings yet'])</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $bookings->links() }}</div>
    </div>
</div>
@endsection
