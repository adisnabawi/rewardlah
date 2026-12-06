@extends('layouts.external')
@section('title', 'Reset password')
@section('content')
<div class="col-md-8 col-lg-5 col-xl-4">
    <div class="card login-box-container">
        <div class="card-body">
            <div class="authent-logo">
                <a href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }}" alt="{{ config('app.name') }}" height="50"></a>
            </div>
            <div class="authent-text">
                <p>Choose a new password</p>
            </div>
            @include('layouts.message')
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" value="{{ old('email', $email) }}" autocomplete="username" required>
                    <label for="email">Email address</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="password" name="password" placeholder="New password" autocomplete="new-password" minlength="8" required autofocus>
                    <label for="password">New password</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password" autocomplete="new-password" minlength="8" required>
                    <label for="password_confirmation">Confirm new password</label>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Reset password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
