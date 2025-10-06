<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Core Omega Phoenix — Sign in</title>

  {{-- Bootstrap --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  {{-- Load the target app’s CSS bundles to match spacing/typography --}}

  {{-- Minimal, safe overrides on top (namespaced) --}}
  <style>
    :root{ --card-w:520px; --radius:18px; }
    body{
      min-height:100vh;
      background:
        radial-gradient(1200px 600px at 15% 10%, #f7f9fc 30%, transparent 40%),
        radial-gradient(1200px 600px at 85% 90%, #f4f7fb 30%, transparent 40%),
        linear-gradient(#f3f6fb,#eef2f7);
    }
    .auth-wrap{ max-width:var(--card-w); width:100%; }
    .auth-card{ border:0; border-radius:var(--radius);
      box-shadow:0 10px 25px rgba(16,24,40,.06), 0 4px 8px rgba(16,24,40,.04);
    }
    .brand-bubble{ width:84px; height:84px; border-radius:50%; display:grid; place-items:center;
      background:#fff; box-shadow:0 10px 24px rgba(16,24,40,.12); margin:-56px auto 8px;
    }
    .divider{ display:grid; grid-template-columns:1fr auto 1fr; gap:.75rem; color:#98a2b3; font-size:.9rem; }
    .divider::before,.divider::after{ content:""; height:1px; background:#e4e7ec; }
    .google-btn{ border:1px solid #e4e7ec; background:#fff; }
    .google-btn:hover{ background:#f8fafc; }
    .btn-dark-primary{ background:#0b1220; border-color:#0b1220; }
    .btn-dark-primary:hover{ background:#0e1526; border-color:#0e1526; }
    .muted-links a{ color:#667085; text-decoration:none; }
    .muted-links a:hover{ text-decoration:underline; }
    .input-group-text{ background:#fff; border-right:0; }
    .form-control{ border-left:0; }
    .form-control:focus{ box-shadow:none; border-color:#ced4da; }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="d-flex justify-content-center align-items-center min-vh-100 py-4">
      <div class="auth-wrap">
        <div class="card auth-card">
          <div class="card-body p-4 p-md-5 text-center">
            <div class="brand-bubble">
              {{-- replace with the round logo used in the live app --}}
              <img src="{{ asset('images/omega_logo.png') }}" alt="Core Omega" style="width: 100%;">
            </div>

            <h2 class="fw-bold mb-1">Welcome to Core Omega</h2>
            <h4 class="fw-bold mb-3">Phoenix</h4>
            <p class="text-muted mb-4">Sign in to continue</p>

            {{-- Google --}}
            <a href="{{ route('google.redirect') ?? '#' }}"
               class="btn google-btn w-100 d-flex align-items-center justify-content-center gap-2 py-2 mb-4">
              <img src="https://www.gstatic.com/images/branding/product/1x/gsa_64dp.png" alt="" width="18" height="18">
              <span>Continue with Google</span>
            </a>

            <div class="divider mb-4">OR</div>

            <form method="POST" action="{{ route('login') }}">
                @if ($errors->any())
  <div class="alert alert-danger small mb-3">
    {{ $errors->first() }}
  </div>
@endif
@if (session('status'))
  <div class="alert alert-info small mb-3">{{ session('status') }}</div>
@endif
              @csrf
              <div class="mb-3 text-start">
                <label class="form-label">Email</label>
                <div class="input-group">
                  <span class="input-group-text">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M4 6h16v12H4z" stroke="#98a2b3"/><path d="m4 7 8 6 8-6" stroke="#98a2b3"/></svg>
                  </span>
                  <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="you@example.com" required autofocus>
                </div>
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
              </div>

              <div class="mb-3 text-start">
                <label class="form-label">Password</label>
                <div class="input-group">
                  <span class="input-group-text">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="6" y="10" width="12" height="10" rx="2" stroke="#98a2b3"/><path d="M9 10V8a3 3 0 1 1 6 0v2" stroke="#98a2b3"/></svg>
                  </span>
                  <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
              </div>

              <button type="submit" class="btn btn-dark-primary w-100 py-2">Sign in</button>
            </form>

            <div class="d-flex justify-content-between mt-3 muted-links">
              <a href="{{ route('password.request') }}">Forgot password?</a>
              <span>Need an account? <a href="{{ route('register') }}">Sign up</a></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Vendor JS from target app (optional) --}}

  {{-- Bootstrap Bundle --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
