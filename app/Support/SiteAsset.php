<?php
namespace App\Support;
class SiteAsset {
    public static function url(string $path): string {
        if (preg_match('~^https?://~i', $path)) return $path;
        $path = ltrim($path, '/');
        $optimized = config('media', [])[$path] ?? $path;
        if (preg_match('~^templates/images/(teams|alumni|student-stories)/~', $path) && !is_file(public_path($optimized))) {
            return asset('templates/images/profile-placeholder.svg');
        }
        return asset($optimized);
    }
}
