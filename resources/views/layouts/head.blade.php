<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="RewardLah - employee recognition and rewards">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ trim($__env->yieldContent('title')) ? trim($__env->yieldContent('title')).' · ' : '' }}{{ config('app.name') }}</title>

<link rel="icon" href="{{ asset('favicon.ico') }}">
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet">

@vite('resources/css/vendor.css')
<link href="{{ asset('assets/css/main.min.css') }}" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
