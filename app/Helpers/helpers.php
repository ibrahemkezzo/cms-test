<?php

use App\Interfaces\UploadInterface;
use App\Services\SettingService;

if (!function_exists('upload')) {
    function upload(): UploadInterface
    {
        return app(UploadInterface::class);
    }
}

if (!function_exists('setting')) {
    function setting(string $key, $value = null, string $type = 'string', string $group = 'general')
    {
        $service = app(SettingService::class);

        if ($value !== null) {
            $service->set($key, $value, $type, $group);
            return;
        }

        return $service->get($key, $value);
    }
}

if (!function_exists('setting_get')) {
    function setting_get(string $key, $fallback = null)
    {
        return app(SettingService::class)->get($key, $fallback);
    }
}

if (!function_exists('setting_set')) {
    function setting_set(string $key, $value, string $type = 'string', string $group = 'general')
    {
        app(SettingService::class)->set($key, $value, $type, $group);
    }
}
