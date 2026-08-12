<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'site_logo',
                'value' => 'assets/images/logo.png',
                'type' => 'image',
                'group' => 'general',
                'label_ar' => 'شعار الموقع',
                'label_en' => 'Site Logo',
            ],
            [
                'key' => 'company_name_ar',
                'value' => 'شركة يوشوان للتصدير',
                'type' => 'text',
                'group' => 'general',
                'label_ar' => 'اسم الشركة بالعربي',
                'label_en' => 'Company Name Arabic',
            ],
            [
                'key' => 'company_name_en',
                'value' => 'UXUAN Export Company',
                'type' => 'text',
                'group' => 'general',
                'label_ar' => 'اسم الشركة بالإنجليزي',
                'label_en' => 'Company Name English',
            ],
            [
                'key' => 'company_email',
                'value' => 'info@uxuan.com',
                'type' => 'email',
                'group' => 'contact',
                'label_ar' => 'البريد الإلكتروني',
                'label_en' => 'Email',
            ],
            [
                'key' => 'company_phone',
                'value' => '+967 000 000 000',
                'type' => 'phone',
                'group' => 'contact',
                'label_ar' => 'رقم الهاتف',
                'label_en' => 'Phone',
            ],
            [
                'key' => 'company_whatsapp',
                'value' => '+967 000 000 000',
                'type' => 'phone',
                'group' => 'contact',
                'label_ar' => 'رقم الواتساب',
                'label_en' => 'WhatsApp',
            ],
            [
                'key' => 'company_address_ar',
                'value' => 'اليمن',
                'type' => 'text',
                'group' => 'contact',
                'label_ar' => 'العنوان بالعربي',
                'label_en' => 'Address Arabic',
            ],
            [
                'key' => 'company_address_en',
                'value' => 'Yemen',
                'type' => 'text',
                'group' => 'contact',
                'label_ar' => 'العنوان بالإنجليزي',
                'label_en' => 'Address English',
            ],
            [
                'key' => 'facebook_url',
                'value' => '#',
                'type' => 'url',
                'group' => 'social',
                'label_ar' => 'فيسبوك',
                'label_en' => 'Facebook',
            ],
            [
                'key' => 'instagram_url',
                'value' => '#',
                'type' => 'url',
                'group' => 'social',
                'label_ar' => 'إنستغرام',
                'label_en' => 'Instagram',
            ],
            [
                'key' => 'linkedin_url',
                'value' => '#',
                'type' => 'url',
                'group' => 'social',
                'label_ar' => 'لينكدإن',
                'label_en' => 'LinkedIn',
            ],
            [
                'key' => 'tiktok_url',
                'value' => '#',
                'type' => 'url',
                'group' => 'social',
                'label_ar' => 'تيك توك',
                'label_en' => 'TikTok',
            ],
            [
                'key' => 'snapchat_url',
                'value' => '#',
                'type' => 'url',
                'group' => 'social',
                'label_ar' => 'سناب شات',
                'label_en' => 'Snapchat',
            ],
            [
                'key' => 'footer_text_ar',
                'value' => 'شركة UXUAN للتصدير تقدم حلولًا احترافية في الاستيراد والتصدير والتوريد وربط الأسواق.',
                'type' => 'textarea',
                'group' => 'footer',
                'label_ar' => 'نص الفوتر عربي',
                'label_en' => 'Footer Text Arabic',
            ],
            [
                'key' => 'footer_text_en',
                'value' => 'UXUAN Export Company provides professional import, export, supply, and market connection solutions.',
                'type' => 'textarea',
                'group' => 'footer',
                'label_ar' => 'نص الفوتر إنجليزي',
                'label_en' => 'Footer Text English',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}