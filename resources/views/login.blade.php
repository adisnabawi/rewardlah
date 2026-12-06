@extends('layouts.external')
@section('title', 'Sign in')
@section('content')
<div class="col-md-8 col-lg-5 col-xl-4">
    <div class="card login-box-container">
        <div class="card-body">
            <div class="authent-logo">
                <img src="{{ asset('img/logo.png') }}" alt="{{ config('app.name') }}" height="50">
            </div>
            <div class="authent-text">
                <p>Welcome to RewardLah</p>
                <p>Please sign in to your account.</p>
            </div>
            @include('layouts.message')
            <form method="POST" action="{{ route('login.verify') }}">
                @csrf
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" placeholder="name@example.com" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    <label for="email">Email address</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="password" placeholder="Password" name="password" autocomplete="current-password" required>
                    <label for="password">Password</label>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1" @checked(old('remember'))>
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Sign In</button>
                </div>
            </form>
            <div class="authent-reg">
                <p>Not registered? <a href="{{ route('register') }}">Create your company account</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
