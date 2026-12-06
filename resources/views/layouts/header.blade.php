<div class="page-header">
    <nav class="navbar navbar-expand d-flex justify-content-between">
        <div id="navbarNav">
            <ul class="navbar-nav" id="leftNav">
                <li class="nav-item">
                    <a class="nav-link" id="sidebar-toggle" href="#" aria-label="Toggle sidebar"><i data-feather="arrow-left"></i></a>
                </li>
            </ul>
        </div>
        <div class="logo">
            <a href="{{ route('dashboard.index') }}">
                <img src="{{ asset('img/logo.png') }}" alt="{{ config('app.name') }}" class="logo-img">
            </a>
        </div>
        <div id="headerNav">
        <ul class="navbar-nav align-items-center">
            <li class="nav-item d-none d-sm-block">
                <a class="nav-link points-pill" href="{{ route('dashboard.mypoints') }}" title="Your points">
                    <i data-feather="award"></i>
                    <b>{{ number_format(auth()->user()->points) }}</b> pts
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link profile-dropdown" href="#" id="profileDropDown" role="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
                    <img src="{{ auth()->user()->avatarUrl() }}" alt="" class="avatar-img">
                </a>
                <div class="dropdown-menu dropdown-menu-end profile-drop-menu" aria-labelledby="profileDropDown">
                    <div class="dropdown-header">
                        <div class="fw-semibold text-dark">{{ auth()->user()->name }}</div>
                        <small class="text-muted">{{ auth()->user()->email }}</small>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}"><i data-feather="user"></i>Profile</a>
                    <a class="dropdown-item" href="{{ route('dashboard.mypoints') }}"><i data-feather="award"></i>My points</a>
                    <a class="dropdown-item" href="{{ route('dashboard.mentor.book.list') }}"><i data-feather="calendar"></i>My bookings</a>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item"><i data-feather="log-out"></i>Logout</button>
                    </form>
                </div>
            </li>
        </ul>
        </div>
    </nav>
</div>
