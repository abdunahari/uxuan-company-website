@extends('layouts.frontend')
@section('title', 'UXUAN Categories | أقسام ومنتجات شركة يوشوان')
@section('meta_description', 'استكشف أقسام ومنتجات UXUAN شركة يوشوان للتصدير في مجالات المواد الغذائية، مواد البناء، الإلكترونيات، المعدات، والمنسوجات.')
@section('meta_keywords', 'UXUAN categories, منتجات يوشوان, أقسام UXUAN, شركة يوشوان, منتجات الاستيراد والتصدير, import products, China products')
@section('canonical', 'https://www.uxuanco.com/categories')

@section('content')

<section class="page-hero">
    <div class="container">
        <span data-ar="الأقسام" data-en="Categories">الأقسام</span>

        <h1 data-ar="مجالات التصدير والاستيراد" data-en="Import & Export Categories">
            مجالات التصدير والاستيراد
        </h1>

        <p data-ar="استعرض أهم الأقسام التجارية التي تعمل عليها شركة UXUAN."
           data-en="Explore the main trade categories handled by UXUAN.">
            استعرض أهم الأقسام التجارية التي تعمل عليها شركة UXUAN.
        </p>
    </div>
</section>

<section class="categories-section">
    <div class="container categories-grid">

        @forelse($categories as $index => $category)

            <a href="{{ route('category.details', $category->slug) }}" class="category-card reveal">

                <div class="category-top">
                    <div class="category-number">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </div>

                    <div class="category-line"></div>
                </div>

                <div class="category-icon">
                    <span>{{ $category->icon_text ?? 'UXUAN' }}</span>
                </div>

                <h3 data-ar="{{ $category->name_ar }}" data-en="{{ $category->name_en }}">
                    {{ $category->name_ar }}
                </h3>

                <p data-ar="{{ $category->description_ar }}" data-en="{{ $category->description_en }}">
                    {{ $category->description_ar }}
                </p>

                <div class="category-footer">
                    <span data-ar="عرض المنتجات" data-en="View Products">عرض المنتجات</span>
                    <b>←</b>
                </div>

            </a>

        @empty

            <div class="empty-box">
                <h3>لا توجد أقسام حالياً</h3>
                <p>أضف أقسام من لوحة التحكم.</p>
            </div>

        @endforelse

    </div>
</section>

@endsection