<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>دخول الإدارة | UXUAN</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset($settings['site_logo'] ?? 'assets/images/logo.png') }}">
<link rel="shortcut icon" type="image/png" href="{{ asset($settings['site_logo'] ?? 'assets/images/logo.png') }}">

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #071527, #0B1F3A, #20B2AA);
            display: grid;
            place-items: center;
            padding: 20px;
        }

        .login-box {
            width: 430px;
            max-width: 100%;
            background: #fff;
            border-radius: 28px;
            padding: 35px;
            box-shadow: 0 30px 90px rgba(0,0,0,0.25);
            text-align: center;
        }

        .login-box img {
            width: 170px;
            margin-bottom: 15px;
        }

        .login-box h1 {
            color: #0B1F3A;
            margin-bottom: 8px;
        }

        .login-box p {
            color: #64748b;
            margin-bottom: 25px;
        }

        .form-group {
            text-align: right;
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            color: #0B1F3A;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            height: 50px;
            border-radius: 16px;
            border: 1px solid #dbe3ea;
            padding: 0 15px;
            outline: none;
            font-size: 15px;
        }

        .form-group input:focus {
            border-color: #20B2AA;
        }

        .btn {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 18px;
            background: #0B1F3A;
            color: #fff;
            font-weight: 900;
            font-size: 16px;
            cursor: pointer;
            margin-top: 8px;
        }

        .error {
            background: rgba(220,38,38,0.10);
            color: #dc2626;
            padding: 12px;
            border-radius: 14px;
            margin-bottom: 15px;
            font-weight: 800;
        }

        .hint {
            margin-top: 18px;
            font-size: 13px;
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="login-box">
    <img src="{{ asset('assets/images/logo.png') }}" alt="UXUAN Logo">

    <h1>لوحة الإدارة</h1>
    <p>تسجيل دخول مدير الموقع</p>

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>اسم المستخدم</label>
            <input type="text" name="username" placeholder="admin" required>
        </div>

        <div class="form-group">
            <label>كلمة المرور</label>
            <input type="password" name="password" placeholder="123456" required>
        </div>

        <button type="submit" class="btn">دخول</button>
    </form>

    <div class="hint">
        المستخدم: admin — كلمة المرور: 123456
    </div>
</div>

</body>
</html>