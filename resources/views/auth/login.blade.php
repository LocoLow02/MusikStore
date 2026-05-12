<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Music Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f172a;
            --bg-soft: #1e293b;
            --card: rgba(15, 23, 42, 0.65);
            --primary: #7c3aed;
            --primary-hover: #6d28d9;
            --text: #e2e8f0;
            --muted: #94a3b8;
            --danger: #f87171;
            --border: rgba(148, 163, 184, 0.25);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            background: radial-gradient(circle at top right, #334155, var(--bg) 40%), var(--bg);
            display: grid;
            place-items: center;
            padding: 24px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 28px;
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
        }

        .brand {
            text-align: center;
            margin-bottom: 20px;
        }

        .brand h1 {
            margin: 0;
            font-size: 1.65rem;
            font-weight: 700;
        }

        .brand p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 0.92rem;
        }

        .field { margin-bottom: 14px; }

        .field label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            color: #cbd5e1;
        }

        .field input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--bg-soft);
            color: var(--text);
            outline: none;
            transition: border-color .2s ease;
        }

        .field input:focus { border-color: var(--primary); }

        .error {
            margin-top: 6px;
            color: var(--danger);
            font-size: 0.82rem;
        }

        .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 6px 0 18px;
            gap: 10px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-size: 0.88rem;
        }

        .link {
            color: #c4b5fd;
            text-decoration: none;
            font-size: 0.86rem;
        }

        .link:hover { text-decoration: underline; }

        .btn {
            width: 100%;
            border: none;
            border-radius: 10px;
            background: var(--primary);
            color: #fff;
            font-weight: 600;
            padding: 12px;
            cursor: pointer;
            transition: background .2s ease, transform .05s ease;
        }

        .btn:hover { background: var(--primary-hover); }
        .btn:active { transform: translateY(1px); }

        .status {
            margin-bottom: 14px;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 0.86rem;
            background: rgba(52, 211, 153, 0.15);
            color: #6ee7b7;
            border: 1px solid rgba(52, 211, 153, 0.35);
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="brand">
            <h1>🎵 Music Store</h1>
            <p>Ingresa para continuar con tu compra</p>
        </div>

        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="email">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password">Contraseña</label>
                <input id="password" type="password" name="password" required autocomplete="current-password">
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <label for="remember_me" class="remember">
                    <input id="remember_me" type="checkbox" name="remember">
                    Recordarme
                </label>

                @if (Route::has('password.request'))
                    <a class="link" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                @endif
            </div>

            <button type="submit" class="btn">Iniciar Sesión</button>
        </form>
    </div>
</body>
</html>
