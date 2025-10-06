@extends('layouts.app')

@section('title', 'Dashboard')
@section('page', 'Overview')

@section('actions')
  <a href="#" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i>New</a>
@endsection

@section('content')
  <div class="row g-3">
    <div class="col-md-6 col-xl-3">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="text-secondary">Total Users</div>
              <div class="h4 mb-0">1,248</div>
            </div>
            <i class="fa-solid fa-users fa-2xl text-primary"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-xl-3">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="text-secondary">Active Subscriptions</div>
              <div class="h4 mb-0">312</div>
            </div>
            <i class="fa-solid fa-repeat fa-2xl text-primary"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-xl-3">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="text-secondary">Revenue</div>
              <div class="h4 mb-0">$12,430</div>
            </div>
            <i class="fa-solid fa-sack-dollar fa-2xl text-primary"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-xl-3">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="text-secondary">Tickets</div>
              <div class="h4 mb-0">27</div>
            </div>
            <i class="fa-regular fa-life-ring fa-2xl text-primary"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card mt-3">
    <div class="card-header bg-body">
      <div class="d-flex align-items-center justify-content-between">
        <strong>Quick Start</strong>
        <div class="btn-group">
          <button class="btn btn-sm btn-outline-secondary">Today</button>
          <button class="btn btn-sm btn-outline-secondary">This Week</button>
          <button class="btn btn-sm btn-outline-secondary">This Month</button>
        </div>
      </div>
    </div>
    <div class="card-body">
      <p class="mb-2">This is your Bootstrap + Blade starter. Replace this with your real content.</p>
      <ul class="mb-0">
        <li>Left sidebar with Font Awesome bordered icons.</li>
        <li>Mobile off-canvas sidebar + sticky header.</li>
        <li>“Back to top” button with smooth scroll.</li>
      </ul>
    </div>
  </div>
@endsection
