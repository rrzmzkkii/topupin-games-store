
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TOPUPIN</title>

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

        .register-box {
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

        .error {
            color: #ff7777;
            margin-bottom: 15px;
        }

        .login {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="register-box">

    <h1>TOPUPIN.</h1>
    <p>Buat akun dan mulai top up game favoritmu!</p>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="/register" method="POST">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text" name="name"
            placeholder="Masukkan nama"
            value="{{ old('name') }}" required>

        <label>Email</label>
        <input type="email" name="email"
            placeholder="Masukkan email"
            value="{{ old('email') }}" required>

        <label>Password</label>
        <input type="password" name="password"
            placeholder="Minimal 8 karakter" required>

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation"
            placeholder="Ulangi password" required>

        <button type="submit">DAFTAR SEKARANG</button>
    </form>

    <div class="login">
        Sudah punya akun?
        <a href="/login">Login di sini</a>
    </div>

</div>

</body>
</html>