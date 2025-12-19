<?php

// database/seeders/SettingSeeder.php
namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        // General tab
        Setting::create(['key' => 'site_name', 'value' => 'My Laravel Blog', 'type' => 'string', 'group' => 'general', 'description' => 'Site name']);
        Setting::create(['key' => 'contact_email', 'value' => 'info@mysite.com', 'type' => 'string', 'group' => 'general', 'description' => 'Contact email']);
        Setting::create(['key' => 'contact_phone', 'value' => '+1 (123) 456-7890', 'type' => 'string', 'group' => 'general', 'description' => 'Contact phone']);
        Setting::create(['key' => 'site_description', 'value' => 'A modern blog built with Laravel for testing and development.', 'type' => 'string', 'group' => 'general', 'description' => 'Site description']);
        Setting::create(['key' => 'default_currency', 'value' => 'USD', 'type' => 'string', 'group' => 'general', 'description' => 'Default currency']);
        Setting::create(['key' => 'timezone', 'value' => 'UTC', 'type' => 'string', 'group' => 'general', 'description' => 'Timezone']);
        Setting::create(['key' => 'locale', 'value' => 'en', 'type' => 'string', 'group' => 'general', 'description' => 'Locale']);
        Setting::create(['key' => 'items_per_page', 'value' => 10, 'type' => 'integer', 'group' => 'general', 'description' => 'Items per page']);
        Setting::create(['key' => 'commission_rate', 'value' => 15.5, 'type' => 'numeric', 'group' => 'general', 'description' => 'Commission rate']);
        Setting::create(['key' => 'maintenance_mode', 'value' => false, 'type' => 'boolean', 'group' => 'general', 'description' => 'Maintenance mode']);
        Setting::create(['key' => 'social_facebook', 'value' => 'https://facebook.com/mysite', 'type' => 'string', 'group' => 'general', 'description' => 'Facebook URL']);
        Setting::create(['key' => 'social_instagram', 'value' => 'https://instagram.com/mysite', 'type' => 'string', 'group' => 'general', 'description' => 'Instagram URL']);
        Setting::create(['key' => 'social_twitter', 'value' => 'https://twitter.com/mysite', 'type' => 'string', 'group' => 'general', 'description' => 'Twitter URL']);
        Setting::create(['key' => 'social_tiktok', 'value' => 'https://tiktok.com/@mysite', 'type' => 'string', 'group' => 'general', 'description' => 'TikTok URL']);
        Setting::create(['key' => 'social_youtube', 'value' => 'https://youtube.com/channel/mysite', 'type' => 'string', 'group' => 'general', 'description' => 'YouTube URL']);
        Setting::create(['key' => 'footer_text', 'value' => '© 2025 My Site. All rights reserved.', 'type' => 'string', 'group' => 'general', 'description' => 'Footer text']);

        // SEO tab
        Setting::create(['key' => 'seo_title', 'value' => 'My Laravel Blog - Best Articles', 'type' => 'string', 'group' => 'seo', 'description' => 'SEO title']);
        Setting::create(['key' => 'seo_description', 'value' => 'Discover insightful articles on various topics in our Laravel-powered blog.', 'type' => 'string', 'group' => 'seo', 'description' => 'SEO description']);
        Setting::create(['key' => 'seo_keywords', 'value' => 'laravel, blog, articles, development, testing', 'type' => 'string', 'group' => 'seo', 'description' => 'SEO keywords']);

        // Payments tab
        Setting::create(['key' => 'stripe_public', 'value' => 'pk_test_12345', 'type' => 'string', 'group' => 'payments', 'description' => 'Stripe public key']);
        Setting::create(['key' => 'stripe_secret', 'value' => 'sk_test_67890', 'type' => 'string', 'group' => 'payments', 'description' => 'Stripe secret key']);
        // commission_rate already in general, but if separate: Setting::create(['key' => 'commission_rate', 'value' => 10.0, 'type' => 'numeric', 'group' => 'payments']);

        // Email tab
        Setting::create(['key' => 'smtp_host', 'value' => 'smtp.mailtrap.io', 'type' => 'string', 'group' => 'email', 'description' => 'SMTP host']);
        Setting::create(['key' => 'smtp_port', 'value' => 2525, 'type' => 'integer', 'group' => 'email', 'description' => 'SMTP port']);
        Setting::create(['key' => 'smtp_username', 'value' => 'testuser', 'type' => 'string', 'group' => 'email', 'description' => 'SMTP username']);
        Setting::create(['key' => 'smtp_password', 'value' => 'testpass', 'type' => 'string', 'group' => 'email', 'description' => 'SMTP password']);

        // Appearance tab (URLs from net for images)
        Setting::create(['key' => 'logo', 'value' => 'https://placehold.co/200x50', 'type' => 'string', 'group' => 'appearance', 'description' => 'Site logo URL']);
        Setting::create(['key' => 'favicon', 'value' => 'https://placehold.co/32x32', 'type' => 'string', 'group' => 'appearance', 'description' => 'Favicon URL']);
        Setting::create(['key' => 'default_articale_banner', 'value' => 'https://placehold.co/800x400', 'type' => 'string', 'group' => 'appearance', 'description' => 'Default article banner URL']);
        Setting::create(['key' => 'category_default_image', 'value' => 'https://placehold.co/300x300', 'type' => 'string', 'group' => 'appearance', 'description' => 'Default category image URL']);
    }
}
