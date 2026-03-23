<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{
            min-height:100vh;display:flex;justify-content:center;align-items:center;
            font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
            background:linear-gradient(135deg,#31190f,#573d2b);padding:24px;color:#2b1b12;
        }
        .card{width:min(560px,100%);background:#fff;border-radius:18px;padding:28px;box-shadow:0 18px 50px rgba(0,0,0,.28)}
        h1{font-size:28px;margin-bottom:12px}
        p{line-height:1.6;color:#5b463a;margin-bottom:14px}
        .status{padding:12px 14px;border-radius:12px;margin-bottom:14px;background:#ecfdf5;border:1px solid #10b981;color:#065f46}
        .actions{display:flex;gap:10px;flex-wrap:wrap}
        button,a{border:0;padding:12px 14px;border-radius:12px;font-weight:800;cursor:pointer;text-decoration:none}
        .primary{background:linear-gradient(135deg,#3b2217,#5b3a27);color:#fff}
        .ghost{background:#f5f5f4;color:#2b1b12;border:1px solid #d6d3d1}
    </style>
</head>
<body>
    <div class="card">
        <h1>Verify your email</h1>
        <p>Before you continue, verify your email address so you can access your dashboard, place orders, and write reviews.</p>
        @if (session('status') == 'verification-link-sent')
            <div class="status">A fresh verification link has been sent to your email address.</div>
        @endif
        <div class="actions">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button class="primary" type="submit">Resend verification email</button>
            </form>
            <a class="ghost" href="{{ route('profile.edit') }}">Go to profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="ghost" type="submit">Logout</button>
            </form>
        </div>
    </div>
</body>
</html>
