<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateWebsiteSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::user()->can('manage-settings');  // Integrate with RBAC
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // General tab
            'site_name' => 'sometimes|string|max:255',
            'contact_email' => 'sometimes|email',
            'contact_phone' => 'sometimes|string|max:20',
            'site_description' => 'sometimes|string',
            'default_currency' => 'sometimes|string|max:3',
            'timezone' => 'sometimes|string|max:50',
            'locale' => 'sometimes|string|max:5',
            'items_per_page' => 'sometimes|integer|min:1',
            'commission_rate' => 'sometimes|numeric|min:0|max:100',
            'maintenance_mode' => 'sometimes|boolean',
            'social_facebook' => 'sometimes|url|nullable',
            'social_instagram' => 'sometimes|url|nullable',
            'social_twitter' => 'sometimes|url|nullable',
            'social_tiktok' => 'sometimes|url|nullable',
            'social_youtube' => 'sometimes|url|nullable',
            'footer_text' => 'sometimes|string|nullable',

            // SEO tab
            'seo_title' => 'sometimes|string|max:255',
            'seo_description' => 'sometimes|string|max:500',
            'seo_keywords' => 'sometimes|string|max:500',

            // Payments tab
            'stripe_public' => 'sometimes|string|max:255|nullable',
            'stripe_secret' => 'sometimes|string|max:255|nullable',
            'commission_rate' => 'sometimes|numeric|min:0|max:100',  // Repeated, but ok

            // Email tab
            'smtp_host' => 'sometimes|string|max:255|nullable',
            'smtp_port' => 'sometimes|integer|min:1|max:65535|nullable',
            'smtp_username' => 'sometimes|string|max:255|nullable',
            'smtp_password' => 'sometimes|string|max:255|nullable',

            // Appearance tab
            'logo' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048|nullable',
            'favicon' => 'sometimes|image|mimes:ico,png|max:2048|nullable',
            'default_articale_banner' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048|nullable',
            'category_default_image' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048|nullable',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'site_name.max' => 'The site name may not be greater than 255 characters.',
            'contact_email.email' => 'The contact email must be a valid email address.',
            // Add more as needed
        ];
    }
}
