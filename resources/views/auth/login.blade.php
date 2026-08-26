<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign in | {{ $settings['site_name'] ?? 'Valour Chambers' }}</title>
    <link href="{{ asset('assets/css/themify-icons.css') }}" rel="stylesheet">
    <style>
        :root{ --gold:#019ba5; --navy:#111111; }
        *{box-sizing:border-box}
        body{margin:0;font-family:'Segoe UI',Roboto,Arial,sans-serif;background:linear-gradient(135deg,#111111 0%,#000000 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;color:#2b2b2b}
        .login-card{background:#fff;width:100%;max-width:420px;border-radius:10px;box-shadow:0 20px 60px rgba(0,0,0,.35);overflow:hidden}
        .login-head{background:var(--navy);color:#fff;padding:34px 30px;text-align:center}
        .login-head .brand{font-size:26px;font-weight:700;letter-spacing:.5px}
        .login-head .brand span{color:var(--gold)}
        .login-head p{margin:6px 0 0;opacity:.7;font-size:13px}
        .login-body{padding:30px}
        .form-group{margin-bottom:18px}
        label{display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#444}
        input[type=email],input[type=password]{width:100%;padding:12px 14px;border:1px solid #dcdfe6;border-radius:6px;font-size:14px;outline:none;transition:.2s}
        input:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(197,157,95,.15)}
        .btn-login{width:100%;background:var(--gold);color:#fff;border:none;padding:13px;border-radius:6px;font-size:15px;font-weight:600;cursor:pointer;transition:.2s}
        .btn-login:hover{background:#b1894c}
        .alert{background:#fdecea;color:#b71c1c;border:1px solid #f5c6cb;padding:10px 14px;border-radius:6px;font-size:13px;margin-bottom:18px}
        .remember{display:flex;align-items:center;gap:8px;font-size:13px;color:#555;margin-bottom:18px}
        .demo{background:#f7f8fa;border-top:1px solid #eee;padding:16px 30px;font-size:12px;color:#777}
        .demo b{color:#444}
        .back{display:block;text-align:center;margin-top:18px;font-size:13px;color:#888;text-decoration:none}
        .back:hover{color:var(--gold)}
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-head">
            <div class="brand">Valour<span>Chambers</span></div>
            <p>Staff &amp; Client Portal</p>
        </div>
        <div class="login-body">
            @if ($errors->any())
                <div class="alert">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <label class="remember">
                    <input type="checkbox" name="remember"> Remember me
                </label>
                <button type="submit" class="btn-login">Sign In</button>
            </form>
            <a href="{{ route('home') }}" class="back"><i class="ti-arrow-left"></i> Back to website</a>
        </div>
        <div class="demo">
            <b>Demo logins</b> (password: <b>password</b>)<br>
            Admin: admin@valourchambers.com &nbsp;•&nbsp; Lawyer: lawyer@valourchambers.com<br>
            Staff: staff@valourchambers.com &nbsp;•&nbsp; Client: client@valourchambers.com
        </div>
    </div>
</body>
</html>
