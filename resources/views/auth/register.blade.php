<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | AIBM Jobs</title>
    <link rel="icon" href="{{ asset('storage/aibm logo/Aibmjob.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --clr-brand: #0a1929;
            --clr-brand-hover: #112a45;
            --black: #0f0f0f;
            --gray-dark: #1c1c1c;
            --text-light: #f9f9f9;
            --text-muted: #9ca3af;
            --text-body: #555;
            --input-bg: #f9fafb;
            --input-border: #d1d5db;
            --input-border-focus: #1a3a5c;
            --radius: 8px;
            --error-color: #e3342f;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            display: flex;
            height: 100vh;
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
            background: #fff;
        }

        .left-side {
            flex: 1.1;
            background: var(--clr-brand);
            color: var(--text-light);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            border-top-right-radius: 120px;
            border-bottom-right-radius: 120px;
            box-shadow: 8px 0 40px rgba(0, 0, 0, 0.4);
            padding: 60px 40px;
        }

        .left-side img {
            width: 250px;
            margin-bottom: 5px;
            filter: brightness(0) invert(1);
        }

        .left-side h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .left-side p {
            color: #ccc;
            font-size: 16px;
            max-width: 350px;
            line-height: 1.6;
        }

        .right-side {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 60px;
            overflow-y: auto;
        }

        .right-side h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 8px;
            text-align: center;
            color: var(--clr-brand);
        }

        p.subtitle {
            color: var(--text-body);
            font-size: 14px;
            margin-bottom: 30px;
            text-align: center;
        }

        form {
            width: 100%;
            max-width: 460px;
            display: flex;
            flex-direction: column;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .input-wrapper {
            position: relative;
            width: 100%;
        }

        .input-wrapper .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            width: 18px;
            height: 18px;
        }

        .form-control {
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            padding: 12px 14px 12px 42px;
            border-radius: var(--radius);
            font-size: 14px;
            width: 100%;
            transition: 0.2s;
        }

        .form-control:focus {
            border-color: var(--input-border-focus);
            outline: none;
            box-shadow: 0 0 0 3px rgba(26, 58, 92, 0.1);
        }

        .form-control.error {
            border-color: var(--error-color);
        }

        .input-wrapper .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            cursor: pointer;
            color: var(--text-muted);
            padding: 0;
            display: flex;
        }

        .input-wrapper input[type="password"] {
            padding-right: 42px;
        }

        .error-message {
            color: var(--error-color);
            font-size: 12px;
            margin-top: 4px;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .form-grid .full-width-error {
            grid-column: span 2;
        }

        .form-checkbox-group {
            font-size: 12.5px;
            color: var(--text-body);
            margin: 14px 0 5px 0;
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }

        .form-checkbox-group input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
            margin: 0;
            accent-color: var(--clr-brand);
            flex-shrink: 0;
            margin-top: 2px;
        }

        .form-checkbox-group label {
            margin: 0;
            cursor: pointer;
            user-select: none;
            line-height: 20px;
        }

        .form-checkbox-group a {
            color: var(--clr-brand);
            text-decoration: none;
            font-weight: 500;
        }

        .form-checkbox-group a:hover {
            text-decoration: underline;
        }

        .btn-primary {
            background: var(--clr-brand);
            color: #fff;
            border: none;
            padding: 12px 0;
            border-radius: var(--radius);
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: 0.25s;
        }

        .btn-primary:hover {
            background: var(--clr-brand-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .social-section {
            text-align: center;
            font-size: 13px;
            color: #666;
            position: relative;
            margin: 22px 0 10px;
        }

        .social-section::before, .social-section::after {
            content: '';
            width: 38%;
            height: 1px;
            background: #e5e7eb;
            position: absolute;
            top: 50%;
        }

        .social-section::before { left: 0; }
        .social-section::after { right: 0; }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 18px;
            margin: 14px 0 18px;
        }

        .social-icons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            border: 1px solid var(--input-border);
            color: #333;
            transition: 0.25s;
        }

        .social-icons a:hover {
            background: #f3f4f6;
            border-color: #ccc;
            transform: scale(1.05);
        }

        .form-footer-link {
            text-align: center;
            font-size: 14px;
            color: var(--text-body);
        }

        .form-footer-link a {
            color: var(--clr-brand);
            font-weight: 600;
            text-decoration: none;
        }

        .form-footer-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 1000px) {
            body { flex-direction: column; overflow-y: auto; }
            .left-side { border-radius: 0; padding: 50px 30px; }
            .right-side { padding: 40px 30px; }
            .form-grid { grid-template-columns: 1fr; }
            .form-grid > div { margin-bottom: 14px; }
            .form-grid .full-width-error { grid-column: span 1; }
        }
    </style>
</head>
<body>

<div class="left-side">
    <div class="left-side-content">
        <img src="{{ asset('storage/aibm logo/Aibmjob.png') }}" alt="AIBM Logo">
        <h1>Join the Network</h1>
        <p>Unlock opportunities, connect with top employers, and grow your career with AIBM Job Portal.</p>
    </div>
</div>

<div class="right-side">
    <h2>Create Account</h2>
    <p class="subtitle">Sign up to get started</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-grid">

            <!-- Name -->
            <div>
                <div class="input-wrapper">
                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <input type="text" name="name" class="form-control @error('name') error @enderror" placeholder="Full Name" value="{{ old('name') }}" required autofocus>
                </div>
                @error('name')
                    <div class="error-message">
                        <svg class="icon-error" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <div class="input-wrapper">
                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <input type="email" name="email" class="form-control @error('email') error @enderror" placeholder="Email" value="{{ old('email') }}" required>
                </div>
                @error('email')
                    <div class="error-message">
                        <svg class="icon-error" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <div class="input-wrapper">
                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input type="password" name="password" id="password" class="form-control @error('password') error @enderror" placeholder="Password" required>
                    <button type="button" class="toggle-password">
                        <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg class="icon-eye-off" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <div class="error-message">
                        <svg class="icon-error" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <div class="input-wrapper">
                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirm Password" required>
                    <button type="button" class="toggle-password">
                        <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg class="icon-eye-off" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Terms -->
        <div class="form-checkbox-group">
            <input type="checkbox" name="terms" id="terms" {{ old('terms') ? 'checked' : '' }} required>
            <label for="terms">I agree to the <a href="#">Terms & Privacy Policy</a></label>
        </div>
        @error('terms')
            <div class="error-message">{{ $message }}</div>
        @enderror

        <!-- Submit -->
        <button type="submit" class="btn-primary">Sign Up</button>

        <!-- Social Login -->
        <div class="social-section">or Register with</div>
        <div class="social-icons">
            <a href="{{ route('auth.google') }}" title="Register with Google">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
            </a>
        </div>

        <!-- Login Link -->
        <div class="form-footer-link">
            Already have an account? <a href="{{ route('login') }}">Login</a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function () {
                const input = this.closest('.input-wrapper').querySelector('input');
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);

                const eye = this.querySelector('.icon-eye');
                const eyeOff = this.querySelector('.icon-eye-off');
                eye.style.display = type === 'password' ? 'block' : 'none';
                eyeOff.style.display = type === 'password' ? 'none' : 'block';
            });
        });
    });
</script>

</body>
</html>