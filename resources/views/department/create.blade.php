@extends('layouts.app')
@section('title', 'New Department')
@section('actions')
    <a href="{{ route('dashboard.department') }}" class="btn btn-light"><i data-feather="arrow-left"></i> Back</a>
@endsection
@section('content')
@include('layouts.page-header', ['title' => 'New department'])
<div class="card">
    <div class="card-body">
        <form action="{{ route('dashboard.department.store') }}" method="POST" class="col-lg-6">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" maxlength="100" required>
            </div>
            <div class="mb-4">
                <label for="color" class="form-label">Colour</label>
                <input type="color" class="form-control form-control-color @error('color') is-invalid @enderror" id="color" name="color" value="{{ old('color', '#7888fc') }}" title="Choose a colour">
            </div>
            <button type="submit" class="btn btn-primary">Create department</button>
        </form>
    </div>
</div>
@endsection
