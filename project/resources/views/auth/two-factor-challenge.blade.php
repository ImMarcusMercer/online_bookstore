<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{
            min-height:100vh;display:flex;justify-content:center;align-items:center;
            font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
            background:linear-gradient(135deg,#31190f,#573d2b);padding:24px;color:#2b1b12;
        }
        .card{
            width:min(520px,100%);background:#fff;border-radius:18px;padding:28px;
            box-shadow:0 18px 50px rgba(0,0,0,.28)
        }
        h1{font-size:28px;margin-bottom:10px}
        p{line-height:1.55;color:#5b463a;margin-bottom:14px}
        .alert{padding:12px 14px;border-radius:12px;margin-bottom:14px;font-size:14px}
        .alert.success{background:#ecfdf5;border:1px solid #10b981;color:#065f46}
        .alert.error{background:#fef2f2;border:1px solid #ef4444;color:#991b1b}
        .field{margin-bottom:14px}
        label{display:block;font-weight:800;margin-bottom:8px}
        input{
            width:100%;padding:14px;border-radius:12px;border:1px solid #d6d3d1;font-size:16px;
        }
        .actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px}
        button,.link{
            border:0;padding:12px 14px;border-radius:12px;font-weight:800;cursor:pointer;
            text-decoration:none;display:inline-flex;align-items:center;justify-content:center
        }
        .primary{background:linear-gradient(135deg,#3b2217,#5b3a27);color:#fff}
        .ghost{background:#f5f5f4;color:#2b1b12;border:1px solid #d6d3d1}
        .codes{margin-top:18px;padding:14px;border-radius:14px;background:#fafaf9;border:1px dashed #d6d3d1}
        .codes ul{margin:10px 0 0 18px}
    </style>
</head>
<body>
    <div class="card">
        <h1>Two-Factor Authentication</h1>
        <p>Enter the 6-digit code sent to <strong>{{ $user->email }}</strong>. You can also use one of your backup recovery codes.</p>
        @if(session('status'))
            <div class="alert success">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="alert error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        <form method="POST" action="{{ route('two-factor.verify') }}">
            @csrf
            <div class="field">
                <label for="code">Authentication code</label>
                <input id="code" type="text" name="code" value="{{ old('code') }}" placeholder="Enter code" required autofocus>
            </div>
            <div class="actions">
                <button class="primary" type="submit">Verify</button>
            </div>
        </form>

        <div class="actions" style="margin-top:10px;">
            <form method="POST" action="{{ route('two-factor.resend') }}">
                @csrf
                <button class="ghost" type="submit">Resend code</button>
            </form>
            <a class="link ghost" href="{{ route('profile.edit') }}">Back to profile</a>
        </div>

        <div class="codes">
            <strong>Code expires at:</strong> {{ optional($expiresAt)->format('M d, Y h:i A') ?? 'Shortly' }}
            <ul>
                <li>Use your recovery codes only if you cannot access your email code.</li>
                <li>Recovery codes are shown in your profile when 2FA is enabled.</li>
            </ul>
        </div>
    </div>
</body>
</html>
