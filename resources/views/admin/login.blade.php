<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — AP Law Firm</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
            background: #0B1426;
            color: #F8FAFC;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            background: #111D35;
            border: 1px solid rgba(201, 162, 75, 0.3);
            border-radius: 14px;
            padding: 32px 28px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
        }
        .brand {
            font-size: 12px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #C9A24B;
            margin-bottom: 6px;
        }
        h1 {
            margin: 0 0 8px;
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 30px;
            font-weight: 600;
        }
        p.sub {
            margin: 0 0 22px;
            font-size: 13.5px;
            color: #94A3B8;
        }
        .field { margin-bottom: 16px; }
        label {
            display: block;
            font-size: 13px;
            margin-bottom: 6px;
            color: #E2E8F0;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 11px 13px;
            border-radius: 8px;
            border: 1px solid rgba(148, 163, 184, 0.35);
            background: #0B1426;
            color: #F8FAFC;
            font-size: 14px;
        }
        input:focus {
            outline: none;
            border-color: #C9A24B;
        }
        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #CBD5E1;
            margin-bottom: 20px;
        }
        .alert {
            padding: 10px 12px;
            border-radius: 8px;
            background: rgba(239, 68, 68, 0.14);
            border: 1px solid rgba(248, 113, 113, 0.45);
            color: #FECACA;
            font-size: 13px;
            margin-bottom: 16px;
        }
        button {
            width: 100%;
            padding: 12px;
            border: 0;
            border-radius: 8px;
            background: #C9A24B;
            color: #0B1426;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
        }
        button:hover { filter: brightness(1.06); }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #94A3B8;
            text-decoration: none;
        }
        .back-link:hover { color: #C9A24B; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand">AP Law Firm</div>
        <h1>Login Admin</h1>
        <p class="sub">Masuk untuk mengelola area praktik dan permintaan konsultasi.</p>

        @if ($errors->any())
            <div class="alert" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>
            <label class="remember">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Ingat sesi ini
            </label>
            <button type="submit">Masuk ke Panel Admin</button>
        </form>

        <a class="back-link" href="{{ route('home') }}">&larr; Kembali ke Beranda Publik</a>
    </div>
</body>
</html>