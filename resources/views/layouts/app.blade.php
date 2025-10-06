@php
    // Usage: @section('title','Ask Omega Nova')
@endphp
<!doctype html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', config('app.name','Core Omega'))</title>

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
      <nav class="app-topbar d-flex align-items-center">
        <ul class="nav top-tabs ms-3" id="topTabs" role="tablist">
          <li class="nav-item"><a class="nav-link" href="#" role="tab">Start</a></li>
          <li class="nav-item"><a class="nav-link active" href="#" role="tab">Ask Omega Nova</a></li>
          <li class="nav-item"><a class="nav-link" href="#" role="tab">Global Situation</a></li>
          <li class="nav-item"><a class="nav-link" href="#" role="tab">Simulations</a></li>
          <li class="nav-item"><a class="nav-link" href="#" role="tab">Maturity Analysis</a></li>
          <li class="nav-item"><a class="nav-link" href="#" role="tab">My Activities</a></li>
        </ul>
      </nav>

      <!-- White content panel -->
      <div class="content-panel flex-grow-1">
        <div class="container-fluid">

          <!-- Small page heading + help icon line -->
          <div class="d-flex align-items-center justify-content-between pt-3 pb-3 border-bottom content-heading">
            <h2 class="h5 fw-600 mb-0">Ask Omega Nova</h2>
            <button class="btn btn-help" type="button" title="Help"><i class="fa-regular fa-circle-question"></i></button>
          </div>

          <!-- Hero -->
          <div class="hero text-center py-5">
            <div class="hero-icon mx-auto mb-3"><i class="fa-solid fa-star-of-life"></i></div>
            <h1 class="hero-title">Ask Omega Nova</h1>
            <p class="hero-sub mx-auto">Predictive intelligence for global foresight, corporate security, and strategic resilience.</p>
          </div>

          <!-- Features (2x2) -->
          <div class="row g-3 justify-content-center pb-5">
            <div class="col-md-6 col-xl-5">
              <a href="#" class="feature-card card">
                <div class="card-body d-flex align-items-start gap-3">
                  <div class="fc-icon"><i class="fa-solid fa-bolt"></i></div>
                  <div>
                    <div class="fc-title">Run a Simulation</div>
                    <div class="fc-sub">3 scenarios with probabilities &amp; early warnings</div>
                  </div>
                </div>
              </a>
            </div>
            <div class="col-md-6 col-xl-5">
              <a href="#" class="feature-card card">
                <div class="card-body d-flex align-items-start gap-3">
                  <div class="fc-icon success"><i class="fa-solid fa-globe"></i></div>
                  <div>
                    <div class="fc-title">Global Well-being Index</div>
                    <div class="fc-sub">View OGWI global or regional trends</div>
                  </div>
                </div>
              </a>
            </div>
            <div class="col-md-6 col-xl-5">
              <a href="#" class="feature-card card">
                <div class="card-body d-flex align-items-start gap-3">
                  <div class="fc-icon warning"><i class="fa-solid fa-building-shield"></i></div>
                  <div>
                    <div class="fc-title">Corporate Security Risks</div>
                    <div class="fc-sub">Assess risks to sites, clients, or supply chains</div>
                  </div>
                </div>
              </a>
            </div>
            <div class="col-md-6 col-xl-5">
              <a href="#" class="feature-card card">
                <div class="card-body d-flex align-items-start gap-3">
                  <div class="fc-icon info"><i class="fa-solid fa-chart-bar"></i></div>
                  <div>
                    <div class="fc-title">Advanced Analysis</div>
                    <div class="fc-sub">Ask detailed questions with timeframe &amp; actors</div>
                  </div>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom input bar (outside panel, full width) -->
      <div class="bottom-input-bar">
        <div class="container-fluid">
          <div class="row g-3 align-items-center">
            <div class="col-auto">
              <button class="btn btn-settings" id="btnSettings"><i class="fa-solid fa-gear"></i></button>
            </div>
            <div class="col">
              <input id="chatInput" class="form-control input-chat" placeholder="Ask Omega Nova anything about risks, strategy, foresight, or security..." />
            </div>
            <div class="col-auto">
              <button class="btn btn-send" id="btnSend" disabled><i class="fa-regular fa-paper-plane me-2"></i> Send</button>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/js/omega.js"></script>
  @stack('scripts')
</body>
</html>
