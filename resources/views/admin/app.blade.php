<html lang="en" data-app="CoreOmegaPhoenix" data-theme="dark">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Core Omega Phoenix')</title>
    <meta name="color-scheme" content="dark light">
    <meta name="theme-color" content="#0b0f19">

    {{-- Bootstrap 5.3.3 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css" rel="stylesheet">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app-custom.css') }}?v={{ file_exists(public_path('css/app-custom.css')) ? filemtime(public_path('css/app-custom.css')) : time() }}">
    @stack('styles')
  </head>
  <body class="bg-app text-app">

    <div id="app" class="d-flex">
      {{-- Sidebar --}}
      <aside class="app-sidebar d-none d-md-flex flex-column align-items-center py-3 border-end">
        <a href="#" class="mb-3 text-decoration-none text-reset">
          <div class="brand-logo d-flex align-items-center gap-2 px-2">
            <img src="{{ asset('images/logo-core-omega.png') }}" alt="Logo" class="logo-img">
          </div>
        </a>
        <nav class="nav flex-column gap-2 app-nav">
          <a class="nav-link active" aria-current="page" href="#" data-bs-toggle="tooltip" data-bs-title="Dashboard"><i class="fa-solid fa-grid-2"></i></a>
          <a class="nav-link" href="#" data-bs-toggle="tooltip" data-bs-title="Signals"><i class="fa-solid fa-satellite-dish"></i></a>
          <a class="nav-link" href="#" data-bs-toggle="tooltip" data-bs-title="Simulations"><i class="fa-solid fa-atom"></i></a>
          <a class="nav-link" href="#" data-bs-toggle="tooltip" data-bs-title="Analytics"><i class="fa-solid fa-chart-line"></i></a>
          <a class="nav-link" href="#" data-bs-toggle="tooltip" data-bs-title="Settings"><i class="fa-solid fa-gear"></i></a>
        </nav>
        <div class="mt-auto d-flex flex-column gap-2">
          <button class="btn btn-icon" id="btnTheme" data-bs-toggle="tooltip" data-bs-title="Toggle theme"><i class="fa-solid fa-circle-half-stroke"></i></button>
          <a class="btn btn-icon" href="#" data-bs-toggle="tooltip" data-bs-title="Help"><i class="fa-regular fa-circle-question"></i></a>
        </div>
      </aside>

      <main class="flex-grow-1 min-vh-100 d-flex flex-column">
        {{-- Topbar / Hero --}}
        <header class="app-hero border-bottom">
          <div class="container-fluid py-3 position-relative">
            <div class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-3">
                <div class="d-md-none">
                  <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNav"><i class="fa-solid fa-bars"></i></button>
                </div>
                <div>
                  <h1 class="h5 mb-0 fw-semibold">Core Omega Phoenix</h1>
                  <small class="text-secondary">Verified Intelligence. Legally Defensible. Beyond Human Reach.</small>
                </div>
              </div>
              <div class="d-flex align-items-center gap-3">
                <div class="badge bg-success-subtle text-success border"><i class="fa-solid fa-shield-check me-1"></i> Level 1</div>
                <div class="badge bg-warning-subtle text-warning border"><i class="fa-solid fa-lock-keyhole me-1"></i> RESTRICTED</div>
                <div class="dropdown">
                  <button class="btn btn-outline-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fa-regular fa-user"></i> admin
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><a class="dropdown-item" href="#">Profile</a></li>
                    <li><a class="dropdown-item" href="#">Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#">Logout</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

          {{-- subtle planet/space gradient --}}
          <div class="app-hero-bg"></div>
        </header>

        {{-- Page content --}}
        <div class="app-content flex-grow-1 py-3">
          <div class="container-fluid">
            @yield('content')
          </div>
        </div>

        {{-- Footer --}}
        <footer class="app-footer border-top small text-secondary py-2">
          <div class="container-fluid d-flex justify-content-between">
            <span>© {{ date('Y') }} Core Omega Phoenix</span>
            <span>v0.1 — Bootstrap + Laravel Blade</span>
          </div>
        </footer>
      </main>
    </div>

    {{-- Offcanvas (mobile sidebar) --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNav">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title">Navigation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <nav class="nav flex-column gap-2">
          <a class="nav-link active" href="#">Dashboard</a>
          <a class="nav-link" href="#">Signals</a>
          <a class="nav-link" href="#">Simulations</a>
          <a class="nav-link" href="#">Analytics</a>
          <a class="nav-link" href="#">Settings</a>
        </nav>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}?v={{ file_exists(public_path('js/app.js')) ? filemtime(public_path('js/app.js')) : time() }}"></script>
    @stack('scripts')
  </body>
</html>