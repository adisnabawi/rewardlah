<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.head')
</head>
<body class="login-page">
    <div class="container">
        <div class="row justify-content-center">
            @yield('content')
        </div>
    </div>
</body>
</html>
