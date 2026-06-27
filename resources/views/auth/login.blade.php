<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login — Learnify</title>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
  <style>
    :root{--primary:#696cff}
    body{font-family:'Public Sans',sans-serif;background:#f5f5f9;min-height:100vh;display:flex;align-items:center;}
    .auth-card{background:#fff;border-radius:16px;box-shadow:0 8px 32px rgba(105,108,255,.1);padding:2.5rem;max-width:440px;width:100%;animation:fadeUp .4s ease;}
    @keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
    .auth-logo{font-size:1.8rem;font-weight:700;color:var(--primary);text-decoration:none;}
    .btn-primary{background:var(--primary);border-color:var(--primary);}
    .btn-primary:hover{background:#5558e3;border-color:#5558e3;}
    .social-btn{border:1.5px solid #e0e0e0;border-radius:8px;padding:10px 20px;font-weight:500;transition:all .2s;text-decoration:none;color:#444;display:flex;align-items:center;justify-content:center;gap:8px;}
    .social-btn:hover{border-color:var(--primary);color:var(--primary);background:#f5f5ff;}
    .form-control:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(105,108,255,.15);}
    .divider{display:flex;align-items:center;gap:12px;color:#aaa;font-size:13px;margin:20px 0;}
    .divider::before,.divider::after{content:'';flex:1;height:1px;background:#e0e0e0;}
  </style>
</head>
<body>
<div class="container py-5">
  <div class="d-flex justify-content-center">
    <div class="auth-card">
      <div class="text-center mb-4">
        <a href="{{ route('home') }}" class="auth-logo d-block mb-2">🎓 Learnify</a>
        <h4 class="fw-bold mb-1">Welcome back!</h4>
        <p class="text-muted small">Sign in to continue learning</p>
      </div>

      @if(session('status'))<div class="alert alert-success py-2 small">{{ session('status') }}</div>@endif
      @if(session('error'))<div class="alert alert-danger py-2 small">{{ session('error') }}</div>@endif

      <!-- Social Login -->
      <div class="row g-2 mb-3">
        <div class="col-6">
          <a href="{{ route('social.login','google') }}" class="social-btn w-100">
            <svg width="18" height="18" viewBox="0 0 18 18"><path fill="#4285F4" d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844a4.14 4.14 0 01-1.796 2.716v2.259h2.908c1.702-1.567 2.684-3.875 2.684-6.615z"/><path fill="#34A853" d="M9 18c2.43 0 4.467-.806 5.956-2.18l-2.908-2.259c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 009 18z"/><path fill="#FBBC05" d="M3.964 10.71A5.41 5.41 0 013.682 9c0-.593.102-1.17.282-1.71V4.958H.957A8.996 8.996 0 000 9c0 1.452.348 2.827.957 4.042l3.007-2.332z"/><path fill="#EA4335" d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0A8.997 8.997 0 00.957 4.958L3.964 7.29C4.672 5.163 6.656 3.58 9 3.58z"/></svg>
            Google
          </a>
        </div>
        <div class="col-6">
          <a href="{{ route('social.login','github') }}" class="social-btn w-100">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
            GitHub
          </a>
        </div>
      </div>

      <div class="divider">or continue with email</div>

      <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <div class="mb-3">
          <label class="form-label fw-medium small">Email</label>
          <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="you@example.com" required>
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label fw-medium small mb-0">Password</label>
            <a href="{{ route('password.request') }}" class="text-primary small">Forgot?</a>
          </div>
          <div class="input-group">
            <input type="password" name="password" id="passwordInput" class="form-control" placeholder="••••••••" required>
            <button type="button" class="btn btn-outline-secondary" onclick="togglePw()"><i class="bx bx-hide" id="pwIcon"></i></button>
          </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div class="form-check"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label small" for="remember">Remember me</label></div>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Sign In</button>
      </form>
      <p class="text-center text-muted small mt-3 mb-0">Don't have an account? <a href="{{ route('register') }}" class="text-primary fw-medium">Sign up</a></p>
    </div>
  </div>
</div>
<script>
function togglePw(){ const i=document.getElementById('passwordInput'); const ic=document.getElementById('pwIcon'); if(i.type==='password'){i.type='text';ic.className='bx bx-show';}else{i.type='password';ic.className='bx bx-hide';} }
</script>
</body>
</html>
