@extends('admin.app')

@section('admin_content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Investment</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Investment</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
		
		<div class="text-center mb-5">
		  <h2 class="fw-bold">Our Investment Plans</h2>
		  <p class="text-muted">Flexible options tailored to your financial needs.</p>
		</div>

		<div class="row g-4">
		  <!-- Plan 1 -->
		  <div class="col-md-4">
			<div class="card plan-card h-100 text-center border-0 shadow-sm">
			  <div class="card-body">
				<h5 class="card-title">Starter Plan</h5>
				<h2 class="fw-bold text-primary">$500</h2>
				<p class="text-muted">Minimum Investment</p>
				<ul class="list-unstyled my-3">
				  <li>5% Monthly Return</li>
				  <li>Low Risk</li>
				  <li>Flexible Withdrawal</li>
				</ul>
				<a href="#" class="btn btn-primary">Invest Now</a>
			  </div>
			</div>
		  </div>
		  <!-- Plan 2 -->
		  <div class="col-md-4">
			<div class="card plan-card h-100 text-center border-primary border-2 shadow-lg">
			  <div class="card-body">
				<h5 class="card-title">Growth Plan</h5>
				<h2 class="fw-bold text-primary">$2,000</h2>
				<p class="text-muted">Minimum Investment</p>
				<ul class="list-unstyled my-3">
				  <li>8% Monthly Return</li>
				  <li>Medium Risk</li>
				  <li>Quarterly Payouts</li>
				</ul>
				<a href="#" class="btn btn-primary">Invest Now</a>
			  </div>
			</div>
		  </div>
		  <!-- Plan 3 -->
		  <div class="col-md-4">
			<div class="card plan-card h-100 text-center border-0 shadow-sm">
			  <div class="card-body">
				<h5 class="card-title">Premium Plan</h5>
				<h2 class="fw-bold text-primary">$5,000</h2>
				<p class="text-muted">Minimum Investment</p>
				<ul class="list-unstyled my-3">
				  <li>12% Monthly Return</li>
				  <li>Higher Risk</li>
				  <li>Annual Bonus</li>
				</ul>
				<a href="#" class="btn btn-primary">Invest Now</a>
			  </div>
			</div>
		  </div>
		</div>

        </div>
    </div>

    @push('scripts')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
        <script>
            $(document).ready(function () {
                $('#usersTable').DataTable();
            });
        </script>
    @endpush
@endsection
