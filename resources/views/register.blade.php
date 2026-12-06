@extends('layouts.external')
@section('title', 'Register')
@section('content')
<div class="col-md-10 col-lg-7 col-xl-6">
    <div class="card login-box-container">
        <div class="card-body">
            <div class="authent-logo">
                <a href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }}" alt="{{ config('app.name') }}" height="50"></a>
            </div>
            <div class="authent-text">
                <p>Welcome to RewardLah</p>
                <p>Enter your company details to create your company account</p>
            </div>
            @include('layouts.message')
            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <h6 class="text-muted text-uppercase small mb-3">Company</h6>
                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <div class="form-floating">
                            <input type="text" name="company_name" class="form-control" id="company_name" placeholder="Company Name" value="{{ old('company_name') }}" maxlength="255" required>
                            <label for="company_name">Company name</label>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-floating">
                            <input type="text" name="company_ssm" class="form-control" id="company_ssm" placeholder="SSM No." value="{{ old('company_ssm') }}" maxlength="50" required>
                            <label for="company_ssm">SSM no.</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <input type="text" name="company_address" class="form-control" id="company_address" placeholder="Address" value="{{ old('company_address') }}" maxlength="255" required>
                            <label for="company_address">Address</label>
                        </div>
                    </div>
                </div>
                <h6 class="text-muted text-uppercase small mb-3 mt-4">Administrator</h6>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" value="{{ old('name') }}" autocomplete="name" required>
                            <label for="name">Your name</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="email" name="email" class="form-control" id="email" placeholder="name@example.com" value="{{ old('email') }}" autocomplete="email" required>
                            <label for="email">Email address</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="password" name="password" class="form-control" id="password" placeholder="Password" autocomplete="new-password" minlength="8" required>
                            <label for="password">Password</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" placeholder="Confirm Password" autocomplete="new-password" minlength="8" required>
                            <label for="password_confirmation">Confirm password</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="terms" required>
                    <label class="form-check-label" for="terms">I agree to the Terms and Conditions</label>
                </div>
                <x-turnstile />
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Register</button>
                </div>
            </form>
            <div class="authent-login">
                <p>Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
