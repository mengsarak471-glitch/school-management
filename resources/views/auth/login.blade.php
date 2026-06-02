<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ចូលប្រព័ន្ធ - វត្តមានសិស្ស</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Moul&family=Noto+Sans+Khmer:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Noto Sans Khmer', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a5f 0%, #2d6a9f 40%, #1a4a7a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Animated background circles */
        body::before {
            content: '';
            position: fixed;
            top: -150px; left: -150px;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
            animation: float 8s ease-in-out infinite;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -100px; right: -100px;
            width: 350px; height: 350px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
            animation: float 10s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50%       { transform: translateY(-30px) scale(1.05); }
        }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
            position: relative;
            z-index: 10;
        }

        /* ===== CARD ===== */
        .login-card {
            background: rgba(255,255,255,0.97);
            border-radius: 24px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.35), 0 8px 20px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        /* ===== HEADER ===== */
        .login-header {
            background: linear-gradient(135deg, #1e3a5f 0%, #2d6a9f 100%);
            padding: 36px 32px 28px;
            text-align: center;
        }

        .login-header .logo-icon {
            width: 72px; height: 72px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
            border: 2px solid rgba(255,255,255,0.3);
        }

        .login-header .logo-icon i {
            font-size: 2rem;
            color: #fff;
        }

        .login-header h1 {
            font-family: 'Moul', serif;
            font-size: 1.4rem;
            font-weight: 400;
            color: #ffffff;
            margin-bottom: 6px;
            line-height: 1.6;
        }

        .login-header p {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.7);
            margin: 0;
        }

        /* ===== BODY ===== */
        .login-body {
            padding: 32px;
        }

        .login-body h2 {
            font-family: 'Moul', serif;
            font-size: 1.1rem;
            font-weight: 400;
            color: #1e3a5f;
            margin-bottom: 24px;
            text-align: center;
        }

        /* ===== FORM ===== */
        .form-group { margin-bottom: 20px; }

        .form-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            display: block;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .input-icon {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1rem;
            pointer-events: none;
        }

        .input-wrapper .form-control {
            padding: 12px 14px 12px 42px;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            font-size: 0.9375rem;
            font-family: 'Noto Sans Khmer', sans-serif;
            color: #111827;
            background: #f9fafb;
            transition: all 0.2s;
            width: 100%;
        }

        .input-wrapper .form-control:focus {
            border-color: #2d6a9f;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(45,106,159,0.15);
            outline: none;
        }

        .input-wrapper .form-control.is-invalid {
            border-color: #ef4444;
            background: #fff5f5;
        }

        .toggle-password {
            position: absolute;
            right: 14px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            color: #9ca3af; cursor: pointer;
            font-size: 1rem; padding: 0;
            transition: color 0.2s;
        }

        .toggle-password:hover { color: #374151; }

        .invalid-feedback {
            font-size: 0.8rem;
            color: #ef4444;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* ===== REMEMBER + FORGOT ===== */
        .form-check-label {
            font-size: 0.875rem;
            color: #374151;
            cursor: pointer;
        }

        .forgot-link {
            font-size: 0.875rem;
            color: #2d6a9f;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover { text-decoration: underline; }

        /* ===== SUBMIT BUTTON ===== */
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #1e3a5f 0%, #2d6a9f 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'Moul', serif;
            font-size: 1rem;
            font-weight: 400;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 8px;
            letter-spacing: 0.5px;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #2d6a9f 0%, #1e3a5f 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(30,58,95,0.4);
        }

        .btn-login:active { transform: translateY(0); }

        .btn-login .spinner-border {
            width: 1rem; height: 1rem;
            border-width: 2px;
        }

        /* ===== ALERT ===== */
        .alert-login {
            border-radius: 12px;
            border: none;
            padding: 12px 16px;
            font-size: 0.875rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ===== FOOTER ===== */
        .login-footer {
            text-align: center;
            padding: 16px 32px 24px;
            border-top: 1px solid #f3f4f6;
        }

        .login-footer p {
            font-size: 0.8rem;
            color: #9ca3af;
            margin: 0;
        }

        /* ===== DEMO CREDENTIALS ===== */
        .demo-box {
            background: #f0f7ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 0.8rem;
            color: #1e40af;
        }

        .demo-box strong { display: block; margin-bottom: 4px; }

        .demo-box code {
            background: #dbeafe;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.8rem;
            cursor: pointer;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 480px) {
            .login-header { padding: 28px 24px 22px; }
            .login-body { padding: 24px; }
            .login-header h1 { font-size: 1.2rem; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">

        {{-- Success message --}}
        @if (session('success'))
            <div class="alert alert-success alert-login mb-3">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="login-card">

            {{-- Header --}}
            <div class="login-header">
                <div class="logo-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <h1>វត្តមានសិស្ស</h1>
                <p>ប្រព័ន្ធគ្រប់គ្រងវត្តមានសិស្ស</p>
            </div>

            {{-- Body --}}
            <div class="login-body">
                <h2>ចូលប្រព័ន្ធ</h2>

                {{-- Error alert --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-login">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Demo credentials box --}}
                <div class="demo-box">
                    <strong><i class="bi bi-info-circle me-1"></i>គណនីសាកល្បង</strong>
                    អ៊ីមែល: <code onclick="fillEmail(this)">admin@school.com</code> &nbsp;
                    ពាក្យសម្ងាត់: <code onclick="fillPassword(this)">password</code>
                </div>

                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf

                    {{-- Email --}}
                    <div class="form-group">
                        <label class="form-label" for="email">
                            <i class="bi bi-envelope me-1"></i>អ៊ីមែល
                        </label>
                        <div class="input-wrapper">
                            <i class="bi bi-envelope input-icon"></i>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   placeholder="admin@school.com"
                                   autocomplete="email"
                                   autofocus>
                        </div>
                        @error('email')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="form-group">
                        <label class="form-label" for="password">
                            <i class="bi bi-lock me-1"></i>ពាក្យសម្ងាត់
                        </label>
                        <div class="input-wrapper">
                            <i class="bi bi-lock input-icon"></i>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="••••••••"
                                   autocomplete="current-password">
                            <button type="button" class="toggle-password" onclick="togglePassword()">
                                <i class="bi bi-eye" id="eye-icon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Remember me --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">ចងចាំខ្ញុំ</label>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="btn-login" id="loginBtn">
                        <span id="btnText"><i class="bi bi-box-arrow-in-right me-2"></i>ចូលប្រព័ន្ធ</span>
                        <span id="btnLoading" class="d-none">
                            <span class="spinner-border spinner-border-sm me-2"></span>កំពុងចូល...
                        </span>
                    </button>
                </form>
            </div>

            {{-- Footer --}}
            <div class="login-footer">
                <p>© {{ date('Y') }} ប្រព័ន្ធគ្រប់គ្រងវត្តមានសិស្ស · Laravel 12</p>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword() {
            const input = document.getElementById('password');
            const icon  = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }

        // Fill demo credentials on click
        function fillEmail(el) {
            document.getElementById('email').value = el.textContent;
        }

        function fillPassword(el) {
            document.getElementById('password').value = el.textContent;
        }

        // Show loading on submit
        document.getElementById('loginForm').addEventListener('submit', function() {
            document.getElementById('btnText').classList.add('d-none');
            document.getElementById('btnLoading').classList.remove('d-none');
            document.getElementById('loginBtn').disabled = true;
        });
    </script>
</body>
</html>
