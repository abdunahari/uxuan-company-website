<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل منتج | UXUAN</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset($settings['site_logo'] ?? 'assets/images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset($settings['site_logo'] ?? 'assets/images/logo.png') }}">

    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #f5f7fa; color: #0B1F3A; }
        .main { max-width: 980px; margin: auto; padding: 30px; }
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
            padding: 14px; outline: none; font-size: 15px; background: white;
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
            width: 150px; height: 105px; border-radius: 16px;
            object-fit: cover; background: #eef2f6; margin-top: 10px;
        }
        .hint {
            margin-top: 8px;
            color: #66758a;
            font-size: 13px;
            font-weight: 700;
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
        <h1>تعديل المنتج</h1>
        <a href="{{ route('admin.products') }}" class="back">رجوع</a>
    </div>

    <div class="card">

        @if($errors->any())
            <div class="error">يرجى تعبئة الحقول المطلوبة بشكل صحيح</div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label>القسم الرئيسي</label>
                    <select id="mainCategory">
                        <option value="">اختر القسم الرئيسي</option>

                        @foreach($categoryTree as $main)
                            <option value="{{ $main->id }}" {{ $currentMainId == $main->id ? 'selected' : '' }}>
                                {{ $main->name_ar }} - {{ $main->name_en }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>الفرع</label>
                    <select id="subCategory">
                        <option value="">اختر الفرع</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>فرع الفرع / التصنيف النهائي</label>
                    <select id="leafCategory">
                        <option value="">اختر فرع الفرع</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>الماركة / Brand</label>
                    <select id="brandCategory">
                        <option value="">اختر الماركة</option>
                    </select>
                </div>

                <div class="form-group full">
                    <input type="hidden" name="category_id" id="categoryId" value="{{ old('category_id', $product->category_id) }}" required>

                    <div class="hint">
                        يتم حفظ المنتج داخل آخر اختيار تقوم بتحديده. إذا اخترت الماركة سيتم حفظ المنتج داخل الماركة.
                    </div>
                </div>

                <div class="form-group">
                    <label>اسم المنتج بالعربي</label>
                    <input type="text" name="name_ar" value="{{ old('name_ar', $product->name_ar) }}" required>
                </div>

                <div class="form-group">
                    <label>اسم المنتج بالإنجليزي</label>
                    <input type="text" name="name_en" value="{{ old('name_en', $product->name_en) }}" required>
                </div>

                <div class="form-group">
                    <label>رقم المنتج / Product Code</label>
                    <input type="text"
                           name="product_code"
                           value="{{ old('product_code', $product->product_code) }}"
                           placeholder="مثال: UX-FOOD-001">
                </div>

                <div class="form-group full">
                    <label>الوصف بالعربي</label>
                    <textarea name="description_ar">{{ old('description_ar', $product->description_ar) }}</textarea>
                </div>

                <div class="form-group full">
                    <label>الوصف بالإنجليزي</label>
                    <textarea name="description_en">{{ old('description_en', $product->description_en) }}</textarea>
                </div>

                <div class="form-group">
                    <label>مميزات المنتج بالعربي</label>
                    <textarea name="features_ar"
                              rows="5"
                              placeholder="اكتب كل ميزة في سطر">{{ old('features_ar', $product->features_ar) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Product Features English</label>
                    <textarea name="features_en"
                              rows="5"
                              placeholder="Write each feature on a new line">{{ old('features_en', $product->features_en) }}</textarea>
                </div>

                <div class="form-group">
                    <label>الحالة بالعربي</label>
                    <input type="text" name="status_ar" value="{{ old('status_ar', $product->status_ar) }}">
                </div>

                <div class="form-group">
                    <label>الحالة بالإنجليزي</label>
                    <input type="text" name="status_en" value="{{ old('status_en', $product->status_en) }}">
                </div>

                <div class="form-group">
                    <label>نوع التعامل بالعربي</label>
                    <input type="text" name="trade_type_ar" value="{{ old('trade_type_ar', $product->trade_type_ar) }}">
                </div>

                <div class="form-group">
                    <label>Trade Type English</label>
                    <input type="text" name="trade_type_en" value="{{ old('trade_type_en', $product->trade_type_en) }}">
                </div>

                <div class="form-group">
                    <label>الكميات بالعربي</label>
                    <input type="text" name="quantity_ar" value="{{ old('quantity_ar', $product->quantity_ar) }}">
                </div>

                <div class="form-group">
                    <label>Quantities English</label>
                    <input type="text" name="quantity_en" value="{{ old('quantity_en', $product->quantity_en) }}">
                </div>

                <div class="form-group">
                    <label>الترتيب</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order) }}">
                </div>

                <div class="form-group">
                    <label>صورة المنتج</label>
                    <input type="file" name="image" accept="image/*">

                    @if($product->image)
                        <img src="{{ asset($product->image) }}" class="preview" alt="">
                    @endif
                </div>

                <div class="form-group full">
                    <label class="check">
                        <input type="checkbox" name="is_active" {{ $product->is_active ? 'checked' : '' }}>
                        مفعل
                    </label>
                </div>
            </div>

            <button type="submit" class="submit">حفظ التعديلات</button>
        </form>
    </div>
</main>

<script>
    const categoryTree = @json($categoryTree);

    const currentMainId = "{{ $currentMainId }}";
    const currentSubId = "{{ $currentSubId }}";
    const currentLeafId = "{{ $currentLeafId }}";
    const currentCategoryId = "{{ old('category_id', $product->category_id) }}";

    const mainCategory = document.getElementById('mainCategory');
    const subCategory = document.getElementById('subCategory');
    const leafCategory = document.getElementById('leafCategory');
    const brandCategory = document.getElementById('brandCategory');
    const categoryId = document.getElementById('categoryId');

    function getChildren(item) {
        return item.children_recursive || item.childrenRecursive || [];
    }

    function resetSelect(select, placeholder) {
        select.innerHTML = `<option value="">${placeholder}</option>`;
    }

    function fillSelect(select, items, placeholder, selectedId = null) {
        resetSelect(select, placeholder);

        items.forEach(item => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = `${item.name_ar} - ${item.name_en}`;

            if (selectedId && item.id == selectedId) {
                option.selected = true;
            }

            select.appendChild(option);
        });
    }

    function loadSubCategories(selectedSubId = null, selectedLeafId = null, selectedBrandId = null) {
        const selectedMain = categoryTree.find(item => item.id == mainCategory.value);

        resetSelect(subCategory, 'اختر الفرع');
        resetSelect(leafCategory, 'اختر فرع الفرع');
        resetSelect(brandCategory, 'اختر الماركة');

        categoryId.value = mainCategory.value || '';

        if (selectedMain && getChildren(selectedMain).length > 0) {
            fillSelect(subCategory, getChildren(selectedMain), 'اختر الفرع', selectedSubId);
        }

        if (selectedSubId) {
            loadLeafCategories(selectedLeafId, selectedBrandId);
        }
    }

    function loadLeafCategories(selectedLeafId = null, selectedBrandId = null) {
        const selectedMain = categoryTree.find(item => item.id == mainCategory.value);

        resetSelect(leafCategory, 'اختر فرع الفرع');
        resetSelect(brandCategory, 'اختر الماركة');

        categoryId.value = subCategory.value || mainCategory.value || '';

        if (!selectedMain) return;

        const selectedSub = getChildren(selectedMain).find(item => item.id == subCategory.value);

        if (selectedSub && getChildren(selectedSub).length > 0) {
            fillSelect(leafCategory, getChildren(selectedSub), 'اختر فرع الفرع', selectedLeafId);
        }

        if (selectedLeafId) {
            categoryId.value = selectedLeafId;
            loadBrandCategories(selectedBrandId);
        }
    }

    function loadBrandCategories(selectedBrandId = null) {
        const selectedMain = categoryTree.find(item => item.id == mainCategory.value);

        resetSelect(brandCategory, 'اختر الماركة');

        categoryId.value = leafCategory.value || subCategory.value || mainCategory.value || '';

        if (!selectedMain) return;

        const selectedSub = getChildren(selectedMain).find(item => item.id == subCategory.value);
        if (!selectedSub) return;

        const selectedLeaf = getChildren(selectedSub).find(item => item.id == leafCategory.value);
        if (!selectedLeaf) return;

        if (selectedLeaf && getChildren(selectedLeaf).length > 0) {
            fillSelect(brandCategory, getChildren(selectedLeaf), 'اختر الماركة', selectedBrandId);
        }

        if (selectedBrandId) {
            categoryId.value = selectedBrandId;
        }
    }

    mainCategory.addEventListener('change', function () {
        loadSubCategories();
    });

    subCategory.addEventListener('change', function () {
        loadLeafCategories();
    });

    leafCategory.addEventListener('change', function () {
        loadBrandCategories();
    });

    brandCategory.addEventListener('change', function () {
        categoryId.value = this.value || leafCategory.value || subCategory.value || mainCategory.value || '';
    });

    if (currentMainId) {
        mainCategory.value = currentMainId;
        loadSubCategories(currentSubId, currentLeafId, currentCategoryId);
    }
</script>

</body>
</html>