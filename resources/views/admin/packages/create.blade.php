@extends('admin.app')

@section('admin_content')
    <div class="container mt-4">
        <h1 class="mb-4">Add New Package</h1>
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('packages.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" id="name" required class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Description</label>
                        <textarea  name="description" required class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Price</label>
                        <input type="number" name="price" id="email" required class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Duration</label>
                        <select name="duration" id="duration" required class="form-control">
                            <option value="monthly">Monthly</option>
                            <option value="yearly">Yearly</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Create Package</button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function generateReferralCode() {
                const code = Math.random().toString(36).substr(2, 8).toUpperCase();
                document.getElementById('referral_code').value = code;
                document.getElementById('referral_url').value = '{{ url('/register?ref=') }}' + code;
            }
        </script>
    @endpush
@endsection
