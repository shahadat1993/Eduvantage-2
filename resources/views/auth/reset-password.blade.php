<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Reset Password — Learnify</title>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<style>body{font-family:'Public Sans',sans-serif;background:#f5f5f9;min-height:100vh;display:flex;align-items:center;}.auth-card{background:#fff;border-radius:16px;box-shadow:0 8px 32px rgba(105,108,255,.1);padding:2.5rem;max-width:420px;width:100%;}</style>
</head><body><div class="container"><div class="d-flex justify-content-center"><div class="auth-card">
  <div class="text-center mb-4"><h4 class="fw-bold">Reset Password</h4></div>
  <form action="{{ route('password.update') }}" method="POST">@csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="mb-3"><label class="form-label fw-medium small">Email</label><input type="email" name="email" class="form-control" value="{{ $email ?? old('email') }}" required></div>
    <div class="mb-3"><label class="form-label fw-medium small">New Password</label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="mb-4"><label class="form-label fw-medium small">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
    <button type="submit" class="btn btn-primary w-100 py-2" style="background:#696cff;border-color:#696cff">Reset Password</button>
  </form>
</div></div></div></body></html>
