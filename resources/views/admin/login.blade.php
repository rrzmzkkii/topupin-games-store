
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login - TOPUPIN</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, #471600, transparent 40%),
                #101010;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: white;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
        }

        .logo {
            text-align: center;
            font-size: 35px;
            font-weight: bold;
            color: #ff4d00;
            margin-bottom: 10px;
        }

        .logo span {
            color: white;
        }

        .subtitle {
            text-align: center;
            color: #999;
            margin-bottom: 30px;
        }

        .login-box {
            background: #1c1c1c;
            border: 1px solid #393939;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 15px 50px #00000070;
        }

        .admin-icon {
            width: 65px;
            height: 65px;
            background: #3b1c0e;
            color: #ff5a1f;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            margin: 0 auto 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
            font-size: 25px;
        }

        .description {
            text-align: center;
            color: #999;
            font-size: 14px;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            color: #ddd;
        }

        input {
            width: 100%;
            padding: 14px;
            background: #111;
            border: 1px solid #444;
            border-radius: 8px;
            color: white;
            outline: none;
            margin-bottom: 22px;
        }

        input:focus {
            border-color: #ff4d00;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #ff4d00;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        button:hover {
            background: #ff7133;
            transform: translateY(-2px);
        }

        .error {
            background: #451919;
            border: 1px solid #812c2c;
            color: #ff9999;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #aaa;
            text-decoration: none;
            font-size: 14px;
        }

        .back:hover {
            color: #ff5a1f;
        }

        footer {
            text-align: center;
            color: #666;
            margin-top: 30px;
            font-size: 12px;
        }

        @media(max-width: 480px) {
            .login-box {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="logo">
        TOPUP<span>IN.</span>
    </div>

    <p class="subtitle">Game Top Up Store</p>

    <div class="login-box">

        <div class="admin-icon">♛</div>

        <h2>ADMIN LOGIN</h2>

        <p class="description">
            Masuk untuk mengelola pesanan TOPUPIN.
        </p>

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if(session('success'))
            <div class="error" style="background:#183321;color:#9af0b2;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">

            @csrf

            <label>Email Admin</label>

            <input
                type="email"
                name="email"
                placeholder="Masukkan email admin"
                value="{{ old('email') }}"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit">
                LOGIN ADMIN →
            </button>

        </form>

    </div>

    <a href="/" class="back">
        ← Kembali ke Website TOPUPIN
    </a>

    <footer>
        © 2026 TOPUPIN Admin Panel
    </footer>

</div>

</body>
</html>