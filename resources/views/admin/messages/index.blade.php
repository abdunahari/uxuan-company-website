<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>رسائل التواصل | UXUAN</title>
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

        .table-box {
            background: white;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 16px 45px rgba(11,31,58,0.08);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th {
            text-align: right;
            color: #64748b;
            padding: 14px;
            border-bottom: 1px solid #e5eaf0;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eef2f6;
            font-weight: 700;
        }

        .badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 900;
        }

        .new {
            background: rgba(32,178,170,0.12);
            color: #20B2AA;
        }

        .read {
            background: rgba(100,116,139,0.12);
            color: #64748b;
        }

        .btn {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 900;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .view-btn {
            background: #0B1F3A;
            color: white;
        }

        .delete-btn {
            background: rgba(220,38,38,0.10);
            color: #dc2626;
        }

        .success {
            background: rgba(32,178,170,0.12);
            color: #20B2AA;
            padding: 14px 18px;
            border-radius: 16px;
            margin-bottom: 18px;
            font-weight: 900;
        }

        @media (max-width: 900px) {
            .admin-layout {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="admin-layout">

    <aside class="sidebar">
        <img src="{{ asset('assets/images/logo.png') }}" alt="UXUAN Logo">

        <a href="{{ route('admin.dashboard') }}">الرئيسية</a>
        <a href="{{ route('admin.categories') }}">الأقسام</a>
        <a href="{{ route('admin.products') }}">المنتجات</a>
        <a href="{{ route('admin.messages') }}" class="active">رسائل التواصل</a>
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
                <h1>رسائل التواصل</h1>
                <p>عرض جميع الرسائل القادمة من صفحة التواصل</p>
            </div>
        </div>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>الحالة</th>
                        <th>الاسم</th>
                        <th>الهاتف</th>
                        <th>الإيميل</th>
                        <th>نوع الطلب</th>
                        <th>التاريخ</th>
                        <th>إجراء</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($messages as $message)
                        <tr>
                            <td>
                                @if(!$message->is_read)
                                    <span class="badge new">جديدة</span>
                                @else
                                    <span class="badge read">مقروءة</span>
                                @endif
                            </td>

                            <td>{{ $message->name }}</td>
                            <td>{{ $message->phone ?? '-' }}</td>
                            <td>{{ $message->email ?? '-' }}</td>
                            <td>{{ $message->subject ?? '-' }}</td>
                            <td>{{ $message->created_at->format('Y-m-d H:i') }}</td>

                            <td>
                                <a href="{{ route('admin.messages.show', $message->id) }}" class="btn view-btn">
                                    عرض
                                </a>

                                <form action="{{ route('admin.messages.delete', $message->id) }}"
                                      method="POST"
                                      style="display:inline-block"
                                      onsubmit="return confirm('هل أنت متأكد من حذف الرسالة؟')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn delete-btn">
                                        حذف
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">لا توجد رسائل حالياً</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

</div>

</body>
</html>