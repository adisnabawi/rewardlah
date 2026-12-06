@extends('layouts.app')
@section('title', 'Departments')
@section('actions')
    <a href="{{ route('dashboard.department.create') }}" class="btn btn-primary"><i data-feather="plus"></i> New department</a>
@endsection
@section('content')
@include('layouts.page-header', ['title' => 'Departments'])
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col" class="text-end">Total points</th>
                        <th scope="col" class="text-end">Employees</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($departments as $department)
                        <tr>
                            <td><span class="dept-dot" style="background: {{ $department->color }}"></span>{{ $department->name }}</td>
                            <td class="text-end">{{ number_format($department->users_sum_points ?? 0) }}</td>
                            <td class="text-end">{{ $department->users_count }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">@include('layouts.empty', ['icon' => 'layers', 'message' => 'No departments yet'])</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $departments->links() }}</div>
    </div>
</div>
@endsection
