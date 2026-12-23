<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Peminjaman Alat Lab</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px 16px;
            font: 16px/1.5 "Segoe UI", system-ui, sans-serif;
            color: #18332c;
            background: #eff5f2;
        }

        .login {
            width: min(100%, 460px);
            overflow: hidden;
            border: 1px solid #d6e5de;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 20px 55px #143f351c;
        }

        .login-header {
            padding: clamp(22px, 5vw, 32px);
            color: #fff;
            background: linear-gradient(120deg, #123b31, #205f4d);
        }

        h1 {
            margin: 0;
            font-size: clamp(1.65rem, 5vw, 2.2rem);
            line-height: 1.15;
        }

        .login-header p {
            margin: 12px 0 0;
            color: #d5eee4;
        }

        .login-body {
            padding: clamp(22px, 5vw, 32px);
        }

        form {
            display: grid;
            gap: 16px;
        }

        .field {
            display: grid;
            gap: 6px;
        }

        label { font-weight: 600; }

        input, button {
            width: 100%;
            min-height: 46px;
            font: inherit;
            border-radius: 9px;
        }

        input {
            border: 1px solid #a9c1b5;
            padding: 10px 12px;
            background: #fff;
            color: inherit;
        }

        button {
            margin-top: 4px;
            padding: 10px 16px;
            border: 0;
            background: #17634f;
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover { background: #104b3c; }

        :focus-visible {
            outline: 3px solid #449580;
            outline-offset: 3px;
        }

        .error {
            margin: 0 0 16px;
            padding: 12px 16px 12px 34px;
            border-radius: 9px;
            background: #fff1ef;
            color: #8c312c;
        }
    </style>
</head>
<body>
    <main class="login">
        <header class="login-header">
            <h1>Masuk ke Peminjaman Alat Lab</h1>
            <p>Gunakan akun mahasiswa atau petugas laboratorium.</p>
        </header>

        <div class="login-body">
            @if ($errors->any())
                <ul class="error" role="alert">
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            @endif

            <form method="POST" action="{{ route('lab.login.submit') }}">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email"
                        value="{{ old('email') }}" autocomplete="username" required>
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input id="password" name="password" type="password"
                        autocomplete="current-password" required>
                </div>

                <button type="submit">Masuk</button>
            </form>
        </div>
    </main>
</body>
</html>