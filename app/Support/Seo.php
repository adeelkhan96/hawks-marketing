<?php

namespace App\Support;

use App\Models\PageContent;
use Illuminate\Support\Str;

class Seo
{
    private static ?array $config = null;

    /**
     * config/seo.php, read straight from disk when the config cache predates it
     * (the server's config:cache only refreshes on a full cPanel deploy).
     */
    public static function config(?string $key = null, $default = null)
    {
        if (self::$config === null) {
            self::$config = config('seo') ?? require config_path('seo.php');
        }

        return $key === null ? self::$config : data_get(self::$config, $key, $default);
    }

    /** SEO entry for a route name (defaults to the current route), or null. */
    public static function page(?string $routeName = null): ?array
    {
        $routeName ??= optional(request()->route())->getName();

        return $routeName ? self::config("pages.$routeName") : null;
    }

    public static function siteUrl(string $path = ''): string
    {
        $path = '/' . ltrim($path, '/');

        return rtrim(self::config('site_url'), '/') . ($path === '/' ? '' : rtrim($path, '/'));
    }

    /** Canonical URL: always the one production host, never the request host. */
    public static function canonical(): string
    {
        return self::siteUrl(request()->getPathInfo());
    }

    /** Title/meta for the current page: admin override (Content > seo) first, then config. */
    public static function value(string $field, string $fallback = ''): string
    {
        $page = self::page();
        if (! $page) {
            return $fallback;
        }

        $configValue = $page[$field === 'meta_description' ? 'meta' : $field] ?? $fallback;

        return PageContent::getValue($page['page'], 'seo', $field, $configValue);
    }

    /** The page's H1 text from config (views pass it as the fallback for their editable heading). */
    public static function h1(string $routeName, string $fallback = ''): string
    {
        return self::config("pages.$routeName.h1", $fallback);
    }

    /** Trim a meta description to the 155-character limit on a word boundary. */
    public static function limitMeta(string $text, int $limit = 155): string
    {
        $text = trim(preg_replace('/\s+/', ' ', $text));
        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        $cut = mb_substr($text, 0, $limit - 1);
        $cut = mb_substr($cut, 0, (int) mb_strrpos($cut, ' ')) ?: $cut;

        return rtrim($cut, " ,;:—-") . '…';
    }

    /** Blog <title>: the " | Hawks Marketing" suffix only when the headline is short enough (D10). */
    public static function blogTitle(string $headline): string
    {
        return mb_strlen($headline) > 42 ? $headline : $headline . ' | Hawks Marketing';
    }

    /** Parent service page for a blog slug, as [routeName, anchorText], or null. */
    public static function blogParent(string $slug): ?array
    {
        foreach (self::config('blog_parents', []) as $prefix => $parent) {
            if (Str::startsWith($slug, $prefix)) {
                return $parent;
            }
        }

        return null;
    }
}
