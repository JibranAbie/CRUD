<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Laundry Management System</title>
    @vite(['resources/css/laundry.css', 'resources/js/laundry.js'])
</head>
<body>
<div class="shell" id="shell">
    @include('partials.sidebar')
    <div class="backdrop" data-sidebar-close></div>

    <div class="main">
        @include('partials.header')
        <main class="content">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</div>
@include('partials.confirm-dialog')
</body>
</html>
