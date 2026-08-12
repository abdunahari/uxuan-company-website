@extends('layouts.frontend')
@section('title', 'Contact UXUAN | تواصل مع شركة يوشوان للتصدير')
@section('meta_description', 'تواصل مع UXUAN شركة يوشوان للتصدير لطلب عرض سعر أو استشارة في الاستيراد والتصدير والتوريد من الصين والأسواق العالمية.')
@section('meta_keywords', 'Contact UXUAN, تواصل مع يوشوان, شركة يوشوان للتصدير, طلب عرض سعر, استيراد من الصين, توريد من الصين, trade consultation')
@section('canonical', 'https://www.uxuanco.com/contact')

@section('content')

<section class="page-hero">
    <div class="container reveal">
        <span data-ar="تواصل معنا" data-en="Contact Us">تواصل معنا</span>

        <h1 data-ar="نحن هنا لمساعدتك" data-en="We Are Here to Help">
            نحن هنا لمساعدتك
        </h1>

        <p data-ar="يمكنك التواصل معنا لطلب عرض سعر، الاستفسار عن المنتجات، أو معرفة المزيد عن خدمات الاستيراد والتصدير."
           data-en="Contact us to request a quote, ask about products, or learn more about our import and export services.">
            يمكنك التواصل معنا لطلب عرض سعر، الاستفسار عن المنتجات، أو معرفة المزيد عن خدمات الاستيراد والتصدير.
        </p>
    </div>
</section>

<section class="contact-section">
    <div class="container contact-grid">

        <div class="contact-info reveal">
            <span data-ar="معلومات التواصل" data-en="Contact Information">معلومات التواصل</span>

            <h2 data-ar="ابدأ تواصلك مع UXUAN" data-en="Start Your Communication With UXUAN">
                ابدأ تواصلك مع UXUAN
            </h2>

            <p data-ar="نرحب بجميع الاستفسارات والطلبات التجارية، وسيتم الرد عليك في أقرب وقت ممكن."
               data-en="We welcome all inquiries and business requests, and we will respond as soon as possible.">
                نرحب بجميع الاستفسارات والطلبات التجارية، وسيتم الرد عليك في أقرب وقت ممكن.
            </p>

            <div class="contact-cards">

                <div class="contact-card">
                    <b>☎</b>
                    <div>
                        <strong data-ar="الهاتف" data-en="Phone">الهاتف</strong>
                        <span>+967 000 000 000</span>
                    </div>
                </div>

                <div class="contact-card">
                    <b>✉</b>
                    <div>
                        <strong data-ar="البريد الإلكتروني" data-en="Email">البريد الإلكتروني</strong>
                        <span>info@uxuan.com</span>
                    </div>
                </div>

                <div class="contact-card">
                    <b>⌖</b>
                    <div>
                        <strong data-ar="العنوان" data-en="Address">العنوان</strong>
                        <span data-ar="اليمن" data-en="Yemen">اليمن</span>
                    </div>
                </div>

                <div class="contact-card">
                    <b>💬</b>
                    <div>
                        <strong data-ar="واتساب" data-en="WhatsApp">واتساب</strong>
                        <span>+967 000 000 000</span>
                    </div>
                </div>

            </div>

            <div class="contact-social-icons">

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

        <div class="contact-form-box reveal">

    @if(session('success'))
        <div class="form-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="form-error">
            يرجى تعبئة الحقول المطلوبة بشكل صحيح.
        </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" class="contact-form">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label data-ar="الاسم الكامل" data-en="Full Name">الاسم الكامل</label>
                <input type="text" name="name" placeholder="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label data-ar="رقم الهاتف" data-en="Phone Number">رقم الهاتف</label>
                <input type="text" name="phone" placeholder="+967 000 000 000" value="{{ old('phone') }}">
            </div>
        </div>

        <div class="form-group">
            <label data-ar="البريد الإلكتروني" data-en="Email Address">البريد الإلكتروني</label>
            <input type="email" name="email" placeholder="example@email.com" value="{{ old('email') }}">
        </div>

        <div class="form-group">
            <label data-ar="نوع الطلب" data-en="Request Type">نوع الطلب</label>
            <select name="subject">
                <option value="طلب عرض سعر" data-ar="طلب عرض سعر" data-en="Request a Quote">طلب عرض سعر</option>
                <option value="استفسار عن منتج" data-ar="استفسار عن منتج" data-en="Product Inquiry">استفسار عن منتج</option>
                <option value="استفسار عن خدمة" data-ar="استفسار عن خدمة" data-en="Service Inquiry">استفسار عن خدمة</option>
                <option value="تعاون تجاري" data-ar="تعاون تجاري" data-en="Business Cooperation">تعاون تجاري</option>
            </select>
        </div>

        <div class="form-group">
            <label data-ar="الرسالة" data-en="Message">الرسالة</label>
            <textarea name="message" rows="6" placeholder="اكتب رسالتك هنا..." required>{{ old('message') }}</textarea>
        </div>

        <button type="submit" class="submit-btn" data-ar="إرسال الرسالة" data-en="Send Message">
            إرسال الرسالة
        </button>
    </form>
</div>

    </div>

    
{{-- </section>

<section class="map-section">
    <div class="container reveal">
        <div class="map-box">
            <span data-ar="Google Map" data-en="Google Map">Google Map</span>
            <p data-ar="يمكن لاحقاً إضافة موقع الشركة الحقيقي على الخريطة من لوحة التحكم."
               data-en="The real company location can later be added to the map from the admin dashboard.">
                يمكن لاحقاً إضافة موقع الشركة الحقيقي على الخريطة من لوحة التحكم.
            </p>
        </div>
    </div>
</section> --}}

@endsection