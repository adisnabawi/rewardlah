@extends('layouts.external')
@section('title', 'Forgot password')
@section('content')
<div class="col-md-8 col-lg-5 col-xl-4">
    <div class="card login-box-container">
        <div class="card-body">
            <div class="authent-logo">
                <a href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }}" alt="{{ config('app.name') }}" height="50"></a>
            </div>
            <div class="authent-text">
                <p>Forgot your password?</p>
                <p class="small text-muted">Enter your email and we'll send you a link to reset it.</p>
            </div>
            @include('layouts.message')
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" value="{{ old('email') }}" autocomplete="email" required autofocus>
                    <label for="email">Email address</label>
                </div>
                <x-turnstile />
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Email reset link</button>
                </div>
            </form>
            <div class="authent-reg">
                <p><a href="{{ route('login') }}"><i data-feather="arrow-left" class="icon-sm"></i> Back to sign in</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
