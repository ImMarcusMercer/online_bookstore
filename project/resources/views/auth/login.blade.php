<!DOCTYPE html> 
<html lang="en">
    <head> 
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <title>Login</title> 
        <style> 
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        } 
        body { 
            min-height: 100vh; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; 
            background: linear-gradient(135deg, #31190f, #573d2b); 
            color: #371f1f;
            /* background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url("{{ asset('images/background.jpeg') }}"); 
            background-size: cover; 
            background-position: center; 
            background-repeat: no-repeat; 
            background-attachment: fixed; */ 
        } 
        .main-wrapper { 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            /* background-image: url("{{ asset('images/background.jpeg') }}"); background-size: cover; */ 
        } 
        .form-container { 
            position: absolute; 
            top: 0; 
            height: 100%; 
            transition: all 0.6s ease-in-out; 
        } .login-side { 
            left: 60%; 
            width: 40%; z-index: 2; padding: 40px; }
            .register-side { left: 0; width: 40%; opacity: 0; z-index: 1; padding: 40px; } 
            .overlay-container { position: absolute; top: 0; left: 0; width: 60%; height: 100%; overflow: hidden; transition: transform 0.6s ease-in-out; z-index: 100; } 
            .overlay { background-image: url("{{ asset('images/side-image.jpeg') }}"); background-size: cover; background-position: center; height: 100%; width: 100%; transition: transform 0.6s ease-in-out; } 
            .login-container.active .overlay-container { transform: translateX(66.7%); } 
            .login-container.active .register-side { transform: translateX(0); opacity: 1; z-index: 5; width: 40%; } 
            .login-container.active .login-side { transform: translateX(100%); opacity: 0; } 
            /* initial */ 
            .login-container { background-color: #fff; border-radius: 15px; box-shadow: 0 14px 28px rgba(0,0,0,0.25); position: relative; overflow: hidden; width: 1000px; max-width: 100%; min-height: 550px; } 
            .image-side { flex: 0 0 60%; background-image: url("{{ asset('images/side-image.jpeg') }}"); background-size: cover; background-position: center; min-height: 500px; } 
            .login-card { flex: 0 0 40%; width: auto; padding: 40px; box-shadow: none; border-radius: 0; } 
            @media (max-width: 768px) { .login-container { flex-direction: column; width: 90%; } 
            .image-side { height: 200px; } } 
            .login-card h1 { text-align: center; margin-bottom: 24px; } 
            .input-box { position: relative; width: 100%; margin-bottom: 20px; } 
            .input-box input { width: 100%; padding: 14px 12px; font-size: 16px; border: 1px solid #868fff; border-radius: 6px; outline: none; } 
            .input-box label { position: absolute; top: 50%; left: 12px; color: #6b7280; font-size: 16px; pointer-events: none; transform: translateY(-50%); transition: 0.25s ease; background-color: #ffffff; padding: 0 6px; } 
            .input-box input:focus + label, .input-box input:valid + label { top: -8px; font-size: 13px; color: #2563eb; } 
            .login-btn { width: 100%; padding: 12px; margin-top: 10px; background-color: #2563eb; color: #ffffff; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; transition: background-color 0.2s ease; } 
            .login-btn:hover { background-color: #1e40af; } 
            .login-footer { margin-top: 16px; text-align: center; font-size: 14px; } 
            .login-footer a { color: #2563eb; text-decoration: none; font-weight: 500; } 
            .login-footer a:hover { text-decoration: underline; } 
            .success-message { background-color: #ecfdf5; color: #065f46; border: 1px solid #10b981; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; text-align: center; } 
            .error-message { background-color: #fef2f2; color: #991b1b; border: 1px solid #ef4444; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; text-align: center; } 
            .toast { position: fixed; bottom: 30px; right: 30px; background-color: #1f2937; color: white; padding: 14px 20px; border-radius: 8px; font-size: 14px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); opacity: 0; transform: translateY(20px); transition: all 0.3s ease; z-index: 9999; } 
            .toast.show { opacity: 1; transform: translateY(0); } 
            .toast.success { background-color: #10b981; } 
            .toast.error { background-color: #ef4444; } 
            .toast.info { background-color: #2563eb; } 
            .hidden { display: none; } 
            </style> 
        </head> 
<body>
    <div class="main-wrapper">
        <div class="login-container {{ session('auth_form') === 'register' ? 'active' : '' }}" id="container">
            <div class="form-container register-side">
                <form action="{{ route('register') }}" method="POST" id="register-form">
                    @if (session('auth_form')==='register')
                        @if(session('success') || session('status'))
                            <div class="success-message">
                                {{ session('success') ?? session('status') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="error-message">{{ session('error') }}</div>
                        @endif

                        @if($errors->any())
                            <div class="error-message">
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif
                    @endif
                    @csrf
                    <h1 style="margin-bottom: 20px;">Create Account</h1>
                    <div class="input-box">
                        <input type="text" name="name" value="{{ old('name') }}" required>
                        <label>Name</label>
                    </div>
                    <div class="input-box">
                        <input type="email" name="email" value="{{ old('email') }}" required>
                        <label>Email</label>
                    </div>
                    <div class="input-box">
                        <input type="password" name="password" required>
                        <label>Password</label>
                    </div>
                    <div class="input-box">
                        <input type="password" name="password_confirmation" required>
                        <label>Confirm Password</label>
                    </div>
                    <button class="login-btn">Register</button>
                    <p class="login-footer">Already have an account? <a href="#" id="toLogin">Login</a></p>
                </form>
            </div>

            <div class="form-container login-side">
                <form action="{{ route('login') }}" method="POST" id="login-form">
                    @csrf
                    <h1 style="margin-bottom: 20px;">Login</h1>

                    @if (session('auth_form')==='login')
                        @if(session('success') || session('status'))
                            <div class="success-message">
                                {{ session('success') ?? session('status') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="error-message">{{ session('error') }}</div>
                        @endif

                        @if($errors->any())
                            <div class="error-message">
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif
                    @endif

                    <div class="input-box">
                        <input type="email" name="email" required>
                        <label>Email</label>
                    </div>
                    <div class="input-box">
                        <input type="password" name="password" required>
                        <label>Password</label>
                    </div>
                    <p class="login-footer" style="margin-top:-8px; text-align:right;">
                        <a href="{{ route('password.request') }}">Forgot password?</a>
                    </p>
                    <button class="login-btn">Login</button>
                    <p class="login-footer">Don't have an account? <a href="#" id="toRegister">Register</a></p>
                </form>
            </div>

            <div class="overlay-container">
                <div class="overlay">
                    <div class="overlay-panel">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="toast" class="toast hidden"></div>

<script>
        const container = document.getElementById('container');
        const toRegister = document.getElementById('toRegister');
        const toLogin = document.getElementById('toLogin');

        window.addEventListener('DOMContentLoaded', () => {
            const authForm = @json(session('auth_form'));
            const hasErrors = @json($errors->any());
            if (authForm === 'register' || (hasErrors && authForm === 'register')) {
                container.classList.add('active');
            }
        });

        toRegister.addEventListener('click', (e) => {
            e.preventDefault();
            container.classList.add("active");
        });

        toLogin.addEventListener('click', (e) => {
            e.preventDefault();
            container.classList.remove("active");
        });

        function showToast(message, type = 'info', duration = 3000) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = `toast ${type} show`;

            setTimeout(() => {
                toast.classList.remove('show');
            }, duration);
        }

        const successMessage = @json(session('success') ?? session('status'));
        const errorMessage = @json(session('error'));

        if (successMessage) {
            showToast(successMessage, 'success');
        }

        if (errorMessage) {
            showToast(errorMessage, 'error');
        }
    </script>
</body>

</html>