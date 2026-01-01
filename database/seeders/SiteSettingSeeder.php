<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteSetting;

class SiteSettingSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            // General Settings
            ['key' => 'site_name', 'value' => 'PT Karmand Mitra Andalan', 'type' => 'text', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Solusi Terpercaya untuk Kebutuhan Anda', 'type' => 'text', 'group' => 'general'],
            ['key' => 'company_description', 'value' => 'PT Karmand Mitra Andalan adalah perusahaan yang berkomitmen memberikan solusi terbaik untuk kebutuhan Anda.', 'type' => 'textarea', 'group' => 'general'],
            
            // Contact Information
            ['key' => 'contact_address', 'value' => 'Jl. Contoh No. 123, Surabaya, Jawa Timur', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+62 31 1234567', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_email', 'value' => 'info@karmand.com', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_whatsapp', 'value' => '+6281234567890', 'type' => 'text', 'group' => 'contact'],
            
            // Social Media
            ['key' => 'social_facebook', 'value' => 'https://facebook.com/karmand', 'type' => 'text', 'group' => 'social'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/karmand', 'type' => 'text', 'group' => 'social'],
            ['key' => 'social_twitter', 'value' => 'https://twitter.com/karmand', 'type' => 'text', 'group' => 'social'],
            ['key' => 'social_linkedin', 'value' => 'https://linkedin.com/company/karmand', 'type' => 'text', 'group' => 'social'],
            
            // Hero Section
            ['key' => 'hero_title', 'value' => 'PT Karmand Mitra Andalan', 'type' => 'text', 'group' => 'homepage'],
            ['key' => 'hero_subtitle', 'value' => 'Solusi Terpercaya untuk Kebutuhan Anda', 'type' => 'text', 'group' => 'homepage'],
            
            // About Section
            ['key' => 'about_title', 'value' => 'Tentang Kami', 'type' => 'text', 'group' => 'homepage'],
            ['key' => 'about_content', 'value' => '<p>PT Karmand Mitra Andalan adalah perusahaan yang berkomitmen memberikan solusi terbaik untuk kebutuhan Anda dengan kualitas terjamin dan layanan profesional.</p>', 'type' => 'textarea', 'group' => 'homepage'],
            
            // Google Analytics
            ['key' => 'google_analytics_id', 'value' => '', 'type' => 'text', 'group' => 'analytics'],
        ];
        
        foreach ($settings as $setting) {
            SiteSetting::create($setting);
        }
    }
}