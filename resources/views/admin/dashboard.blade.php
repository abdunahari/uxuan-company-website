<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم | UXUAN</title>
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

        .admin-layout {
            display: grid;
            grid-template-columns: 270px 1fr;
            min-height: 100vh;
        }

        .sidebar {
            background: #071527;
            color: white;
            padding: 25px;
        }

        .sidebar img {
            width: 150px;
            background: white;
            border-radius: 18px;
            padding: 8px;
            margin-bottom: 30px;
        }

        .sidebar a,
        .logout-btn {
            width: 100%;
            display: block;
            color: rgba(255,255,255,0.78);
            padding: 14px 16px;
            border-radius: 14px;
            margin-bottom: 8px;
            text-decoration: none;
            font-weight: 800;
            background: transparent;
            border: none;
            text-align: right;
            cursor: pointer;
            font-size: 15px;
        }

        .sidebar a.active,
        .sidebar a:hover,
        .logout-btn:hover {
            background: rgba(32,178,170,0.14);
            color: #20B2AA;
        }

        .main {
            padding: 30px;
        }

        .topbar {
            background: white;
            border-radius: 22px;
            padding: 22px;
            box-shadow: 0 16px 45px rgba(11,31,58,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 26px;
        }

        .topbar h1 {
            margin: 0;
            font-size: 28px;
        }

        .topbar a {
            color: #20B2AA;
            font-weight: 900;
            text-decoration: none;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .stat-card {
            background: white;
            border-radius: 22px;
            padding: 24px;
            box-shadow: 0 16px 45px rgba(11,31,58,0.08);
            border: 1px solid rgba(11,31,58,0.06);
        }

        .stat-card span {
            color: #64748b;
            font-weight: 800;
        }

        .stat-card strong {
            display: block;
            font-size: 36px;
            margin-top: 12px;
            color: #0B1F3A;
        }

        .quick-box {
            margin-top: 26px;
            background: white;
            border-radius: 24px;
            padding: 26px;
            box-shadow: 0 16px 45px rgba(11,31,58,0.08);
        }

        .quick-box h2 {
            margin-top: 0;
        }

        .quick-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .quick-actions a {
            background: #0B1F3A;
            color: white;
            text-decoration: none;
            padding: 14px 20px;
            border-radius: 16px;
            font-weight: 900;
        }

        .quick-actions a.teal {
            background: #20B2AA;
        }

        @media (max-width: 900px) {
            .admin-layout {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: static;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 560px) {
            .main {
                padding: 18px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                flex-direction: column;
                gap: 12px;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<div class="admin-layout">

    <aside class="sidebar">
        <img src="{{ asset('assets/images/logo.png') }}" alt="UXUAN Logo">

        <a href="{{ route('admin.dashboard') }}" class="active">الرئيسية</a>
        <a href="{{ route('admin.categories') }}">الأقسام</a>
        <a href="{{ route('admin.products') }}">المنتجات</a>
        <a href="{{ route('admin.messages') }}">رسائل التواصل</a>
        <a href="{{ route('admin.settings') }}">الإعدادات</a>
        <a href="{{ route('home') }}" target="_blank">عرض الموقع</a>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">تسجيل الخروج</button>
        </form>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>
                <h1>لوحة التحكم</h1>
                <p>مرحباً بك في إدارة موقع UXUAN</p>
            </div>

            <a href="{{ route('home') }}" target="_blank">فتح الموقع</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <span>الأقسام</span>
                <strong>{{ $categoriesCount }}</strong>
            </div>

            <div class="stat-card">
                <span>المنتجات</span>
                <strong>{{ $productsCount }}</strong>
            </div>

            <div class="stat-card">
                <span>رسائل التواصل</span>
                <strong>{{ $messagesCount }}</strong>
            </div>

            <div class="stat-card">
                <span>رسائل غير مقروءة</span>
                <strong>{{ $unreadMessagesCount }}</strong>
            </div>
        </div>

        <div class="quick-box">
            <h2>إجراءات سريعة</h2>

            <div class="quick-actions">
                <a href="{{ route('admin.categories.create') }}" class="teal">إضافة قسم</a>
                <a href="{{ route('admin.products.create') }}" class="teal">إضافة منتج</a>
                <a href="{{ route('admin.messages') }}">عرض الرسائل</a>
                <a href="{{ route('admin.settings') }}">تعديل الإعدادات</a>
            </div>
        </div>
    </main>

</div>

</body>
</html>