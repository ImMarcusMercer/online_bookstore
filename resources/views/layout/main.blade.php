<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PageTurner')</title>
    @stack('styles')
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{
            min-height:100vh;
            display:flex;
            flex-direction:column;
            font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
            background:linear-gradient(135deg, rgba(49,25,15,.82), rgba(87,61,43,.82)), url("{{ asset('images/background.jpeg') }}");
            background-size:cover;
            background-position:center;
            background-attachment:fixed;
            color:#2b1b12;
        }
        a{text-decoration:none}
        .navbar{
            width:100%;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:16px;
            padding:16px 22px;
            background:rgba(20,15,12,.76);
            backdrop-filter:blur(10px);
            border-bottom:1px solid rgba(255,255,255,.08);
            position:sticky;
            top:0;
            z-index:50;
        }
        .brand{font-size:22px;font-weight:900;color:#fff;letter-spacing:.03em}
        .nav-left,.nav-right{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
        .nav-link,.nav-button{
            color:#f7f1eb;
            padding:9px 12px;
            border-radius:12px;
            font-weight:800;
            font-size:14px;
            border:1px solid transparent;
            background:transparent;
            cursor:pointer;
        }
        .nav-link:hover,.nav-button:hover{background:rgba(255,255,255,.10);border-color:rgba(255,255,255,.10)}
        .nav-pill{
            display:inline-flex;align-items:center;gap:8px;
            padding:8px 12px;border-radius:999px;
            background:rgba(255,255,255,.10);
            color:#fff;font-weight:800;font-size:13px;
            border:1px solid rgba(255,255,255,.12)
        }
        main{flex:1;padding:24px 16px}
        .footer{
            margin-top:auto;
            width:100%;
            text-align:center;
            padding:14px 16px;
            color:rgba(255,255,255,.75);
            background:rgba(20,15,12,.76);
            border-top:1px solid rgba(255,255,255,.08);
            font-size:14px;
        }
        .toast{
            position:fixed;bottom:26px;right:26px;max-width:340px;
            background:#1f2937;color:white;padding:14px 18px;border-radius:12px;
            box-shadow:0 18px 45px rgba(0,0,0,.32);opacity:0;transform:translateY(18px);
            transition:all .25s ease;z-index:9999;font-weight:700;
        }
        .toast.show{opacity:1;transform:translateY(0)}
        .toast.success{background:#10b981}
        .toast.error{background:#ef4444}
        .toast.info{background:#2563eb}
        @media (max-width: 820px){
            .navbar{padding:14px}
            .brand{font-size:18px}
            .nav-left,.nav-right{gap:8px}
            .nav-link,.nav-button{padding:8px 10px;font-size:13px}
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-left">
            <a href="{{ route('landing') }}" class="brand">PageTurner</a>
            <a class="nav-link" href="{{ route('home') }}">Home</a>
            <a class="nav-link" href="{{ route('books.index') }}">Books</a>
            <a class="nav-link" href="{{ route('categories.index') }}">Categories</a>
            @auth
                @if(auth()->user()->hasVerifiedEmail())
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="nav-link" href="{{ route('cart.index') }}">Book List</a>
                    <a class="nav-link" href="{{ route('orders.index') }}">Orders</a>
                @endif
                <a class="nav-link" href="{{ route('profile.edit') }}">Profile</a>
                @if(auth()->user()->isAdmin() && auth()->user()->hasVerifiedEmail())
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
            @endauth
        </div>

        <div class="nav-right">
            @guest
                <a class="nav-link" href="{{ route('login') }}">Login</a>
                <a class="nav-link" href="{{ route('register') }}">Sign Up</a>
            @else
                @if(!auth()->user()->hasVerifiedEmail())
                    <a class="nav-pill" href="{{ route('verification.notice') }}">Email not verified</a>
                @elseif(auth()->user()->hasTwoFactorEnabled())
                    <span class="nav-pill">2FA enabled</span>
                @endif
                <span class="nav-pill">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="nav-button">Logout</button>
                </form>
            @endguest
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} PageTurner Bookstore. All rights reserved.</p>
    </footer>

    <div id="toast" class="toast"></div>

    <script>
        function showToast(message, type = 'info', duration = 3200) {
            const toast = document.getElementById('toast');
            if (!toast || !message) return;
            toast.textContent = message;
            toast.className = `toast ${type} show`;
            setTimeout(() => toast.classList.remove('show'), duration);
        }

        const successMessage = @json(session('success'));
        const errorMessage = @json(session('error'));
        const statusMessage = @json(session('status'));

        if (successMessage) showToast(successMessage, 'success');
        if (errorMessage) showToast(errorMessage, 'error');
        if (statusMessage) showToast(statusMessage, 'info');
    </script>

    @stack('scripts')
</body>
</html>
