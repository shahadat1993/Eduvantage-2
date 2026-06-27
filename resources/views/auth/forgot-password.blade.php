<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Forgot Password — Learnify</title>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<style>body{font-family:'Public Sans',sans-serif;background:#f5f5f9;min-height:100vh;display:flex;align-items:center;}.auth-card{background:#fff;border-radius:16px;box-shadow:0 8px 32px rgba(105,108,255,.1);padding:2.5rem;max-width:420px;width:100%;}</style>
</head><body><div class="container"><div class="d-flex justify-content-center"><div class="auth-card">
  <div class="text-center mb-4"><a href="{{ route('home') }}" style="font-size:1.8rem;font-weight:700;color:#696cff;text-decoration:none">🎓 Learnify</a>
  <h4 class="fw-bold mt-2 mb-1">Forgot Password?</h4><p class="text-muted small">Enter your email to receive a reset link</p></div>
  @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
  <form action="{{ route('password.email') }}" method="POST">@csrf
    <div class="mb-3"><label class="form-label fw-medium small">Email Address</label><input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <button type="submit" class="btn btn-primary w-100 py-2" style="background:#696cff;border-color:#696cff">Send Reset Link</button>
  </form>
  <p class="text-center small mt-3 mb-0"><a href="{{ route('login') }}" class="text-primary">← Back to login</a></p>
</div></div></div></body></html>
