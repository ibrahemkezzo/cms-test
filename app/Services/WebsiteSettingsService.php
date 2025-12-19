<?php

namespace App\Services;

use App\Interfaces\UploadInterface;
use Illuminate\Http\UploadedFile;

class WebsiteSettingsService
{
    public function all(): array
    {
        return app(SettingService::class)->all();
    }

    public function updateFromArray(array $data): void
    {
        $fileKeys = ['logo', 'favicon', 'default_articale_banner','category_default_image'];  // No store, global

        foreach ($fileKeys as $key) {
            if (array_key_exists($key, $data)) {
            $oldUrl = setting_get($key);  // Use helper

            if ($data[$key] instanceof UploadedFile) {
                if ($oldUrl && is_string($oldUrl)) {
                    upload()->deleteIfExists($oldUrl);  // Use helper to delete old
                }

                $url = upload()->upload($data[$key], 'settings', 'public');  // Use helper
                setting_set($key, $url, 'string', 'appearance');  // Use helper
                unset($data[$key]);
                continue;
            }

            if ($data[$key] === null) {
                if ($oldUrl && is_string($oldUrl)) {
                    upload()->deleteIfExists($oldUrl);
                }
                setting_set($key, null, 'string', 'appearance');
                unset($data[$key]);
                continue;
            }
        }
        }

        foreach ($data as $key => $value) {
            $type = is_bool($value) ? 'boolean' : (is_numeric($value) ? 'number' : 'string');
            app(SettingService::class)->set($key, $value, $type, $this->detectGroup($key));
        }
    }

    private function detectGroup(string $key): string
    {
        return match (true) {
            str_contains($key, 'seo') => 'seo',
            str_contains($key, 'stripe') => 'payment',
            str_contains($key, 'smtp') => 'mail',
            str_contains($key, 'logo') || str_contains($key, 'favicon') => 'appearance',
            default => 'general',
        };
    }
}
