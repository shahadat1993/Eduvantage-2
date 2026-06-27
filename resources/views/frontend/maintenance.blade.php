<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ \App\Models\Setting::get('site_name','Learnify') }} — Under Maintenance</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
  <style>
    body { font-family:'Segoe UI',Inter,sans-serif; background:linear-gradient(135deg,#1a1c2e,#2a1f5c); min-height:100vh; display:flex; align-items:center; justify-content:center; margin:0; color:#fff; text-align:center; padding:24px; }
    .icon { font-size:4rem; margin-bottom:16px; }
    h1 { font-size:1.8rem; font-weight:800; margin-bottom:12px; }
    p { color:#b0b3c6; max-width:420px; margin:0 auto; line-height:1.6; }
  </style>
</head>
<body>
  <div>
    <div class="icon">🛠️</div>
    <h1>{{ \App\Models\Setting::get('site_name','Learnify') }} is under maintenance</h1>
    <p>{{ $message }}</p>
  </div>
</body>
</html>
