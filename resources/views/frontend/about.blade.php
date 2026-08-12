@extends('layouts.frontend')
@section('title', 'About UXUAN | من نحن | شركة يوشوان للتصدير')
@section('meta_description', 'تعرف على UXUAN شركة يوشوان للتصدير، شريك تجاري موثوق في الاستيراد والتصدير والتوريد من الصين والأسواق العالمية.')
@section('meta_keywords', 'About UXUAN, من نحن UXUAN, شركة يوشوان, يوشوان للتصدير, UXUAN Export Company, China market expertise, الاستيراد من الصين')
@section('canonical', 'https://www.uxuanco.com/about')

@section('content')
<section class="page-hero">
    <div class="container reveal">
        <span data-ar="من نحن" data-en="About UXUAN">من نحن</span>

        <h1 data-ar="شركة UXUAN للتصدير" data-en="UXUAN Export Company">
            شركة UXUAN للتصدير
        </h1>

        <p data-ar="شركة متخصصة في الاستيراد والتصدير وتقديم حلول تجارية تساعد العملاء على الوصول إلى المنتجات والأسواق المناسبة بثقة واحترافية."
           data-en="A company specialized in import, export, and trade solutions that help clients reach suitable products and markets with trust and professionalism.">
            شركة متخصصة في الاستيراد والتصدير وتقديم حلول تجارية تساعد العملاء على الوصول إلى المنتجات والأسواق المناسبة بثقة واحترافية.
        </p>
    </div>
</section>

<section class="about-section">
    <div class="container about-grid">

        <div class="about-content reveal">
            <span data-ar="قصتنا" data-en="Our Story">قصتنا</span>

            <h2 data-ar="نربط الأسواق ونبني الثقة" data-en="Connecting Markets, Building Trust">
                نربط الأسواق ونبني الثقة
            </h2>

            <p data-ar="تعمل UXUAN على تقديم حلول تجارية متكاملة في مجال الاستيراد والتصدير، من خلال ربط العملاء بالموردين والمنتجات المناسبة، ومساعدة الشركات على الوصول إلى فرص تجارية أفضل."
               data-en="UXUAN provides integrated trade solutions in import and export by connecting clients with suitable suppliers and products, helping companies reach better business opportunities.">
                تعمل UXUAN على تقديم حلول تجارية متكاملة في مجال الاستيراد والتصدير، من خلال ربط العملاء بالموردين والمنتجات المناسبة، ومساعدة الشركات على الوصول إلى فرص تجارية أفضل.
            </p>

            <p data-ar="نعتمد على الوضوح، سرعة التواصل، جودة الاختيار، والمتابعة المستمرة لضمان تجربة تجارية أكثر احترافية وسهولة."
               data-en="We focus on clarity, fast communication, quality selection, and continuous follow-up to ensure a more professional and smooth trade experience.">
                نعتمد على الوضوح، سرعة التواصل، جودة الاختيار، والمتابعة المستمرة لضمان تجربة تجارية أكثر احترافية وسهولة.
            </p>

            <a href="{{ route('contact') }}" class="primary-btn" data-ar="تواصل معنا" data-en="Contact Us">
                تواصل معنا
            </a>
        </div>

        <div class="about-visual reveal">
            <div class="about-card-main">
                <img src="{{ asset('assets/images/logo.png') }}" alt="UXUAN Logo">
            </div>

            <div class="about-mini-card card-a">
                <strong>Global</strong>
                <span>Trade</span>
            </div>

            <div class="about-mini-card card-b">
                <strong>Trusted</strong>
                <span>Supply</span>
            </div>
        </div>

    </div>
</section>

<section class="mission-section">
    <div class="container mission-grid">

        <div class="mission-card reveal">
            <div class="mission-number">01</div>
            <h3 data-ar="رؤيتنا" data-en="Our Vision">رؤيتنا</h3>
            <p data-ar="أن تكون UXUAN شريكاً تجارياً موثوقاً يربط الأسواق والمنتجات بطريقة احترافية وفعالة."
               data-en="To be a trusted trade partner that connects markets and products professionally and efficiently.">
                أن تكون UXUAN شريكاً تجارياً موثوقاً يربط الأسواق والمنتجات بطريقة احترافية وفعالة.
            </p>
        </div>

        <div class="mission-card reveal">
            <div class="mission-number">02</div>
            <h3 data-ar="رسالتنا" data-en="Our Mission">رسالتنا</h3>
            <p data-ar="تقديم حلول استيراد وتصدير وتوريد تساعد العملاء على الوصول إلى منتجات مناسبة وفرص تجارية أفضل."
               data-en="To provide import, export, and supply solutions that help clients reach suitable products and better trade opportunities.">
                تقديم حلول استيراد وتصدير وتوريد تساعد العملاء على الوصول إلى منتجات مناسبة وفرص تجارية أفضل.
            </p>
        </div>

        <div class="mission-card reveal">
            <div class="mission-number">03</div>
            <h3 data-ar="قيمنا" data-en="Our Values">قيمنا</h3>
            <p data-ar="الثقة، الجودة، الوضوح، سرعة التواصل، والالتزام في جميع التعاملات التجارية."
               data-en="Trust, quality, clarity, fast communication, and commitment in all trade dealings.">
                الثقة، الجودة، الوضوح، سرعة التواصل، والالتزام في جميع التعاملات التجارية.
            </p>
        </div>

    </div>
</section>

<section class="why-section">
    <div class="container why-box reveal">

        <div>
            <span data-ar="لماذا نحن؟" data-en="Why Choose Us?">لماذا نحن؟</span>
            <h2 data-ar="نقدم تجربة تجارية أكثر وضوحاً وسهولة" data-en="We Provide a Clearer and Easier Trade Experience">
                نقدم تجربة تجارية أكثر وضوحاً وسهولة
            </h2>
        </div>

        <div class="why-list">
            <div>
                <b>✓</b>
                <span data-ar="حلول تجارية مرنة" data-en="Flexible trade solutions">حلول تجارية مرنة</span>
            </div>

            <div>
                <b>✓</b>
                <span data-ar="إدارة أقسام ومنتجات بسهولة" data-en="Easy category and product management">إدارة أقسام ومنتجات بسهولة</span>
            </div>

            <div>
                <b>✓</b>
                <span data-ar="قابل للتطوير إلى متجر إلكتروني" data-en="Expandable to e-commerce">قابل للتطوير إلى متجر إلكتروني</span>
            </div>

            <div>
                <b>✓</b>
                <span data-ar="تصميم يعكس قوة الشركة" data-en="Design that reflects company strength">تصميم يعكس قوة الشركة</span>
            </div>
        </div>

    </div>
</section>

@endsection