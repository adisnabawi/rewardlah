@extends('layouts.app')
@section('title', 'New Employee')
@section('actions')
    <a href="{{ route('dashboard.employee') }}" class="btn btn-light"><i data-feather="arrow-left"></i> Back</a>
@endsection
@section('content')
@include('layouts.page-header', ['title' => 'New employee'])
<div class="card">
    <div class="card-body">
        @if ($departments->isEmpty())
            <div class="alert alert-warning mb-0">
                Create a <a href="{{ route('dashboard.department.create') }}">department</a> before adding employees.
            </div>
        @else
            <form action="{{ route('dashboard.employee.store') }}" method="POST" class="col-lg-6">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Temporary password</label>
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" minlength="8" required>
                </div>
                <div class="mb-4">
                    <label for="department_id" class="form-label">Department</label>
                    <select name="department_id" id="department_id" class="form-select @error('department_id') is-invalid @enderror" required>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Create employee</button>
            </form>
        @endif
    </div>
</div>
@endsection
