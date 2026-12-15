<?php

use Illuminate\Support\Facades\Storage;

if (!function_exists('get_webp_url')) {
    function get_webp_url($originalPath)
    {
        if (empty($originalPath)) {
            return asset('images/logo.webp');
        }

        $normalizedPath = ltrim(str_replace('\\', '/', $originalPath), '/');

        if (!str_starts_with($normalizedPath, 'original/')) {
            return Storage::disk('public')->url($normalizedPath);
        }

        $relativeFromOriginal = substr($normalizedPath, strlen('original/'));
        $info = pathinfo($relativeFromOriginal);
        $dirname = ($info['dirname'] ?? '.') === '.' ? '' : $info['dirname'] . '/';
        $webpPath = 'webp/' . $dirname . $info['filename'] . '.webp';

        if (Storage::disk('public')->exists($normalizedPath) && !Storage::disk('public')->exists($webpPath)) {
            return Storage::disk('public')->url($normalizedPath);
        }

        return Storage::disk('public')->url($webpPath);
    }
}
