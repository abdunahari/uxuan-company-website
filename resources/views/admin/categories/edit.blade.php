<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل قسم | UXUAN</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset($settings['site_logo'] ?? 'assets/images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset($settings['site_logo'] ?? 'assets/images/logo.png') }}">

    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #f5f7fa; color: #0B1F3A; }
        .main { max-width: 950px; margin: auto; padding: 30px; }
        .card {
            background: white; border-radius: 26px; padding: 30px;
            box-shadow: 0 16px 45px rgba(11,31,58,0.08);
        }
        .top {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 22px;
        }
        h1 { margin: 0; }
        .back {
            background: #0B1F3A; color: white; padding: 12px 18px;
            border-radius: 14px; text-decoration: none; font-weight: 900;
        }
        .form-grid {
            display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px;
        }
        .form-group { margin-bottom: 18px; }
        .form-group.full { grid-column: 1 / -1; }
        label { display: block; font-weight: 900; margin-bottom: 8px; color: #0B1F3A; }

        input, textarea, select {
            width: 100%; border: 1px solid #dbe3ea; border-radius: 16px;
            padding: 14px; outline: none; font-size: 15px;
            background: #fff;
        }

        textarea { min-height: 120px; resize: vertical; }
        input:focus, textarea:focus, select:focus { border-color: #20B2AA; }

        .check {
            display: flex; align-items: center; gap: 10px; font-weight: 900;
        }
        .check input { width: auto; }
        .submit {
            background: #20B2AA; color: white; border: none;
            padding: 15px 26px; border-radius: 16px;
            font-weight: 900; cursor: pointer; font-size: 16px;
        }
        .error {
            background: rgba(220,38,38,0.10); color: #dc2626;
            padding: 14px; border-radius: 16px; margin-bottom: 18px; font-weight: 900;
        }
        .preview {
            width: 140px; height: 95px; border-radius: 16px;
            object-fit: cover; background: #eef2f6; margin-top: 10px;
        }
        @media(max-width: 700px) {
            .form-grid { grid-template-columns: 1fr; }
            .main { padding: 18px; }
            .top { flex-direction: column; gap: 14px; text-align: center; }
        }
    </style>
</head>
<body>

<main class="main">
    <div class="top">
        <h1>تعديل القسم</h1>
        <a href="{{ route('admin.categories') }}" class="back">رجوع</a>
    </div>

    <div class="card">

        @if($errors->any())
            <div class="error">يرجى تعبئة الحقول المطلوبة بشكل صحيح</div>
        @endif

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group full">
                    <label>القسم الأب / Parent Category</label>
                    <select name="parent_id">
                        <option value="">قسم رئيسي / Main Category</option>

                        @foreach($parentCategories as $parent)
                            <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                                {{ $parent->name_ar }} - {{ $parent->name_en }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>اسم القسم بالعربي</label>
                    <input type="text" name="name_ar" value="{{ old('name_ar', $category->name_ar) }}" required>
                </div>

                <div class="form-group">
                    <label>اسم القسم بالإنجليزي</label>
                    <input type="text" name="name_en" value="{{ old('name_en', $category->name_en) }}" required>
                </div>

                <div class="form-group">
                    <label>كود الأيقونة / النص</label>
                    <input type="text" name="icon_text" value="{{ old('icon_text', $category->icon_text) }}">
                </div>

                <div class="form-group">
                    <label>الترتيب</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}">
                </div>

                <div class="form-group full">
                    <label>الوصف بالعربي</label>
                    <textarea name="description_ar">{{ old('description_ar', $category->description_ar) }}</textarea>
                </div>

                <div class="form-group full">
                    <label>الوصف بالإنجليزي</label>
                    <textarea name="description_en">{{ old('description_en', $category->description_en) }}</textarea>
                </div>

                <div class="form-group full">
                    <label>صورة القسم</label>
                    <input type="file" name="image" accept="image/*">

                    @if($category->image)
                        <img src="{{ asset($category->image) }}" class="preview" alt="">
                    @endif
                </div>

                <div class="form-group full">
                    <label class="check">
                        <input type="checkbox" name="is_active" {{ $category->is_active ? 'checked' : '' }}>
                        مفعل
                    </label>
                </div>
            </div>

            <button type="submit" class="submit">حفظ التعديلات</button>
        </form>
    </div>
</main>

</body>
</html>