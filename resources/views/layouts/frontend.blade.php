<!DOCTYPE html>
<html lang="ar" dir="rtl" id="htmlRoot">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'UXUAN Export Company | Your Trusted Gateway to China and Global Markets')</title>

    <meta name="description" content="@yield('meta_description', 'UXUAN Export Company connects businesses with trusted Chinese suppliers, import, export, sourcing, quality inspection, and global trade solutions.')">

    <meta name="keywords" content="@yield('meta_keywords', 'UXUAN, import from China, export company, sourcing from China, China suppliers, international trade, B2B trading, import export company')">

    <meta name="robots" content="@yield('robots', 'index, follow')">
    <meta name="author" content="UXUAN Export Company">

    <link rel="canonical" href="@yield('canonical', url()->current())">

    <meta property="og:site_name" content="UXUAN Export Company">
    <meta property="og:title" content="@yield('title', 'UXUAN Export Company')">
    <meta property="og:description" content="@yield('meta_description', 'Your trusted gateway to China and global markets.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="{{ asset('assets/images/logo.png') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'UXUAN Export Company')">
    <meta name="twitter:description" content="@yield('meta_description', 'Your trusted gateway to China and global markets.')">
    <meta name="twitter:image" content="{{ asset('assets/images/logo.png') }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logo.png') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">

    <script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'UXUAN - شركة يوشوان للتصدير',
    'url' => 'https://www.uxuanco.com',
    'logo' => asset('assets/images/logo.png'),
    'description' => 'UXUAN - شركة يوشوان للتصدير، شركة متخصصة في الاستيراد والتصدير والتوريد من الصين والأسواق العالمية.',
    'contactPoint' => [
        '@type' => 'Organization',
        'contactType' => 'customer support',
        'email' => 'info@uxuan.com',
        'availableLanguage' => ['Arabic', 'English', 'Chinese'],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
</head>
<body>

    <div class="page-bg"></div>

    <header class="navbar">
        <div class="container nav-content">

            <a href="{{ route('home') }}" class="logo-box">
                <img src="{{ asset($settings['site_logo'] ?? 'assets/images/logo.png') }}" alt="UXUAN Logo">
            </a>

            <nav class="nav-links" id="navLinks">
    <a href="{{ route('home') }}"
       class="{{ request()->routeIs('home') ? 'active-link' : '' }}"
       data-ar="الرئيسية" data-en="Home">
        الرئيسية
    </a>

    <a href="{{ route('about') }}"
       class="{{ request()->routeIs('about') ? 'active-link' : '' }}"
       data-ar="من نحن" data-en="About">
        من نحن
    </a>
    
    <a href="{{ route('search') }}"
   class="{{ request()->routeIs('search') ? 'active-link' : '' }}"
   data-ar="بحث"
   data-en="Search">
    بحث
</a>

    <a href="{{ route('services') }}"
       class="{{ request()->routeIs('services') ? 'active-link' : '' }}"
       data-ar="الخدمات" data-en="Services">
        الخدمات
    </a>

    <a href="{{ route('categories') }}"
       class="{{ request()->routeIs('categories') || request()->routeIs('category.details') || request()->routeIs('product.details') ? 'active-link' : '' }}"
       data-ar="الأقسام" data-en="Categories">
        الأقسام
    </a>

    <a href="{{ route('contact') }}"
       class="{{ request()->routeIs('contact') ? 'active-link' : '' }}"
       data-ar="تواصل معنا" data-en="Contact">
        تواصل معنا
    </a>
</nav>

            <div class="nav-actions">
                
                <a href="{{ route('search') }}" class="mobile-search-btn" aria-label="Search">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M10.8 4a6.8 6.8 0 0 1 5.42 10.9l3.44 3.44a1 1 0 0 1-1.42 1.42l-3.44-3.44A6.8 6.8 0 1 1 10.8 4Zm0 2a4.8 4.8 0 1 0 0 9.6 4.8 4.8 0 0 0 0-9.6Z"/>
        </svg>
    </a>
                
                <button class="lang-btn" id="langBtn">EN</button>

    <button class="menu-btn" id="menuBtn" aria-label="Menu">
        ☰
    </button>

    <a href="{{ route('contact') }}"
       class="quote-btn"
       data-ar="طلب عرض سعر"
       data-en="Get Quote">
        طلب عرض سعر
    </a>

</div>
            

        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container footer-content">

            <div>
                <img src="{{ asset('assets/images/logo.png') }}" class="footer-logo" alt="UXUAN Logo">
                <p data-ar="{{ $settings['footer_text_ar'] ?? 'شركة UXUAN للتصدير تقدم حلولًا احترافية في الاستيراد والتصدير والتوريد وربط الأسواق.' }}"
   data-en="{{ $settings['footer_text_en'] ?? 'UXUAN Export Company provides professional import, export, supply, and market connection solutions.' }}">
    {{ $settings['footer_text_ar'] ?? 'شركة UXUAN للتصدير تقدم حلولًا احترافية في الاستيراد والتصدير والتوريد وربط الأسواق.' }}
</p>
            </div>

            <div class="footer-links">
    <a href="{{ route('home') }}"
       class="{{ request()->routeIs('home') ? 'active-link' : '' }}"
       data-ar="الرئيسية" data-en="Home">
        الرئيسية
    </a>

    <a href="{{ route('about') }}"
       class="{{ request()->routeIs('about') ? 'active-link' : '' }}"
       data-ar="من نحن" data-en="About">
        من نحن
    </a>

    <a href="{{ route('services') }}"
       class="{{ request()->routeIs('services') ? 'active-link' : '' }}"
       data-ar="الخدمات" data-en="Services">
        الخدمات
    </a>

    <a href="{{ route('categories') }}"
       class="{{ request()->routeIs('categories') || request()->routeIs('category.details') || request()->routeIs('product.details') ? 'active-link' : '' }}"
       data-ar="الأقسام" data-en="Categories">
        الأقسام
    </a>

    <a href="{{ route('contact') }}"
       class="{{ request()->routeIs('contact') ? 'active-link' : '' }}"
       data-ar="تواصل معنا" data-en="Contact">
        تواصل معنا
    </a>
</div>

            <div>
                <h3 data-ar="تواصل معنا" data-en="Contact Us">تواصل معنا</h3>
                <p>{{ $settings['company_email'] ?? 'info@uxuan.com' }}</p>

<p>{{ $settings['company_phone'] ?? '+967 000 000 000' }}</p>

<p data-ar="{{ $settings['company_address_ar'] ?? 'اليمن' }}"
   data-en="{{ $settings['company_address_en'] ?? 'Yemen' }}">
    {{ $settings['company_address_ar'] ?? 'اليمن' }}
</p>
               <div class="footer-social">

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

        <div class="footer-bottom">
            © 2026 UXUAN Export Company. Designed by Abdullah Al-nahari
        </div>
    </footer>

    <div class="mobile-menu-overlay" id="mobileMenuOverlay">
    <button class="mobile-menu-close" id="mobileMenuClose">×</button>

    <div class="mobile-menu-logo">
        <img src="{{ asset('assets/images/logo.png') }}" alt="UXUAN Logo">
    </div>

    <nav class="mobile-menu-links">
        <a href="{{ route('home') }}" data-ar="الرئيسية" data-en="Home">الرئيسية</a>
        <a href="{{ route('about') }}" data-ar="من نحن" data-en="About">من نحن</a>
        <a href="{{ route('services') }}" data-ar="الخدمات" data-en="Services">الخدمات</a>
        <a href="{{ route('categories') }}" data-ar="الأقسام" data-en="Categories">الأقسام</a>
        <a href="{{ route('contact') }}" data-ar="تواصل معنا" data-en="Contact">تواصل معنا</a>
    </nav>

    <div class="mobile-menu-footer">
        <span>UXUAN Export Company</span>
        <p data-ar="نربط الأسواق بثقة" data-en="Connecting markets with trust">
            نربط الأسواق بثقة
        </p>
    </div>
</div>

@php
    $whatsappNumber = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? ($settings['phone'] ?? '967000000000'));
    $whatsappMessage = urlencode('Hello UXUAN, I would like to inquire about your products and services.');
@endphp

@php
    $whatsappNumber = preg_replace('/\D+/', '', $settings['company_whatsapp'] ?? $settings['company_phone'] ?? '967000000000');
    $whatsappMessage = urlencode('Hello UXUAN, I would like to inquire about your import, export and sourcing services.');
@endphp

<a href="https://wa.me/{{ $whatsappNumber }}?text={{ $whatsappMessage }}"
   class="uxuan-whatsapp-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Contact UXUAN on WhatsApp">

    <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <defs>
            <linearGradient id="uxuanWaGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#0b2b46"/>
                <stop offset="55%" stop-color="#117b8a"/>
                <stop offset="100%" stop-color="#20b2aa"/>
            </linearGradient>
        </defs>

        <circle cx="16" cy="16" r="16" fill="url(#uxuanWaGradient)"/>

        <path fill="#ffffff" d="M16.02 5.2c-5.83 0-10.57 4.62-10.57 10.31 0 1.95.56 3.78 1.53 5.33L5.2 26.8l6.14-1.68a10.8 10.8 0 0 0 4.68 1.07c5.83 0 10.58-4.62 10.58-10.31S21.85 5.2 16.02 5.2Zm0 18.99c-1.56 0-3.08-.41-4.42-1.19l-.32-.18-3.2.87.91-3.03-.2-.31a8.05 8.05 0 0 1-1.34-4.44c0-4.58 3.84-8.31 8.57-8.31s8.58 3.73 8.58 8.31-3.85 8.28-8.58 8.28Zm4.76-6.2c-.26-.13-1.55-.75-1.79-.84-.24-.09-.42-.13-.6.13-.18.25-.69.84-.84 1.01-.16.17-.31.19-.57.06-.26-.13-1.1-.4-2.1-1.27-.78-.68-1.3-1.52-1.45-1.78-.15-.25-.02-.39.11-.52.12-.12.26-.31.39-.46.13-.15.18-.25.26-.42.09-.17.04-.32-.02-.46-.07-.13-.6-1.42-.82-1.94-.22-.51-.43-.44-.6-.45h-.51c-.18 0-.46.06-.7.32-.24.25-.92.88-.92 2.15s.95 2.49 1.08 2.66c.13.17 1.88 2.81 4.55 3.94.64.27 1.13.43 1.52.55.64.2 1.22.17 1.68.1.51-.08 1.55-.62 1.77-1.22.22-.6.22-1.12.16-1.22-.07-.11-.24-.18-.5-.31Z"/>
    </svg>
</a>

    <script src="{{ asset('assets/js/main.js') }}?v={{ time() }}"></script>
</body>
</html>