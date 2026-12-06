@extends('layouts.app')
@section('title', 'Employees')
@section('actions')
    <a href="{{ route('dashboard.employee.create') }}" class="btn btn-primary"><i data-feather="user-plus"></i> New employee</a>
@endsection
@section('content')
@include('layouts.page-header', ['title' => 'Employees'])
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Department</th>
                        <th scope="col" class="text-end">Points</th>
                        <th scope="col" class="text-end">Given</th>
                        <th scope="col" class="text-end">Received</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $employee->avatarUrl(40) }}" alt="" class="rounded-circle" width="36" height="36">
                                    <div>
                                        <div class="fw-semibold">{{ $employee->name }}</div>
                                        <small class="text-muted">{{ $employee->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($employee->department)
                                    <span class="dept-dot" style="background: {{ $employee->department->color }}"></span>{{ $employee->department->name }}
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-end fw-semibold">{{ number_format($employee->points) }}</td>
                            <td class="text-end">{{ number_format($employee->sender_sum_points ?? 0) }}</td>
                            <td class="text-end">{{ number_format($employee->receiver_sum_points ?? 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">@include('layouts.empty', ['icon' => 'users', 'message' => 'No employees yet'])</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $employees->links() }}</div>
    </div>
</div>
@endsection
