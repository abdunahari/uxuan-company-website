<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المنتجات | UXUAN</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset($settings['site_logo'] ?? 'assets/images/logo.png') }}">
<link rel="shortcut icon" type="image/png" href="{{ asset($settings['site_logo'] ?? 'assets/images/logo.png') }}">

    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #f5f7fa; color: #0B1F3A; }
        .admin-layout { display: grid; grid-template-columns: 270px 1fr; min-height: 100vh; }
        .sidebar { background: #071527; color: white; padding: 25px; }
        .sidebar img { width: 150px; background: white; border-radius: 18px; padding: 8px; margin-bottom: 30px; }
        .sidebar a, .logout-btn {
            width: 100%; display: block; color: rgba(255,255,255,0.78);
            padding: 14px 16px; border-radius: 14px; margin-bottom: 8px;
            text-decoration: none; font-weight: 800; background: transparent;
            border: none; text-align: right; cursor: pointer; font-size: 15px;
        }
        .sidebar a.active, .sidebar a:hover, .logout-btn:hover {
            background: rgba(32,178,170,0.14); color: #20B2AA;
        }
        .main { padding: 30px; }
        .topbar {
            background: white; border-radius: 22px; padding: 22px;
            box-shadow: 0 16px 45px rgba(11,31,58,0.08);
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 26px;
        }
        .topbar h1 { margin: 0; font-size: 28px; }
        .add-btn {
            background: #20B2AA; color: white; padding: 13px 20px;
            border-radius: 16px; text-decoration: none; font-weight: 900;
        }
        .table-box {
            background: white; border-radius: 24px; padding: 24px;
            box-shadow: 0 16px 45px rgba(11,31,58,0.08); overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; min-width: 1000px; }
        th { text-align: right; color: #64748b; padding: 14px; border-bottom: 1px solid #e5eaf0; }
        td { padding: 14px; border-bottom: 1px solid #eef2f6; font-weight: 700; vertical-align: middle; }
        .thumb {
            width: 76px; height: 58px; border-radius: 12px; object-fit: cover; background: #eef2f6;
        }
        .badge {
            display: inline-block; padding: 7px 12px; border-radius: 999px;
            font-size: 13px; font-weight: 900;
        }
        .active-badge { background: rgba(32,178,170,0.12); color: #20B2AA; }
        .off-badge { background: rgba(100,116,139,0.12); color: #64748b; }
        .btn {
            display: inline-block; padding: 9px 14px; border-radius: 12px;
            text-decoration: none; font-weight: 900; border: none; cursor: pointer; font-size: 14px;
        }
        .edit-btn { background: #0B1F3A; color: white; }
        .delete-btn { background: rgba(220,38,38,0.10); color: #dc2626; }
        .success {
            background: rgba(32,178,170,0.12); color: #20B2AA;
            padding: 14px 18px; border-radius: 16px; margin-bottom: 18px; font-weight: 900;
        }
        @media (max-width: 900px) {
            .admin-layout { grid-template-columns: 1fr; }
            .topbar { flex-direction: column; gap: 15px; text-align: center; }
        }
    </style>
</head>
<body>

<div class="admin-layout">

    <aside class="sidebar">
        <img src="{{ asset('assets/images/logo.png') }}" alt="UXUAN Logo">

        <a href="{{ route('admin.dashboard') }}">الرئيسية</a>
        <a href="{{ route('admin.categories') }}">الأقسام</a>
        <a href="{{ route('admin.products') }}" class="active">المنتجات</a>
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
                <h1>إدارة المنتجات</h1>
                <p>إضافة وتعديل وحذف منتجات الموقع</p>
            </div>

            <a href="{{ route('admin.products.create') }}" class="add-btn">إضافة منتج جديد</a>
        </div>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>الصورة</th>
                        <th>المنتج عربي</th>
                        <th>المنتج إنجليزي</th>
                        <th>القسم</th>
                        <th>Slug</th>
                        <th>الترتيب</th>
                        <th>الحالة</th>
                        <th>إجراء</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" class="thumb" alt="">
                                @else
                                    <img src="{{ asset('assets/images/logo.png') }}" class="thumb" alt="">
                                @endif
                            </td>

                            <td>{{ $product->name_ar }}</td>
                            <td>{{ $product->name_en }}</td>
                            <td>{{ $product->category->name_ar ?? '-' }}</td>
                            <td>{{ $product->slug }}</td>
                            <td>{{ $product->sort_order }}</td>

                            <td>
                                @if($product->is_active)
                                    <span class="badge active-badge">مفعل</span>
                                @else
                                    <span class="badge off-badge">موقف</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn edit-btn">
                                    تعديل
                                </a>

                                <form action="{{ route('admin.products.destroy', $product->id) }}"
                                      method="POST"
                                      style="display:inline-block"
                                      onsubmit="return confirm('هل أنت متأكد من حذف المنتج؟')">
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
                            <td colspan="8">لا توجد منتجات حالياً</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

</div>

</body>
</html>