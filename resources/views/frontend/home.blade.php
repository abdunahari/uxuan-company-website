@extends('layouts.frontend')
@section('title', 'UXUAN | شركة يوشوان للتصدير | UXUAN Export Company')
@section('meta_description', 'UXUAN - شركة يوشوان للتصدير، شركة متخصصة في الاستيراد والتصدير والتوريد من الصين والأسواق العالمية، وربط العملاء بالموردين والمصانع الموثوقة.')
@section('meta_keywords', 'UXUAN, uxuan, شركة يوشوان, يوشوان, شركة يوشوان للتصدير, يوشوان للتصدير, UXUAN Export Company, Uxuan Export, الاستيراد والتصدير, التوريد من الصين, import export, China sourcing')
@section('canonical', 'https://www.uxuanco.com/')

@section('content')

<section class="lux-hero">
    <div class="lux-hero-bg">
        <span class="orb orb-one"></span>
        <span class="orb orb-two"></span>
        <span class="trade-line line-one"></span>
        <span class="trade-line line-two"></span>
    </div>

    <div class="container lux-hero-content">

        <div class="lux-hero-text reveal">
            <span class="lux-kicker" data-ar="IMPORT & EXPORT" data-en="IMPORT & EXPORT">
                IMPORT & EXPORT
            </span>

            <h1>
                <span data-ar="UXUAN Export Company" data-en="UXUAN Export Company">
                    UXUAN Export Company
                </span>
                <strong data-ar="مفتاحكم الموثوق لأسواق الصين والعالم" data-en="Your Trusted Gateway to China and Global Markets">
    مفتاحكم الموثوق لأسواق الصين والعالم
</strong>
            </h1>

            <p data-ar="خبرة ميدانية في السوق الصيني، لغة، اقتصاد، وزيارات مصانع، لضمان جودتكم وربحيتكم في التجارة الدولية."
   data-en="Field experience in the Chinese market, language, trade knowledge, and factory visits to ensure your quality and profitability in international trade.">
    خبرة ميدانية في السوق الصيني، لغة، اقتصاد، وزيارات مصانع، لضمان جودتكم وربحيتكم في التجارة الدولية.
</p>

            <div class="lux-hero-actions">
    <a href="{{ route('contact') }}" class="primary-btn" data-ar="اطلب عرض سعر الآن" data-en="Request a Quote Now">
        اطلب عرض سعر الآن
    </a>

    <a href="{{ route('contact') }}" class="hero-explore">
        <span data-ar="تواصل مع خبيرنا في الصين" data-en="Talk to Our China Expert">
            تواصل مع خبيرنا في الصين
        </span>
        <b>↓</b>
    </a>
