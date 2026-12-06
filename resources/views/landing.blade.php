@php
    $features = [
        ['icon' => 'heart', 'title' => 'Peer recognition', 'text' => 'Everyone gets a wallet of points to give. Thank a colleague in seconds and say why it mattered.'],
        ['icon' => 'zap', 'title' => 'Levels & streaks', 'text' => 'Earn XP to climb from Rookie to Legend, and keep your giving streak alive every day.'],
        ['icon' => 'award', 'title' => 'Achievements', 'text' => 'Unlock badges like First Thanks, Appreciated and On the Podium as you take part.'],
        ['icon' => 'bar-chart-2', 'title' => 'Live leaderboard', 'text' => 'A friendly podium for top performers, with a nudge showing how close you are to the next spot.'],
        ['icon' => 'gift', 'title' => 'Real rewards', 'text' => 'Turn points into gadgets, gift cards and more, with a progress bar towards every reward.'],
        ['icon' => 'user-check', 'title' => 'Mentoring', 'text' => 'Book sessions with top performers, and clashing bookings are blocked automatically.'],
    ];

    $faqs = [
        ['What is RewardLah?', 'RewardLah is an employee recognition platform. Colleagues send each other points for great work, climb levels, unlock achievements, and redeem points for rewards your company stocks.'],
        ['How do points work?', 'Everyone has two balances. Your <b>wallet</b> holds points you can <em>give</em> to colleagues. Your <b>points</b> are what you have <em>received</em>, and you spend them on rewards.'],
        ['How do levels and XP work?', 'XP is the total number of points you have ever earned. Levels go Rookie → Bronze (250) → Silver (750) → Gold (1,500) → Platinum (3,000) → Legend (6,000). Redeeming a reward never lowers your level.'],
        ['What is a giving streak?', 'Your streak counts the consecutive days on which you recognised at least one colleague. Recognise someone today to keep it going.'],
        ['What can employees redeem?', 'Anything your company admin adds to the reward store, such as gadgets, gift cards and vouchers. Each reward shows how many points you still need.'],
        ['Who manages employees and rewards?', 'The person who registers the company becomes its admin. Admins create departments, add employees and stock rewards. Employees recognise, redeem and book mentoring.'],
        ['Is our company data kept separate?', 'Yes. Every company is fully isolated. You can only see, recognise, or book colleagues from your own company.'],
        ['Does it work on mobile?', 'Yes. RewardLah is fully responsive and works in any modern mobile browser.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.head')
    <meta property="og:title" content="RewardLah - recognition your team will actually use">
    <meta property="og:description" content="Peer recognition, levels, streaks, achievements and real rewards for your team.">
</head>
<body class="landing">
    <header class="landing-nav">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }}" alt="{{ config('app.name') }}" height="32"></a>
            <nav class="d-none d-md-flex gap-4" aria-label="Sections">
                <a href="#features">Features</a>
                <a href="#how">How it works</a>
                <a href="#faq">FAQ</a>
            </nav>
            <div class="d-flex gap-2">
                @auth
                    <a href="{{ route('dashboard.index') }}" class="btn btn-primary">Go to dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light">Sign in</a>
                    <a href="{{ route('register') }}" class="btn btn-primary d-none d-sm-inline-block">Get started</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <section class="landing-hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <span class="eyebrow"><i data-feather="star"></i> Recognition, gamified</span>
                        <h1 class="display-title">Make appreciation a <span class="gradient-text">daily habit</span>.</h1>
                        <p class="lead text-muted">RewardLah turns “thanks!” into points, levels and real rewards, so great work gets noticed and your team keeps coming back.</p>
                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <a href="{{ auth()->check() ? route('dashboard.index') : route('register') }}" class="btn btn-primary btn-lg">
                                {{ auth()->check() ? 'Open dashboard' : 'Create your company' }} <i data-feather="arrow-right"></i>
                            </a>
                            <a href="#features" class="btn btn-light btn-lg">See features</a>
                        </div>
                        <ul class="hero-checks list-unstyled mt-4 mb-0">
                            <li><i data-feather="check-circle"></i> Set up in minutes</li>
                            <li><i data-feather="check-circle"></i> Works on any device</li>
                            <li><i data-feather="check-circle"></i> Company data isolated</li>
                        </ul>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-preview">
                            <img src="{{ asset('img/landing/app-preview.png') }}" alt="RewardLah dashboard showing level progress, streak and achievements" class="img-fluid" loading="eager">
                            <div class="floating-chip chip-top"><i data-feather="zap"></i> 7-day streak!</div>
                            <div class="floating-chip chip-bottom"><i data-feather="award"></i> Unlocked: Appreciated</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="landing-section">
            <div class="container">
                <div class="section-head">
                    <span class="eyebrow">Features</span>
                    <h2>Everything you need to celebrate your people</h2>
                    <p class="text-muted">Simple for employees, effortless for admins.</p>
                </div>
                <div class="row g-4">
                    @foreach ($features as $feature)
                        <div class="col-md-6 col-lg-4">
                            <div class="feature-card h-100">
                                <div class="feature-icon"><i data-feather="{{ $feature['icon'] }}"></i></div>
                                <h3 class="h5 mt-3">{{ $feature['title'] }}</h3>
                                <p class="text-muted mb-0">{{ $feature['text'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="landing-section landing-levels">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <span class="eyebrow">Gamification</span>
                        <h2>Six levels. One goal: Legend.</h2>
                        <p class="text-muted">Every point you earn is XP. Level up, show off your badge on the leaderboard, and never lose progress when you redeem a reward.</p>
                    </div>
                    <div class="col-lg-7">
                        <div class="level-ladder">
                            @foreach (\App\Support\Gamification::TIERS as $i => $t)
                                <div class="level-step" style="--tier: {{ $t['color'] }}">
                                    <div class="level-icon"><i data-feather="{{ $t['icon'] }}"></i></div>
                                    <div class="fw-semibold">{{ $t['name'] }}</div>
                                    <small class="text-muted">{{ number_format($t['min']) }} XP</small>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="how" class="landing-section">
            <div class="container">
                <div class="section-head">
                    <span class="eyebrow">How it works</span>
                    <h2>Up and running in three steps</h2>
                </div>
                <div class="row g-4">
                    @foreach ([
                        ['1', 'Register your company', 'Create a company account. You become its admin.'],
                        ['2', 'Add your team', 'Create departments and invite employees, and stock a few rewards.'],
                        ['3', 'Start recognising', 'Everyone gets points to give. Recognise, level up and redeem.'],
                    ] as [$n, $title, $text])
                        <div class="col-md-4">
                            <div class="step-card h-100">
                                <div class="step-number">{{ $n }}</div>
                                <h3 class="h5">{{ $title }}</h3>
                                <p class="text-muted mb-0">{{ $text }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="faq" class="landing-section">
            <div class="container" style="max-width: 820px">
                <div class="section-head">
                    <span class="eyebrow">FAQ</span>
                    <h2>Frequently asked questions</h2>
                </div>
                <div class="accordion faq" id="faqAccordion">
                    @foreach ($faqs as $i => [$q, $a])
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}" aria-expanded="{{ $i ? 'false' : 'true' }}" aria-controls="faq{{ $i }}">{{ $q }}</button>
                            </h3>
                            <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">{!! $a !!}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="landing-section pt-0">
            <div class="container">
                <div class="cta-band">
                    <div>
                        <h2 class="text-white mb-1">Ready to make someone's day?</h2>
                        <p class="mb-0">Create your company account and send your first recognition today.</p>
                    </div>
                    <a href="{{ auth()->check() ? route('dashboard.index') : route('register') }}" class="btn btn-light btn-lg fw-semibold">
                        {{ auth()->check() ? 'Open dashboard' : 'Get started' }}
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="landing-footer">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>© {{ date('Y') }} {{ config('app.name') }}</span>
            <nav class="d-flex gap-3" aria-label="Footer">
                <a href="#features">Features</a>
                <a href="#faq">FAQ</a>
                <a href="{{ route('login') }}">Sign in</a>
            </nav>
        </div>
    </footer>
</body>
</html>
