@extends('layouts.frontend')

@section('title', 'Search UXUAN | البحث في منتجات وأقسام يوشوان')
@section('meta_description', 'Search UXUAN products and categories. ابحث في منتجات وأقسام شركة يوشوان للتصدير.')
@section('canonical', route('search'))

@section('content')

<section class="page-hero">
    <div class="container">
        <span data-ar="البحث" data-en="Search">البحث</span>

        <h1 data-ar="ابحث في المنتجات والأقسام" data-en="Search Products & Categories">
            ابحث في المنتجات والأقسام
        </h1>

        <p data-ar="اكتب اسم المنتج أو القسم أو رقم المنتج للعثور على ما تبحث عنه بسرعة."
           data-en="Type a product name, category, or product code to quickly find what you need.">
            اكتب اسم المنتج أو القسم أو رقم المنتج للعثور على ما تبحث عنه بسرعة.
        </p>
    </div>
</section>

<section class="search-page-section">
    <div class="container">

        <form action="{{ route('search') }}" method="GET" class="search-page-form" id="searchPageForm">

            <div class="search-type-tabs">

                <label class="{{ ($type ?? 'all') === 'all' ? 'active' : '' }}">
                    <input type="radio"
                           name="type"
                           value="all"
                           {{ ($type ?? 'all') === 'all' ? 'checked' : '' }}>
                    <span data-ar="الكل" data-en="All">الكل</span>
                </label>

                <label class="{{ ($type ?? 'all') === 'products' ? 'active' : '' }}">
                    <input type="radio"
                           name="type"
                           value="products"
                           {{ ($type ?? 'all') === 'products' ? 'checked' : '' }}>
                    <span data-ar="المنتجات" data-en="Products">المنتجات</span>
                </label>

                <label class="{{ ($type ?? 'all') === 'categories' ? 'active' : '' }}">
                    <input type="radio"
                           name="type"
                           value="categories"
                           {{ ($type ?? 'all') === 'categories' ? 'checked' : '' }}>
                    <span data-ar="الأقسام" data-en="Categories">الأقسام</span>
                </label>

            </div>

            <div class="search-input-wrap">
                <input type="text"
                       name="q"
                       id="mainSearchInput"
                       value="{{ $query }}"
                       autocomplete="off"
                       placeholder="ابحث عن منتج أو قسم..."
                       data-ar-placeholder="ابحث عن منتج أو قسم..."
                       data-en-placeholder="Search for a product or category...">

                <button type="submit" data-ar="بحث" data-en="Search">بحث</button>

                <div class="search-suggestions-box" id="searchSuggestionsBox"></div>
            </div>
        </form>

        @if($query)
            <div class="search-result-title">
                <h2>
                    <span data-ar="نتائج البحث عن:" data-en="Search results for:">نتائج البحث عن:</span>
                    <strong>{{ $query }}</strong>
                </h2>
            </div>

            @if($categories->count() > 0)
                <div class="section-head search-head">
                    <span data-ar="الأقسام والفروع" data-en="Categories & Branches">الأقسام والفروع</span>
                    <h2 data-ar="أقسام وفروع مطابقة للبحث" data-en="Matching Categories & Branches">
                        أقسام وفروع مطابقة للبحث
                    </h2>
                </div>

                <div class="categories-grid search-grid">
                    @foreach($categories as $category)

                        @php
                            $level = $category->level();

                            if ($level === 0) {
                                $typeAr = 'قسم رئيسي';
                                $typeEn = 'Main Category';
                            } elseif ($level === 1) {
                                $typeAr = 'فرع';
                                $typeEn = 'Subcategory';
                            } else {
                                $typeAr = 'فرع نهائي';
                                $typeEn = 'Leaf Category';
                            }
                        @endphp

                        <a href="{{ route('category.details', $category->slug) }}" class="category-card reveal">
                            <div class="category-icon">
                                <span>{{ $category->icon_text ?? 'UXUAN' }}</span>
                            </div>

                            <h3 data-ar="{{ $category->name_ar }}" data-en="{{ $category->name_en }}">
                                {{ $category->name_ar }}
                            </h3>

                            <div class="search-category-path"
                                 data-ar="{{ $typeAr }} - {{ $category->fullPathAr() }}"
                                 data-en="{{ $typeEn }} - {{ $category->fullPathEn() }}">
                                {{ $typeAr }} - {{ $category->fullPathAr() }}
                            </div>

                            <p data-ar="{{ $category->description_ar }}" data-en="{{ $category->description_en }}">
                                {{ $category->description_ar }}
                            </p>

                            <div class="category-footer">
                                <span data-ar="عرض القسم" data-en="View Category">عرض القسم</span>
                                <b>←</b>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            @if($products->count() > 0)
                <div class="section-head search-head">
                    <span data-ar="المنتجات" data-en="Products">المنتجات</span>
                    <h2 data-ar="منتجات مطابقة للبحث" data-en="Matching Products">منتجات مطابقة للبحث</h2>
                </div>

                <div class="products-grid search-grid">
                    @foreach($products as $product)
                        <div class="product-card reveal">

                            <div class="product-image">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name_en }} - UXUAN Export Company">
                                @else
                                    <span>{{ $product->name_en }}</span>
                                @endif
                            </div>

                            <div class="product-content">
                                <div class="product-tag"
                                     data-ar="{{ $product->category->fullPathAr() ?? '' }}"
                                     data-en="{{ $product->category->fullPathEn() ?? '' }}">
                                    {{ $product->category->fullPathAr() ?? '' }}
                                </div>

                                <h3 data-ar="{{ $product->name_ar }}" data-en="{{ $product->name_en }}">
                                    {{ $product->name_ar }}
                                </h3>

                                @if($product->product_code)
                                    <small class="product-search-code">
                                        {{ $product->product_code }}
                                    </small>
                                @endif

                                <p data-ar="{{ $product->description_ar }}" data-en="{{ $product->description_en }}">
                                    {{ $product->description_ar }}
                                </p>

                                <div class="product-actions">
                                    <a href="{{ route('product.details', $product->slug) }}"
                                       data-ar="عرض التفاصيل"
                                       data-en="View Details">
                                        عرض التفاصيل
                                    </a>

                                    <a href="{{ route('contact') }}"
                                       data-ar="طلب عرض سعر"
                                       data-en="Get Quote">
                                        طلب عرض سعر
                                    </a>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif

            @if($products->count() == 0 && $categories->count() == 0)
                <div class="empty-search-box">
                    <h3 data-ar="لا توجد نتائج" data-en="No Results">لا توجد نتائج</h3>
                    <p data-ar="جرّب البحث باسم منتج أو قسم آخر."
                       data-en="Try searching with another product or category name.">
                        جرّب البحث باسم منتج أو قسم آخر.
                    </p>
                </div>
            @endif
        @endif

    </div>
</section>

@endsection