</div>
            <div class="hero-social">
    <span data-ar="تابعنا على" data-en="Follow Us">تابعنا على</span>

    <div class="hero-social-icons">

        <a href="{{ $settings['facebook_url'] ?? '#' }}" target="_blank" aria-label="Facebook">
            <svg viewBox="0 0 24 24">
                <path d="M14 8.5V6.8c0-.8.2-1.3 1.4-1.3H17V2.2c-.8-.1-1.7-.2-2.5-.2-2.6 0-4.4 1.6-4.4 4.5v2H7v3.7h3.1V22H14v-9.8h3l.5-3.7H14Z"/>
            </svg>
        </a>

        <a href="{{ $settings['instagram_url'] ?? '#' }}" target="_blank" aria-label="Instagram">
            <svg viewBox="0 0 24 24">
                <path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4c0 3.2-2.6 5.8-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8C2 4.6 4.6 2 7.8 2Zm0 2C5.7 4 4 5.7 4 7.8v8.4C4 18.3 5.7 20 7.8 20h8.4c2.1 0 3.8-1.7 3.8-3.8V7.8C20 5.7 18.3 4 16.2 4H7.8Zm9.7 1.6a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/>
            </svg>
        </a>

        <a href="{{ $settings['linkedin_url'] ?? '#' }}" target="_blank" aria-label="LinkedIn">
            <svg viewBox="0 0 24 24">
                <path d="M4.98 3.5C4.98 4.88 3.86 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1s2.48 1.12 2.48 2.5ZM.3 8h4.4v15H.3V8Zm7.4 0h4.2v2.1h.1c.6-1.1 2-2.3 4.1-2.3 4.4 0 5.2 2.9 5.2 6.7V23h-4.4v-7.5c0-1.8 0-4.1-2.5-4.1s-2.9 2-2.9 4v7.6H7.7V8Z"/>
            </svg>
        </a>

        <a href="{{ $settings['tiktok_url'] ?? '#' }}" target="_blank" aria-label="TikTok">
            <svg viewBox="0 0 24 24">
                <path d="M16.7 2c.3 2.2 1.5 3.7 3.8 3.9v3.5c-1.3.1-2.5-.3-3.7-1.1v6.5c0 4.7-5.1 7.6-9.2 5.2-3.4-2-3.6-7.1-.3-9.3 1.2-.8 2.5-1.1 4-1v3.7c-.4-.1-.8-.1-1.2 0-2 .5-2.4 3.2-.6 4.2 1.7.9 3.6-.3 3.6-2.3V2h3.6Z"/>
            </svg>
        </a>

        <a href="{{ $settings['snapchat_url'] ?? '#' }}" target="_blank" aria-label="Snapchat">
            <svg viewBox="0 0 24 24">
                <path d="M12 2c3.1 0 5.4 2.2 5.4 5.3v2.9c0 .4.2.7.6.9l1.4.7c.5.2.6.9.2 1.2-.7.5-1.5.8-2.3.9.3 1.2 1.2 2.1 2.5 2.5.6.2.7 1 .2 1.3-.9.6-2 .8-3.1.9-.3.7-.9 1.4-1.8 1.4-.8 0-1.5-.5-2.1-.8-.4-.2-.7-.3-1-.3s-.7.1-1 .3c-.6.3-1.3.8-2.1.8-.9 0-1.5-.7-1.8-1.4-1.1-.1-2.2-.3-3.1-.9-.5-.3-.4-1.1.2-1.3 1.3-.4 2.2-1.3 2.5-2.5-.8-.1-1.6-.4-2.3-.9-.4-.3-.3-1 .2-1.2l1.4-.7c.4-.2.6-.5.6-.9V7.3C6.6 4.2 8.9 2 12 2Z"/>
            </svg>
        </a>

    </div>
</div>
        </div>

        

        <div class="lux-hero-visual reveal">
            <div class="hero-logo-ring">
                <img src="{{ asset('assets/images/logo.png') }}" alt="UXUAN Logo">
            </div>

            <div class="hero-chip chip-a">
                <strong>Global</strong>
                <span>Trade</span>
            </div>

            <div class="hero-chip chip-b">
                <strong>Fast</strong>
                <span>Export</span>
            </div>

            <div class="hero-chip chip-c">
                <strong>Trusted</strong>
                <span>Supply</span>
            </div>
        </div>

    </div>

    <a href="#uxuan-map" class="scroll-cue">
        <span data-ar="استكشف" data-en="Explore">استكشف</span>
        <b>↓</b>
    </a>
</section>

<section class="home-stats">
    <div class="container stats-grid">

        <div class="stat-card reveal">
            <strong data-ar="+6" data-en="+6">+6</strong>
            <span data-ar="سنوات خبرة في السوق الصيني" data-en="Years of China Market Experience">
                سنوات خبرة في السوق الصيني
            </span>
        </div>

        <div class="stat-card reveal">
            <strong data-ar="مصانع" data-en="Factories">مصانع</strong>
            <span data-ar="شبكة موردين موثوقة" data-en="Trusted Supplier Network">
                شبكة موردين موثوقة
            </span>
        </div>

        <div class="stat-card reveal">
            <strong data-ar="جودة" data-en="Quality">جودة</strong>
            <span data-ar="فحص من المصدر قبل الشحن" data-en="Source Inspection Before Shipping">
                فحص من المصدر قبل الشحن
            </span>
        </div>

        <div class="stat-card reveal">
            <strong data-ar="عالمي" data-en="Global">عالمي</strong>
            <span data-ar="حلول للأسواق العالمية" data-en="Solutions for Global Markets">
                حلول للأسواق العالمية
            </span>
        </div>

    </div>
</section>



