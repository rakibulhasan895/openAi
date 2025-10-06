@extends('layouts.app')
@section('title','Ask Omega Nova')

@section('content')
<div class="page-wrap">
  <div class="container-fluid px-4">
    <div class="heading-block text-center py-5">
      <div class="hb-icon mx-auto mb-3"><i class="fa-solid fa-star-of-life"></i></div>
      <div class="hb-title">Ask Omega Nova</div>
      <div class="hb-sub">Predictive intelligence for global foresight, corporate security, and strategic resilience.</div>
    </div>

    <div class="row g-4 justify-content-center pb-5">
      <div class="col-md-6 col-xl-4">
        <a href="#" class="feature-card card card-hover h-100">
          <div class="card-body d-flex align-items-start gap-3">
            <div class="fc-icon"><i class="fa-solid fa-bolt"></i></div>
            <div>
              <div class="fc-title">Run a Simulation</div>
              <div class="fc-sub">3 scenarios with probabilities &amp; early warnings</div>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-6 col-xl-4">
        <a href="#" class="feature-card card card-hover h-100">
          <div class="card-body d-flex align-items-start gap-3">
            <div class="fc-icon success"><i class="fa-solid fa-globe"></i></div>
            <div>
              <div class="fc-title">Global Well-being Index</div>
              <div class="fc-sub">View OGWI global or regional trends</div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-6 col-xl-4">
        <a href="#" class="feature-card card card-hover h-100">
          <div class="card-body d-flex align-items-start gap-3">
            <div class="fc-icon warning"><i class="fa-solid fa-building-shield"></i></div>
            <div>
              <div class="fc-title">Corporate Security Risks</div>
              <div class="fc-sub">Assess risks to sites, clients, or supply chains</div>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-6 col-xl-4">
        <a href="#" class="feature-card card card-hover h-100">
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
@endsection
