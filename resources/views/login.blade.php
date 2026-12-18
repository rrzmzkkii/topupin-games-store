
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TOPUPIN</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #111;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
            background: #202020;
            padding: 35px;
            border: 1px solid #444;
            border-radius: 15px;
        }

        h1 {
            color: #ff4d00;
            text-align: center;
            margin-bottom: 10px;
        }

        p {
            text-align: center;
            color: #aaa;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 15px 0 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            background: #111;
            color: white;
            border: 1px solid #444;
            border-radius: 8px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            background: #ff4d00;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #ff7133;
        }

        a {
            color: #ff7133;
            text-decoration: none;
        }

        .message {
            color: #8df0a5;
            margin-bottom: 15px;
        }

        .error {
            color: #ff7777;
            margin-top: 8px;
            font-size: 13px;
        }

        .register {
            margin-top: 20px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h1>TOPUPIN.</h1>
    <p>Login untuk melanjutkan pesananmu!</p>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="/login" method="POST">
        @csrf

        <label>Email</label>
        <input type="email" name="email"
            placeholder="Masukkan email"
            value="{{ old('email') }}" required>

        <label>Password</label>
        <input type="password" name="password"
            placeholder="Masukkan password" required>

        <button type="submit">LOGIN</button>
    </form>

    <div class="register">
        Belum punya akun?
        <a href="/register">Daftar sekarang</a>
    </div>

    <div class="register">
        <a href="/">← Kembali ke Home</a>
    </div>

</div>

</body>
</html>