<section class="uxuan-map-section" id="uxuan-map">
    <div class="container uxuan-map-grid">

        <div class="map-text reveal">
            <span data-ar="انتشار تجاري" data-en="Trade Reach">انتشار تجاري</span>

            <h2 data-ar="نربط الموردين والعملاء عبر الأسواق" data-en="Connecting Suppliers and Clients Across Markets">
                نربط الموردين والعملاء عبر الأسواق
            </h2>

            <p data-ar="تعمل UXUAN على بناء جسور تجارية بين الأسواق، من خلال حلول استيراد وتصدير وتوريد تناسب الشركات والتجار."
               data-en="UXUAN builds trade bridges between markets through import, export, and supply solutions for companies and traders.">
                تعمل UXUAN على بناء جسور تجارية بين الأسواق، من خلال حلول استيراد وتصدير وتوريد تناسب الشركات والتجار.
            </p>

            <a href="{{ route('contact') }}" class="primary-btn" data-ar="ابدأ طلبك التجاري" data-en="Start Your Trade Request">
                ابدأ طلبك التجاري
            </a>
        </div>

        <div class="map-visual reveal">
            <div class="world-map">
                <span class="map-dot dot-1"></span>
                <span class="map-dot dot-2"></span>
                <span class="map-dot dot-3"></span>
                <span class="map-dot dot-4"></span>

                <svg viewBox="0 0 900 420" preserveAspectRatio="none">
                    <path class="route route-1" d="M160 250 C 290 120, 470 120, 650 210" />
                    <path class="route route-2" d="M230 310 C 390 250, 520 280, 740 150" />
                    <path class="route route-3" d="M180 160 C 330 230, 500 190, 710 280" />
                </svg>

                <div class="map-label">
                    <strong>UXUAN</strong>
                    <span>Global Trade Network</span>
                </div>
            </div>
        </div>

    </div>
</section>

<section class="features">
    <div class="container section-head reveal">
        <span data-ar="لماذا UXUAN؟" data-en="Why UXUAN?">لماذا UXUAN؟</span>

        <h2 data-ar="خبرة صينية متجذرة، نجاح عالمي مضمون"
            data-en="Deep China Expertise, Global Success">
            خبرة صينية متجذرة، نجاح عالمي مضمون
        </h2>
    </div>

    <div class="container features-grid">

        <div class="feature-card reveal">
            <div class="icon">01</div>
            <h3 data-ar="خبرة ميدانية في الصين" data-en="Field Experience in China">
                خبرة ميدانية في الصين
            </h3>
            <p data-ar="خبرة مباشرة في السوق الصيني وزيارات مصانع ومعارض لفهم المنتجات والموردين من المصدر."
               data-en="Direct experience in the Chinese market, including factory visits and trade fairs to understand products and suppliers from the source.">
                خبرة مباشرة في السوق الصيني وزيارات مصانع ومعارض لفهم المنتجات والموردين من المصدر.
            </p>
        </div>

        <div class="feature-card reveal">
            <div class="icon">02</div>
            <h3 data-ar="إتقان اللغة والثقافة الصينية" data-en="Chinese Language & Business Culture">
                إتقان اللغة والثقافة الصينية
            </h3>
            <p data-ar="نساعدك على تجاوز حواجز اللغة والثقافة، والتفاوض بوضوح واحترافية مع الموردين."
               data-en="We help you overcome language and cultural barriers and negotiate clearly and professionally with suppliers.">
                نساعدك على تجاوز حواجز اللغة والثقافة، والتفاوض بوضوح واحترافية مع الموردين.
            </p>
        </div>

        <div class="feature-card reveal">
            <div class="icon">03</div>
            <h3 data-ar="ضمان الجودة من المصدر" data-en="Quality Assurance at the Source">
                ضمان الجودة من المصدر
            </h3>
            <p data-ar="نركز على فحص المنتجات ومتابعة الموردين قبل الشحن لتقليل المخاطر وحماية استثمارك."
               data-en="We focus on product inspection and supplier follow-up before shipping to reduce risks and protect your investment.">
                نركز على فحص المنتجات ومتابعة الموردين قبل الشحن لتقليل المخاطر وحماية استثمارك.
            </p>
        </div>

        <div class="feature-card reveal">
            <div class="icon">04</div>
            <h3 data-ar="توفير الوقت والجهد والمخاطر" data-en="Saving Time, Effort & Risks">
                توفير الوقت والجهد والمخاطر
            </h3>
            <p data-ar="نتولى تفاصيل البحث، التفاوض، المتابعة، الشحن والتنسيق حتى تتفرغ أنت لنمو أعمالك."
               data-en="We handle sourcing, negotiation, follow-up, shipping, and coordination so you can focus on growing your business.">
                نتولى تفاصيل البحث، التفاوض، المتابعة، الشحن والتنسيق حتى تتفرغ أنت لنمو أعمالك.
            </p>
        </div>

    </div>
