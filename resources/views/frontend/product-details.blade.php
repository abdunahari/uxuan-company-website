@extends('layouts.frontend')

@section('title', $product->name_en . ' | UXUAN Product')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($product->description_en ?? $product->description_ar), 155))
@section('canonical', route('product.details', $product->slug))

@section('content')

<section class="page-hero">
    <div class="container">
        <span data-ar="تفاصيل المنتج" data-en="Product Details">تفاصيل المنتج</span>

        <h1 data-ar="{{ $product->name_ar }}" data-en="{{ $product->name_en }}">
            {{ $product->name_ar }}
        </h1>

        <p data-ar="{{ $product->category->name_ar ?? '' }}" data-en="{{ $product->category->name_en ?? '' }}">
            {{ $product->category->name_ar ?? '' }}
        </p>
    </div>
</section>

<section class="product-detail-section">
    <div class="container product-detail-grid">

        <div class="product-detail-image reveal">
            <div class="product-image-placeholder">
                @if($product->image)
                    <img src="{{ asset($product->image) }}"
                         alt="{{ $product->name_en }} - UXUAN Export Company">
                @else
                    <span>{{ $product->name_en }}</span>
                @endif
            </div>
        </div>

        <div class="product-detail-content reveal">

            <span class="product-detail-tag"
                  data-ar="{{ $product->category->name_ar ?? '' }}"
                  data-en="{{ $product->category->name_en ?? '' }}">
                {{ $product->category->name_ar ?? '' }}
            </span>

            <h2 data-ar="{{ $product->name_ar }}" data-en="{{ $product->name_en }}">
                {{ $product->name_ar }}
            </h2>

            @if($product->description_ar || $product->description_en)
                <div class="product-description-box">
                    <h3 data-ar="وصف المنتج" data-en="Product Description">وصف المنتج</h3>

                    <p data-ar="{{ $product->description_ar }}"
                       data-en="{{ $product->description_en }}">
                        {{ $product->description_ar }}
                    </p>
                </div>
            @endif

            <div class="product-specs">

                @if($product->product_code)
                    <div class="spec-box">
                        <strong data-ar="رقم المنتج" data-en="Product Code">رقم المنتج</strong>
                        <span>{{ $product->product_code }}</span>
                    </div>
                @endif

                <div class="spec-box">
                    <strong data-ar="اسم المنتج" data-en="Product Name">اسم المنتج</strong>
                    <span data-ar="{{ $product->name_ar }}" data-en="{{ $product->name_en }}">
                        {{ $product->name_ar }}
                    </span>
                </div>

                <div class="spec-box">
                    <strong data-ar="القسم" data-en="Category">القسم</strong>
                    <span data-ar="{{ $product->category->name_ar ?? '' }}"
                          data-en="{{ $product->category->name_en ?? '' }}">
                        {{ $product->category->name_ar ?? '' }}
                    </span>
                </div>

                <div class="spec-box">
                    <strong data-ar="الحالة" data-en="Status">الحالة</strong>
                    <span data-ar="{{ $product->status_ar }}" data-en="{{ $product->status_en }}">
                        {{ $product->status_ar }}
                    </span>
                </div>

                <div class="spec-box">
                    <strong data-ar="نوع التعامل" data-en="Trade Type">نوع التعامل</strong>
                    <span data-ar="{{ $product->trade_type_ar }}" data-en="{{ $product->trade_type_en }}">
                        {{ $product->trade_type_ar }}
                    </span>
                </div>

                <div class="spec-box">
                    <strong data-ar="الكميات" data-en="Quantities">الكميات</strong>
                    <span data-ar="{{ $product->quantity_ar }}" data-en="{{ $product->quantity_en }}">
                        {{ $product->quantity_ar }}
                    </span>
                </div>

            </div>

            @php
                $featuresAr = collect(preg_split("/\r\n|\n|\r/", $product->features_ar ?? ''))->filter(fn($item) => trim($item) !== '')->values();
                $featuresEn = collect(preg_split("/\r\n|\n|\r/", $product->features_en ?? ''))->filter(fn($item) => trim($item) !== '')->values();
            @endphp

            @if($featuresAr->count() > 0 || $featuresEn->count() > 0)
                <div class="product-features-box">
                    <h3 data-ar="مميزات المنتج" data-en="Product Features">مميزات المنتج</h3>

                    <ul>
                        @foreach($featuresAr as $index => $feature)
                            <li data-ar="{{ trim($feature) }}"
                                data-en="{{ trim($featuresEn[$index] ?? $feature) }}">
                                {{ trim($feature) }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="detail-actions">
                <a href="{{ route('contact') }}" class="primary-btn" data-ar="اطلب عرض سعر" data-en="Request Quote">
                    اطلب عرض سعر
                </a>

                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['company_whatsapp'] ?? $settings['company_phone'] ?? '') }}?text={{ urlencode('Hello UXUAN, I am interested in product: ' . $product->name_en . ' - Code: ' . ($product->product_code ?? 'N/A')) }}"
                   target="_blank"
                   class="whatsapp-btn"
                   data-ar="تواصل واتساب"
                   data-en="WhatsApp">
                    تواصل واتساب
                </a>
            </div>
        </div>

    </div>
</section>

@if($relatedProducts->count() > 0)
<section class="products-section">
    <div class="container section-head reveal">
        <span data-ar="منتجات ذات صلة" data-en="Related Products">منتجات ذات صلة</span>

        <h2 data-ar="منتجات أخرى من نفس القسم" data-en="Other Products From Same Category">
            منتجات أخرى من نفس القسم
        </h2>
    </div>

    <div class="container products-grid">

        @foreach($relatedProducts as $related)
            <div class="product-card reveal">

                <div class="product-image">
                    @if($related->image)
                        <img src="{{ asset($related->image) }}" alt="{{ $related->name_en }} - UXUAN Export Company">
                    @else
                        <span>{{ $related->name_en }}</span>
                    @endif
                </div>

                <div class="product-content">
                    <div class="product-tag"
                         data-ar="{{ $related->category->name_ar ?? '' }}"
                         data-en="{{ $related->category->name_en ?? '' }}">
                        {{ $related->category->name_ar ?? '' }}
                    </div>

                    <h3 data-ar="{{ $related->name_ar }}" data-en="{{ $related->name_en }}">
                        {{ $related->name_ar }}
                    </h3>

                    <p data-ar="{{ $related->description_ar }}" data-en="{{ $related->description_en }}">
                        {{ $related->description_ar }}
                    </p>

                    <div class="product-actions">
                        <a href="{{ route('product.details', $related->slug) }}"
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
</section>
@endif

@endsection