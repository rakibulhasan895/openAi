@php
    // Usage: @section('title', 'Ask Omega Nova')
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Core Omega'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <link href="/css/omega.css" rel="stylesheet">
    @stack('head')
</head>

<body>

    <div class="app-wrap d-flex">
        <!-- Sidebar -->
        <aside class="app-sidebar d-none d-md-flex flex-column" id="sidebar">
            @include('layouts.partials.sidebar')
        </aside>

        <!-- Main -->
        <div class="app-main flex-grow-1 d-flex flex-column">

            <!-- Top dark tabs bar -->
            {{-- <nav class="app-topbar d-flex align-items-center">
                <ul class="nav top-tabs ms-3" id="topTabs" role="tablist">
                    <li class="nav-item"><a class="nav-link" href="#" role="tab">Start</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#" role="tab">Ask Omega Nova</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="#" role="tab">Global Situation</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" role="tab">Simulations</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" role="tab">Maturity Analysis</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" role="tab">My Activities</a></li>
                </ul>
            </nav> --}}

            <!-- White content panel -->
            <div class="content-panel flex-grow-1">
                <div class="container-fluid">

                    @yield('content')

                </div>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
            <script src="/js/omega.js"></script>
            @stack('scripts')
</body>

</html>
