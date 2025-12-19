<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    public function get(string $key, $default = null)
    {
        $cacheKey = "settings.{$key}";

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($key, $default) {
            return Setting::where('key', $key)->first()?->value ?? $default;
        });
    }

    public function set(string $key, $value, string $type = 'string', string $group = 'general'): void
    {
        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'type' => $type, 'group' => $group]
        );

        Cache::forget("settings.{$key}");
        Cache::forget("settings.all");
    }

    public function all(): array
    {
        return Cache::remember("settings.all", now()->addHours(24), function () {
            return Setting::pluck('value', 'key')->toArray();
        });
    }
}
