<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إعدادات الموقع | UXUAN</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset($settings['site_logo'] ?? 'assets/images/logo.png') }}">
<link rel="shortcut icon" type="image/png" href="{{ asset($settings['site_logo'] ?? 'assets/images/logo.png') }}">

    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }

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

        .settings-card {
            background: white;
            border-radius: 24px;
            padding: 26px;
            box-shadow: 0 16px 45px rgba(11,31,58,0.08);
            margin-bottom: 24px;
        }

        .settings-card h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #0B1F3A;
            border-bottom: 1px solid #e5eaf0;
            padding-bottom: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-weight: 900;
            margin-bottom: 8px;
            color: #0B1F3A;
        }

        input,
        textarea {
            width: 100%;
            border: 1px solid #dbe3ea;
            border-radius: 16px;
            padding: 14px;
            outline: none;
            font-size: 15px;
            background: white;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
            line-height: 1.8;
        }

        input:focus,
        textarea:focus {
            border-color: #20B2AA;
        }

        .preview {
            width: 170px;
            height: 100px;
            object-fit: contain;
            background: #f5f7fa;
            border-radius: 16px;
            border: 1px solid #e5eaf0;
            padding: 8px;
            margin-top: 10px;
            display: block;
        }

        .submit-box {
            position: sticky;
            bottom: 0;
            background: rgba(245,247,250,0.94);
            backdrop-filter: blur(10px);
            padding: 18px 0;
            z-index: 10;
        }

        .submit {
            background: #20B2AA;
            color: white;
            border: none;
            padding: 16px 30px;
            border-radius: 18px;
            font-weight: 900;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 16px 35px rgba(32,178,170,0.22);
        }

        .success {
            background: rgba(32,178,170,0.12);
            color: #20B2AA;
            padding: 14px 18px;
            border-radius: 16px;
            margin-bottom: 18px;
            font-weight: 900;
        }

        .group-name {
            display: inline-block;
            background: rgba(32,178,170,0.12);
            color: #20B2AA;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 900;
            margin-bottom: 14px;
        }

        @media (max-width: 900px) {
            .admin-layout {
                grid-template-columns: 1fr;
            }

            .topbar {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .main {
                padding: 18px;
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
        <a href="{{ route('admin.messages') }}">رسائل التواصل</a>
        <a href="{{ route('admin.settings') }}" class="active">الإعدادات</a>
        <a href="{{ route('home') }}" target="_blank">عرض الموقع</a>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">تسجيل الخروج</button>
        </form>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>
                <h1>إعدادات الموقع</h1>
                <p>تعديل الشعار، بيانات التواصل، روابط السوشيال، ونصوص الموقع</p>
            </div>
        </div>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @foreach($settings as $group => $groupSettings)
                <div class="settings-card">
                    <span class="group-name">
                        @if($group == 'general')
                            الإعدادات العامة
                        @elseif($group == 'contact')
                            بيانات التواصل
                        @elseif($group == 'social')
                            روابط التواصل الاجتماعي
                        @elseif($group == 'footer')
                            الفوتر
                        @elseif($group == 'home')
                            الصفحة الرئيسية
                        @else
                            {{ $group }}
                        @endif
                    </span>

                    <h2>
                        @if($group == 'general')
                            General Settings
                        @elseif($group == 'contact')
                            Contact Information
                        @elseif($group == 'social')
                            Social Media Links
                        @elseif($group == 'footer')
                            Footer Settings
                        @elseif($group == 'home')
                            Home Settings
                        @else
                            {{ ucfirst($group) }}
                        @endif
                    </h2>

                    <div class="form-grid">
                        @foreach($groupSettings as $setting)
                            <div class="form-group {{ $setting->type == 'textarea' ? 'full' : '' }}">
                                <label>
                                    {{ $setting->label_ar ?? $setting->key }}
                                </label>

                                @if($setting->type == 'textarea')
                                    <textarea name="{{ $setting->key }}">{{ old($setting->key, $setting->value) }}</textarea>

                                @elseif($setting->type == 'image')
                                    <input type="file" name="{{ $setting->key }}" accept="image/*">

                                    @if($setting->value)
                                        <img src="{{ asset($setting->value) }}" class="preview" alt="">
                                    @endif

                                @else
                                    <input
                                        type="{{ $setting->type == 'email' ? 'email' : ($setting->type == 'url' ? 'url' : 'text') }}"
                                        name="{{ $setting->key }}"
                                        value="{{ old($setting->key, $setting->value) }}"
                                    >
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="submit-box">
                <button type="submit" class="submit">حفظ الإعدادات</button>
            </div>
        </form>
    </main>

</div>

</body>
</html>