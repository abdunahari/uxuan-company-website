@extends('layouts.frontend')

@section('content')

<section class="page-hero">
    <div class="container">
        <span data-ar="تفاصيل القسم" data-en="Category Details">تفاصيل القسم</span>

        <h1 data-ar="{{ $category->name_ar }}" data-en="{{ $category->name_en }}">
            {{ $category->name_ar }}
        </h1>

        <p data-ar="{{ $category->description_ar }}" data-en="{{ $category->description_en }}">
            {{ $category->description_ar }}
        </p>
    </div>
</section>

<section class="category-info-section">
    <div class="container">
        <div class="category-info-box reveal">
            <div>
                <span data-ar="القسم" data-en="Category">القسم</span>

                <h2 data-ar="{{ $category->name_ar }}" data-en="{{ $category->name_en }}">
                    {{ $category->name_ar }}
                </h2>

                <p data-ar="{{ $category->description_ar }}" data-en="{{ $category->description_en }}">
                    {{ $category->description_ar }}
                </p>
            </div>

            <a href="{{ route('contact') }}" class="primary-btn" data-ar="اطلب عرض سعر" data-en="Request a Quote">
                اطلب عرض سعر
            </a>
        </div>
    </div>
</section>


@if(isset($subCategories) && $subCategories->count())

<section class="category-sub-section">
    <div class="container section-head reveal">
        <span data-ar="الفروع" data-en="Subcategories">الفروع</span>

        <h2 data-ar="فروع {{ $category->name_ar }}" data-en="{{ $category->name_en }} Subcategories">
            فروع {{ $category->name_ar }}
        </h2>
    </div>

    <div class="container subcategories-grid">

        @foreach($subCategories as $subCategory)

            @php
                $subIds = [$subCategory->id];

                foreach($subCategory->childrenRecursive as $leaf) {
                    $subIds[] = $leaf->id;
                }

                $subProducts = $products->whereIn('category_id', $subIds);
            @endphp

            <div class="subcategory-card reveal">

                <div class="subcategory-header">
                    <div>
                        <span data-ar="فرع" data-en="Subcategory">فرع</span>

                        <h3 data-ar="{{ $subCategory->name_ar }}" data-en="{{ $subCategory->name_en }}">
                            {{ $subCategory->name_ar }}
                        </h3>
                    </div>

                    <a href="{{ route('category.details', $subCategory->slug) }}"
                       data-ar="عرض الفرع"
                       data-en="View Branch">
                        عرض الفرع
                    </a>
                </div>

                @if($subCategory->childrenRecursive->count())
                    <div class="leaf-list">
                        @foreach($subCategory->childrenRecursive as $leaf)
                            <a href="{{ route('category.details', $leaf->slug) }}"
                               data-ar="{{ $leaf->name_ar }}"
                               data-en="{{ $leaf->name_en }}">
                                {{ $leaf->name_ar }}
                            </a>
                        @endforeach
                    </div>
                @endif

                @if($subProducts->count())
                    <div class="mini-products">
                        @foreach($subProducts->take(4) as $product)
                            <a href="{{ route('product.details', $product->slug) }}" class="mini-product">

                                <div class="mini-product-img">
                                    @if($product->image)
                                        <img src="{{ asset($product->image) }}" alt="{{ $product->name_en }}">
                                    @else
                                        <span>{{ mb_substr($product->name_en, 0, 1) }}</span>
                                    @endif
                                </div>

                                <div>
                                    <strong data-ar="{{ $product->name_ar }}" data-en="{{ $product->name_en }}">
                                        {{ $product->name_ar }}
                                    </strong>

                                    @if($product->product_code)
                                        <small>{{ $product->product_code }}</small>
                                    @endif
                                </div>

                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="no-mini-products"
                       data-ar="لا توجد منتجات حالياً داخل هذا الفرع"
                       data-en="No products currently in this branch">
                        لا توجد منتجات حالياً داخل هذا الفرع
                    </p>
                @endif

            </div>

        @endforeach

    </div>
</section>

@else

<section class="products-section">
    <div class="container section-head reveal">
        <span data-ar="المنتجات" data-en="Products">المنتجات</span>

        <h2 data-ar="منتجات {{ $category->name_ar }}" data-en="{{ $category->name_en }} Products">
            منتجات {{ $category->name_ar }}
        </h2>
    </div>

    <div class="container products-grid">

        @forelse($products as $product)
            <div class="product-card reveal">

                <div class="product-image">
                    @if($product->image)
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name_en }}">
                    @else
                        <span>{{ $product->name_en }}</span>
                    @endif
                </div>

                <div class="product-content">
                    <div class="product-tag"
                         data-ar="{{ $category->name_ar }}"
                         data-en="{{ $category->name_en }}">
                        {{ $category->name_ar }}
                    </div>

                    <h3 data-ar="{{ $product->name_ar }}" data-en="{{ $product->name_en }}">
                        {{ $product->name_ar }}
                    </h3>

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
        @empty
            <div class="empty-box">
                <h3 data-ar="لا توجد منتجات حالياً" data-en="No products available currently">
                    لا توجد منتجات حالياً
                </h3>

                <p data-ar="سيتم إضافة المنتجات قريباً." data-en="Products will be added soon.">
                    سيتم إضافة المنتجات قريباً.
                </p>
            </div>
        @endforelse

    </div>
</section>

@endif

@endsection