</section>

<section class="home-categories">
    <div class="container section-head reveal">
        <span data-ar="أقسامنا" data-en="Our Categories">أقسامنا</span>

        <h2 data-ar="مجالات التصدير والاستيراد" data-en="Import & Export Categories">
            مجالات التصدير والاستيراد
        </h2>
    </div>

    <div class="container home-category-grid">

        @foreach($categories as $category)
            <a href="{{ route('category.details', $category->slug) }}" class="home-category-card reveal">
                <div class="category-icon">
                    <span>{{ $category->icon_text }}</span>
                </div>

                <h3 data-ar="{{ $category->name_ar }}" data-en="{{ $category->name_en }}">
                    {{ $category->name_ar }}
                </h3>

                <p data-ar="{{ $category->description_ar }}" data-en="{{ $category->description_en }}">
                    {{ $category->description_ar }}
                </p>
            </a>
        @endforeach

    </div>

    <div class="center-btn reveal">
        <a href="{{ route('categories') }}" class="primary-btn" data-ar="عرض كل الأقسام" data-en="View All Categories">
            عرض كل الأقسام
        </a>
    </div>
</section>

<section class="home-services">
    <div class="container home-services-box reveal">

        <div class="home-services-content">
            <span data-ar="خدماتنا" data-en="Our Services">خدماتنا</span>

            <h2 data-ar="حلول تجارية متكاملة من الطلب إلى التنفيذ" data-en="Integrated Trade Solutions From Request to Execution">
                حلول تجارية متكاملة من الطلب إلى التنفيذ
            </h2>

            <p data-ar="نساعد العملاء في الاستيراد والتصدير والتوريد وربط الأسواق، مع متابعة واضحة وسريعة للطلبات التجارية."
               data-en="We help clients with import, export, supply, and market connection with clear and fast follow-up.">
                نساعد العملاء في الاستيراد والتصدير والتوريد وربط الأسواق، مع متابعة واضحة وسريعة للطلبات التجارية.
            </p>

            <a href="{{ route('services') }}" class="primary-btn" data-ar="عرض الخدمات" data-en="View Services">
                عرض الخدمات
            </a>
        </div>

        <div class="home-services-list">
            <div>
                <b>01</b>
                <span data-ar="استيراد" data-en="Import">استيراد</span>
            </div>

            <div>
                <b>02</b>
                <span data-ar="تصدير" data-en="Export">تصدير</span>
            </div>

            <div>
                <b>03</b>
                <span data-ar="توريد" data-en="Supply">توريد</span>
            </div>

            <div>
                <b>04</b>
                <span data-ar="ربط الأسواق" data-en="Market Connection">ربط الأسواق</span>
            </div>
        </div>

    </div>
</section>

<section class="home-cta">
    <div class="container cta-box reveal">
        <div>
            <span data-ar="ابدأ الآن" data-en="Start Now">ابدأ الآن</span>

            <h2 data-ar="هل تبحث عن شريك تجاري موثوق؟" data-en="Looking for a Trusted Trade Partner?">
                هل تبحث عن شريك تجاري موثوق؟
            </h2>

            <p data-ar="تواصل معنا الآن لطلب عرض سعر أو الاستفسار عن الخدمات والمنتجات."
               data-en="Contact us now to request a quote or ask about services and products.">
                تواصل معنا الآن لطلب عرض سعر أو الاستفسار عن الخدمات والمنتجات.
            </p>
        </div>

        <a href="{{ route('contact') }}" class="primary-btn" data-ar="تواصل معنا" data-en="Contact Us">
            تواصل معنا
        </a>
    </div>
</section>

@endsection