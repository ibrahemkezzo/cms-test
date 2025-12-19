<?php

// database/seeders/SettingSeeder.php
namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class SettingSeeder extends Seeder
{
    /**
     * Default settings array
     * key => [value, type, group, description]
     */
    private array $defaultSettings = [
        // General tab
        'site_name'             => ['My Laravel Blog', 'string', 'general', 'Site name'],
        'contact_email'         => ['info@mysite.com', 'string', 'general', 'Contact email'],
        'contact_phone'         => ['+1 (123) 456-7890', 'string', 'general', 'Contact phone'],
        'site_description'      => ['A modern blog built with Laravel for testing and development.', 'string', 'general', 'Site description'],
        'default_currency'      => ['USD', 'string', 'general', 'Default currency'],
        'timezone'              => ['UTC', 'string', 'general', 'Timezone'],
        'locale'                => ['en', 'string', 'general', 'Locale'],
        'items_per_page'        => [10, 'integer', 'general', 'Items per page'],
        'commission_rate'       => [15.5, 'numeric', 'general', 'Commission rate'],
        'maintenance_mode'      => [false, 'boolean', 'general', 'Maintenance mode'],
        'social_facebook'       => ['https://facebook.com/mysite', 'string', 'general', 'Facebook URL'],
        'social_instagram'      => ['https://instagram.com/mysite', 'string', 'general', 'Instagram URL'],
        'social_twitter'        => ['https://twitter.com/mysite', 'string', 'general', 'Twitter URL'],
        'social_tiktok'         => ['https://tiktok.com/@mysite', 'string', 'general', 'TikTok URL'],
        'social_youtube'        => ['https://youtube.com/channel/mysite', 'string', 'general', 'YouTube URL'],
        'footer_text'           => ['© 2025 My Site. All rights reserved.', 'string', 'general', 'Footer text'],

        // SEO tab
        'seo_title'             => ['My Laravel Blog - Best Articles', 'string', 'seo', 'SEO title'],
        'seo_description'       => ['Discover insightful articles on various topics in our Laravel-powered blog.', 'string', 'seo', 'SEO description'],
        'seo_keywords'          => ['laravel, blog, articles, development, testing', 'string', 'seo', 'SEO keywords'],

        // Payments tab
        'stripe_public'         => ['pk_test_12345', 'string', 'payments', 'Stripe public key'],
        'stripe_secret'         => ['sk_test_67890', 'string', 'payments', 'Stripe secret key'],

        // Email tab
        'smtp_host'             => ['smtp.mailtrap.io', 'string', 'email', 'SMTP host'],
        'smtp_port'             => [2525, 'integer', 'email', 'SMTP port'],
        'smtp_username'         => ['testuser', 'string', 'email', 'SMTP username'],
        'smtp_password'         => ['testpass', 'string', 'email', 'SMTP password'],

        // Appearance tab
        'logo'                  => ['https://placehold.co/200x50', 'string', 'appearance', 'Site logo URL'],
        'favicon'               => ['https://placehold.co/32x32', 'string', 'appearance', 'Favicon URL'],
        'default_articale_banner' => ['https://placehold.co/800x400', 'string', 'appearance', 'Default article banner URL'],
        'category_default_image'=> ['https://placehold.co/300x300', 'string', 'appearance', 'Default category image URL'],
    ];

    public function run(): void
    {
        // ننظف الكاش الخاص بالإعدادات أولاً لضمان أن الـ helpers (setting_get) تأخذ القيم الجديدة فورًا
        Cache::forget('settings.all'); // إذا كنت تستخدم key واحد لكل الإعدادات
        // أو إذا كان لكل key منفصل:
        foreach (array_keys($this->defaultSettings) as $key) {
            Cache::forget("settings.{$key}");
        }

        foreach ($this->defaultSettings as $key => $data) {
            [$value, $type, $group, $description] = $data;

            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value'       => $value,
                    'type'        => $type,
                    'group'       => $group,
                    'description' => $description,
                ]
            );
        }

        // بعد التحديث، نعيد بناء الكاش إذا كان لديك logic في الـ helper يخزن all settings مرة واحدة
        // مثال (اختياري حسب implementation الـ helper):
        // Cache::forever('settings.all', Setting::pluck('value', 'key')->toArray());
    }
}
