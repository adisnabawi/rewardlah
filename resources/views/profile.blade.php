@extends('layouts.app')
@section('title', 'Profile')
@section('content')
@include('layouts.page-header', ['title' => 'Your profile', 'subtitle' => 'Update your details, picture and password'])

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card profile-card mb-4">
            <div class="rl-profile-cover"></div>
            <div class="card-body text-center pt-0">
                <img src="{{ $user->avatarUrl(256) }}" alt="Profile picture of {{ $user->name }}" class="profile-avatar" id="avatar-preview" width="112" height="112">
                <h4 class="mt-3 mb-1">{{ $user->name }}</h4>
                <p class="text-muted small mb-2">
                    {{ $user->isAdmin() ? 'Company admin' : ($user->department?->name ?? 'No department') }}
                    · {{ $user->company?->name }}
                </p>
                @unless ($user->isAdmin())
                    <x-tier-badge :tier="$tier" />
                    <x-xp-bar :tier="$tier" class="xp-light text-start mt-3" />
                @endunless
                <div class="row g-2 mt-3">
                    <div class="col-6"><div class="mini-stat"><b>{{ number_format($user->points) }}</b><small>points</small></div></div>
                    <div class="col-6"><div class="mini-stat"><b>{{ number_format($user->wallet_points) }}</b><small>to give</small></div></div>
                </div>
            </div>
        </div>

        @if ($achievements->isNotEmpty())
            <div class="card mb-0">
                <div class="card-body">
                    <h5 class="card-title">Achievements</h5>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($achievements as $a)
                            <span class="achievement-pill {{ $a['unlocked'] ? 'is-unlocked' : '' }}" title="{{ $a['description'] }}" data-bs-toggle="tooltip">
                                <i data-feather="{{ $a['unlocked'] ? $a['icon'] : 'lock' }}"></i>{{ $a['name'] }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Profile details</h5>
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="avatar-upload mb-4">
                        <img src="{{ $user->avatarUrl(128) }}" alt="" class="rounded-circle object-fit-cover" width="72" height="72" data-avatar-preview>
                        <div class="flex-grow-1">
                            <label for="avatar" class="form-label mb-1">Profile picture</label>
                            <input type="file" name="avatar" id="avatar" class="form-control @error('avatar') is-invalid @enderror" accept="image/png,image/jpeg,image/webp" data-avatar-input>
                            <div class="form-text">JPG, PNG or WebP, up to 2 MB.</div>
                            @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" autocomplete="name" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" autocomplete="email" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
                @if ($user->getAttributes()['avatar_path'] ?? null)
                    <form method="POST" action="{{ route('profile.avatar.destroy') }}" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-link text-danger p-0 small" data-confirm="Remove your profile picture?">Remove profile picture</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="card mb-0">
            <div class="card-body">
                <h5 class="card-title mb-3">Change password</h5>
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="current_password" class="form-label">Current password</label>
                            <input type="password" name="current_password" id="current_password" class="form-control @error('current_password', 'password') is-invalid @enderror" autocomplete="current-password" required>
                            @error('current_password', 'password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="new_password" class="form-label">New password</label>
                            <input type="password" name="password" id="new_password" class="form-control @error('password', 'password') is-invalid @enderror" autocomplete="new-password" minlength="8" required>
                            @error('password', 'password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="password_confirmation" class="form-label">Confirm new password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" autocomplete="new-password" minlength="8" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-outline-primary mt-4">Update password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
