@php
    $user = auth()->user();
    $menu = [
        'Main' => [
            ['route' => 'dashboard.index', 'icon' => 'home', 'label' => 'Dashboard'],
            ['route' => 'dashboard.mypoints', 'icon' => 'award', 'label' => 'My Points'],
            ['route' => 'dashboard.leaderboard', 'icon' => 'bar-chart-2', 'label' => 'Leaderboard'],
        ],
        'Rewards' => [
            ['route' => 'dashboard.redeem', 'icon' => 'gift', 'label' => 'Reward & Redeem', 'badge' => 'Ready'],
            ['route' => 'dashboard.mentor', 'icon' => 'user-check', 'label' => 'Mentoring', 'badge' => 'Upcoming'],
        ],
        'Administration' => $user->isAdmin() ? [
            ['route' => 'dashboard.department', 'icon' => 'layers', 'label' => 'Departments'],
            ['route' => 'dashboard.employee', 'icon' => 'users', 'label' => 'Employees'],
            ['route' => 'dashboard.product', 'icon' => 'shopping-cart', 'label' => 'Reward Store'],
        ] : [],
    ];
@endphp
<nav class="page-sidebar" id="app-sidebar" aria-label="Main navigation">
    <div class="sidebar-inner">
        <a href="{{ route('profile.edit') }}" class="sidebar-profile {{ request()->routeIs('profile.*') ? 'is-active' : '' }}" title="Edit profile">
            <img src="{{ $user->avatarUrl(80) }}" alt="" width="44" height="44">
            <div class="min-w-0 flex-grow-1">
                <div class="sidebar-profile-name text-truncate">{{ $user->name }}</div>
                @if ($user->isAdmin())
                    <span class="tier-badge" style="--tier: #6366f1"><i data-feather="briefcase"></i>Admin</span>
                @else
                    <div class="d-flex align-items-center gap-2">
                        <x-tier-badge :tier="$sidebarTier" />
                        <span class="small text-muted">Lv {{ $sidebarTier['level'] }}</span>
                    </div>
                    <div class="xp-track xp-track-sm mt-2" title="{{ $sidebarTier['progress'] }}% to next level">
                        <div class="xp-fill" style="width: {{ $sidebarTier['progress'] }}%"></div>
                    </div>
                @endif
            </div>
        </a>

        <ul class="list-unstyled accordion-menu">
            @foreach ($menu as $section => $items)
                @continue(empty($items))
                <li class="sidebar-title">{{ $section }}</li>
                @foreach ($items as $item)
                    @php
                        $active = request()->routeIs($item['route'], $item['route'].'.*');
                        $count = $sidebarBadges[$item['route']] ?? 0;
                    @endphp
                    <li class="{{ $active ? 'active-page' : '' }}">
                        <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif>
                            <i data-feather="{{ $item['icon'] }}"></i>
                            <span class="menu-label">{{ $item['label'] }}</span>
                            @if ($count > 0)
                                <span class="menu-badge" title="{{ $count }} {{ strtolower($item['badge']) }}">{{ $count }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            @endforeach
        </ul>

        <div class="sidebar-cta">
            <div class="sidebar-cta-title"><i data-feather="send"></i> {{ number_format($user->wallet_points) }} pts to give</div>
            <p class="small mb-2">Make someone's day. Recognise a colleague.</p>
            <a href="{{ route('dashboard.mypoints') }}" class="btn btn-light btn-sm w-100 fw-semibold">Send points</a>
        </div>
    </div>
</nav>
<div class="sidebar-backdrop" data-sidebar-close></div>
