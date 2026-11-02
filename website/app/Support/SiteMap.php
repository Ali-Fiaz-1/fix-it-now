<?php

namespace App\Support;

/**
 * Builds the full page map from config/business.php.
 *
 * Location pages share one shape, so they are expanded from the compact
 * `locations` list rather than repeated in config.
 */
class SiteMap
{
    /** @var array<string, array>|null */
    protected static ?array $cache = null;

    /** Every routable page, keyed by canonical path. */
    public static function pages(): array
    {
        if (static::$cache !== null) {
            return static::$cache;
        }

        $pages = config('business.pages');

        foreach (config('business.locations') as $location) {
            $pages[$location['path']] = static::location($location);
        }

        return static::$cache = $pages;
    }

    public static function find(string $path): ?array
    {
        return static::pages()[$path] ?? null;
    }

    /**
     * Navigation with child labels resolved, ready to render.
     *
     * A group that owns a hub page gets that page as the first submenu entry,
     * so one control opens the menu and the hub stays reachable.
     */
    public static function navigation(): array
    {
        return array_map(function (array $group) {
            // A group without children is a plain link, not a dropdown.
            if (empty($group['children'])) {
                return $group + ['items' => []];
            }

            $items = [];

            if (isset($group['path'])) {
                $items[] = ['path' => $group['path'], 'label' => 'All '.strtolower($group['label'])];
            }

            foreach ($group['children'] as $child) {
                $items[] = ['path' => $child, 'label' => static::label($child)];
            }

            return $group + ['items' => $items];
        }, config('business.nav'));
    }

    /** Short navigation label for a path. */
    public static function label(string $path): string
    {
        $page = static::find($path);

        return $page['nav'] ?? $page['title'] ?? $path;
    }

    /** Route name for a path: /services/emergency-repairs/ => services.emergency-repairs */
    public static function routeName(string $path): string
    {
        return str_replace('/', '.', trim($path, '/')) ?: 'home';
    }

    /** Ancestors of a path, for breadcrumbs. */
    public static function breadcrumbs(string $path): array
    {
        $trail = [['/', 'Home']];

        foreach (config('business.nav') as $group) {
            if (! in_array($path, $group['children'] ?? [], true)) {
                continue;
            }

            if (isset($group['path'])) {
                $trail[] = [$group['path'], $group['label']];
            }

            break;
        }

        $trail[] = [$path, static::label($path)];

        return $trail;
    }

    protected static function location(array $location): array
    {
        $city = $location['city'];
        $focus = $location['focus'];

        return [
            'nav' => $city,
            'lead' => 'Service area',
            'title' => "Garage door service in {$city}, AZ",
            'meta_title' => "{$focus} in {$city}, AZ",
            'meta' => "Garage door repair, installation, and {$focus} in {$city}, AZ. Residential and commercial. Emergency service available. Call (480) 858-0170.",
            'intro' => "We are based in Tempe and serve {$city}. Tell us what your door is doing and where you are, and we will talk through your service needs and availability.",
            'points' => [
                "Residential and commercial garage door repair and installation in {$city}.",
                "{$focus} and related service for {$city} homes and businesses.",
                'Emergency service available 24/7, with no extra emergency-service fee.',
                "Call to confirm service at your {$city} location.",
            ],
            'focus' => $focus,
            'focus_path' => $location['focus_path'],
            'city' => $city,
        ];
    }
}
