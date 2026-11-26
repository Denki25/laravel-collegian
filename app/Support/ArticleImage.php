<?php

namespace App\Support;

class ArticleImage
{
    public static function url(mixed $value): string
    {
        if (is_array($value)) {
            $value = $value['id'] ?? $value['asset'] ?? $value['path'] ?? $value['url'] ?? reset($value) ?: '';
        }

        if (is_object($value)) {
            $container = method_exists($value, 'containerHandle') ? $value->containerHandle() : null;
            $path = method_exists($value, 'path') ? $value->path() : null;

            if ($container && $path) {
                return self::mediaUrl($container.'::'.$path);
            }

            if (method_exists($value, 'url')) {
                return (string) $value->url();
            }
        }

        if (!is_string($value) || trim($value) === '') {
            return '';
        }

        $value = trim($value);

        if (str_contains($value, '::')) {
            return self::mediaUrl($value);
        }

        if (preg_match('~^https?://~i', $value)) {
            return $value;
        }

        return asset(ltrim($value, '/'));
    }

    private static function mediaUrl(string $reference): string
    {
        [$container, $path] = array_pad(explode('::', $reference, 2), 2, '');
        if ($container !== '' && $path !== '') {
            return url('/media/'.implode('/', array_map('rawurlencode', explode('/', trim($path, '/')))));
        }

        return '';
    }
}
