@extends('admin.app')

@section('admin_content')
<div class="container mt-4">
    <h1 class="mb-4">Edit User</h1>

    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" value="{{ $user->name }}" required class="form-control">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" value="{{ $user->email }}" required class="form-control">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">New Password <span class="text-muted small">(leave blank to keep current)</span></label>
            <input type="password" name="password" id="password" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-check-label">
                <input type="checkbox" name="is_admin" class="form-check-input" {{ $user->is_admin ? 'checked' : '' }}> Is Admin
            </label>
        </div>

        <div class="mb-3">
            <label for="referral_code" class="form-label">Referral Code</label>
            <div class="input-group">
                <input type="text" id="referral_code" name="referral_code" class="form-control" value="{{ $user->referral_code ?? Str::random(8) }}" readonly>
                @if (empty($user->referral_code))
                    <button class="btn btn-outline-secondary" type="button" onclick="generateReferralCode()">Generate</button>
                @endif
            </div>
        </div>

        <div class="mb-3">
            <label for="referral_url" class="form-label">Referral URL</label>
            <input type="text" id="referral_url" class="form-control" value="{{ url('/register?ref=' . ($user->referral_code ?? '')) }}" readonly>
        </div>

        <button type="submit" class="btn btn-primary">Update User</button>
    </form>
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
