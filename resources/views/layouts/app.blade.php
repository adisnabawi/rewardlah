<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.head')
    @stack('head')
</head>
<body>
    <div class="page-container">
        @include('layouts.header')
        @include('layouts.sidebar')
        <div class="page-content">
            <main class="main-wrapper">
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
