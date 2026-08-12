<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>عرض الرسالة | UXUAN</title>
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
            background: #f5f7fa;
            color: #0B1F3A;
        }

        .main {
            padding: 30px;
            max-width: 900px;
            margin: auto;
        }

        .card {
            background: white;
            border-radius: 26px;
            padding: 30px;
            box-shadow: 0 16px 45px rgba(11,31,58,0.08);
        }

        h1 {
            margin-top: 0;
        }

        .info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin: 25px 0;
        }

        .box {
            background: #f5f7fa;
            border-radius: 18px;
            padding: 18px;
        }

        .box strong {
            display: block;
            color: #64748b;
            margin-bottom: 8px;
        }

        .message {
            background: #f5f7fa;
            border-radius: 18px;
            padding: 22px;
            line-height: 2;
            white-space: pre-line;
        }

        .back {
            display: inline-block;
            margin-bottom: 18px;
            background: #0B1F3A;
            color: white;
            padding: 12px 18px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 900;
        }

        @media (max-width: 600px) {
            .info {
                grid-template-columns: 1fr;
            }

            .main {
                padding: 18px;
            }
        }
    </style>
</head>
<body>

<main class="main">
    <a href="{{ route('admin.messages') }}" class="back">رجوع للرسائل</a>

    <div class="card">
        <h1>تفاصيل الرسالة</h1>

        <div class="info">
            <div class="box">
                <strong>الاسم</strong>
                <span>{{ $message->name }}</span>
            </div>

            <div class="box">
                <strong>الهاتف</strong>
                <span>{{ $message->phone ?? '-' }}</span>
            </div>

            <div class="box">
                <strong>الإيميل</strong>
                <span>{{ $message->email ?? '-' }}</span>
            </div>

            <div class="box">
                <strong>نوع الطلب</strong>
                <span>{{ $message->subject ?? '-' }}</span>
            </div>
        </div>

        <h3>الرسالة</h3>

        <div class="message">
            {{ $message->message }}
        </div>
    </div>
</main>

</body>
</html>