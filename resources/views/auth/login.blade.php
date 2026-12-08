<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Ekskulin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background-color: #294C6C;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
            color: #1E3A54;
        }

        .login-container {
            width: 100%;
            max-width: 820px;
            min-height: 480px;
            background-color: #FFFFFF;
            border-radius: 16px;
            box-shadow: 0 18px 40px rgba(15, 31, 46, 0.25);
            display: flex;
            overflow: hidden;
        }

        .login-image {
            width: 48%;
            background-color: #E8F1F8;
            background-image: url('/images/School planner login.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }

        .login-form {
            width: 52%;
            padding: 44px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
        }

        .login-brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background-color: #294C6C;
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .login-brand-name {
            font-size: 18px;
            font-weight: 700;
            color: #294C6C;
        }

        .login-form h1 {
            font-size: 26px;
            font-weight: 700;
            color: #1E3A54;
            margin-bottom: 6px;
        }

        .login-subtitle {
            font-size: 13.5px;
            color: #64748B;
            margin-bottom: 24px;
        }

        .error-alert {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            background-color: #FDECEC;
            border: 1px solid #F5C2C0;
            color: #9F2D28;
            font-size: 13px;
            padding: 11px 13px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #294C6C;
            margin-bottom: 6px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
            font-size: 13.5px;
            pointer-events: none;
        }

        .form-group input {
            width: 100%;
            padding: 11px 40px 11px 38px;
            border: 1px solid #CBDCE8;
            border-radius: 8px;
            background-color: #F8FBFE;
            outline: none;
            font-size: 13.5px;
            font-family: inherit;
            color: #1E3A54;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-group input:focus {
            border-color: #294C6C;
            background-color: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(41, 76, 108, 0.12);
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748B;
            padding: 6px;
            cursor: pointer;
            font-size: 13.5px;
        }

        .toggle-password:hover {
            color: #294C6C;
        }

        .login-button {
            width: 100%;
            padding: 11px 16px;
            margin-top: 6px;
            border: none;
            border-radius: 8px;
            background-color: #294C6C;
            color: #FFFFFF;
            font-size: 14.5px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.15s ease;
        }

        .login-button:hover {
            background-color: #1F3E5B;
        }

        .login-button:disabled {
            opacity: 0.75;
            cursor: not-allowed;
        }

        @media (max-width: 720px) {
            .login-container {
                max-width: 420px;
                min-height: auto;
            }

            .login-image {
                display: none;
            }

            .login-form {
                width: 100%;
                padding: 32px 26px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-image" aria-hidden="true"></div>

        <div class="login-form">
            <div class="login-brand">
                <span class="login-brand-mark">
                    <i class="fa-solid fa-graduation-cap"></i>
                </span>
                <span class="login-brand-name">Ekskulin</span>
            </div>

            <h1>Masuk ke Akun</h1>
            <p class="login-subtitle">Sistem Informasi &amp; Absensi Ekstrakurikuler Sekolah</p>

            @if ($errors->any())
                <div class="error-alert" role="alert">
                    <i class="fa-solid fa-circle-exclamation" style="margin-top: 2px;"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" id="loginForm">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-wrap">
                        <i class="fa-regular fa-envelope input-icon"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="nama@sekolah.sch.id"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan password">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-button" id="loginSubmitBtn">
                    <span>Login</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            var toggleBtn = document.getElementById('togglePassword');
            var passwordInput = document.getElementById('password');
            var loginForm = document.getElementById('loginForm');
            var submitBtn = document.getElementById('loginSubmitBtn');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    var isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    toggleBtn.innerHTML = isHidden
                        ? '<i class="fa-regular fa-eye-slash"></i>'
                        : '<i class="fa-regular fa-eye"></i>';
                });
            }

            if (loginForm && submitBtn) {
                loginForm.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Memproses...</span>';
                });
            }
        })();
    </script>
</body>
</html>
