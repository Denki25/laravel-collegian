<?php

namespace App\Http\Controllers;

use Statamic\Facades\Entry;
use Illuminate\Support\Str;
use App\Support\ArticleImage;

class ArticleController extends Controller
{
    public function show(?string $slug = null)
    {
        if (!$slug) {
            return view('pages.article');
        }

        $slug = Str::slug(rawurldecode($slug));

        $entry = Entry::query()
            ->where('collection', 'articles')
            ->where('slug', $slug)
            ->whereStatus('published')
            ->first();

        if (!$entry) {
            $view = "articles.{$slug}";

            abort_unless(view()->exists($view), 404);

            return view($view);
        }

        $imageValue = data_get($entry, 'image') ?: data_get($entry, 'featured_image');
        $images = collect(data_get($entry, 'images', []))
            ->map(function ($image) {
                if (is_string($image)) {
                    return ['src' => ArticleImage::url($image), 'alt' => '', 'caption' => ''];
                }

                return [
                    'src' => ArticleImage::url(data_get($image, 'src', data_get($image, 'image', data_get($image, 'url', $image)))),
                    'alt' => (string) data_get($image, 'alt', data_get($image, 'imageAlt', '')),
                    'caption' => (string) data_get($image, 'caption', data_get($image, 'description', '')),
                ];
            })
            ->filter(fn (array $image) => $image['src'] !== '')
            ->values();

        if ($images->isEmpty() && $imageValue) {
            $images = collect([[
                'src' => ArticleImage::url($imageValue),
                'alt' => (string) data_get($entry, 'imageAlt', data_get($entry, 'image_alt', data_get($entry, 'title', ''))),
                'caption' => '',
            ]]);
        }

        $relatedArticles = Entry::query()
            ->where('collection', 'articles')
            ->whereStatus('published')
            ->get()
            ->filter(function ($related) use ($slug) {
                return (string) data_get($related, 'slug') !== $slug
                    && strtolower((string) data_get($related, 'category')) === 'news';
            })
            ->sortByDesc(function ($related) {
                $date = data_get($related, 'date');

                return $date instanceof \Carbon\CarbonInterface ? $date->timestamp : strtotime((string) $date);
            })
            ->take(3)
            ->map(function ($related) {
                $relatedImage = data_get($related, 'image') ?: data_get($related, 'featured_image');

                return [
                    'slug' => (string) data_get($related, 'slug'),
                    'title' => (string) data_get($related, 'title'),
                    'date' => data_get($related, 'date') instanceof \Carbon\CarbonInterface
                        ? data_get($related, 'date')->format('F j, Y')
                        : (string) data_get($related, 'date'),
                    'image' => ArticleImage::url($relatedImage),
                    'imageAlt' => (string) data_get($related, 'imageAlt', data_get($related, 'title', '')),
                ];
            })
            ->values()
            ->all();

        return view('articles.show', [
            'page' => $entry,
            'articleImages' => $images->all(),
            'relatedArticles' => $relatedArticles,
            'articleDate' => data_get($entry, 'date') instanceof \Carbon\CarbonInterface
                ? data_get($entry, 'date')->format('F j, Y')
                : (string) data_get($entry, 'date', ''),
            'articleCategory' => strtoupper((string) data_get($entry, 'displayCategory', data_get($entry, 'category', 'Article'))),
            'articleSummary' => trim((string) data_get($entry, 'summary', '')),
        ]);
    }
}
