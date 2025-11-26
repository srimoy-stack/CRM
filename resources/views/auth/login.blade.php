<!DOCTYPE html>
<html>
<head>
    <title>Login - CRM Assignment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            margin:0;
            padding:0;
        }

        .login-box {
            width: 400px;
            margin: 120px auto;
            background:white;
            padding:25px;
            border-radius:8px;
            border:1px solid #ddd;
            box-shadow:0 2px 6px rgba(0,0,0,0.1);
        }

        .login-title {
            font-size:24px;
            font-weight:bold;
            margin-bottom:15px;
            text-align:center;
        }

        input[type="email"],
        input[type="password"] {
            width:100%;
            padding:10px;
            margin-top:8px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button {
            width:100%;
            padding:12px;
            background:#4b2cbf;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
            font-size:16px;
            font-weight:bold;
        }

        button:hover {
            background:#3c20a0;
        }

        .error {
            color:red;
            font-size:14px;
            margin-bottom:10px;
        }

        .remember {
            margin-bottom:15px;
            display:flex;
            align-items:center;
            gap:6px;
        }

        a {
            color:#4b2cbf;
            text-decoration:none;
            font-size:14px;
        }

        a:hover { text-decoration:underline; }
    </style>
</head>
<body>

    <div class="login-box">

        <div class="login-title">CRM Login</div>

        @if (session('status'))
            <div class="error">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label>Email</label>
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Password</label>
            <input type="password" name="password" required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="remember">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Remember me</label>
            </div>

            <button type="submit">Login</button>

            @if (Route::has('password.request'))
                <div style="margin-top:12px;text-align:center;">
                    <a href="{{ route('password.request') }}">Forgot your password?</a>
                </div>
            @endif

        </form>
    </div>

</body>
</html>
