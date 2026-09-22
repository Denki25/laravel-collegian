@php($activePage = '')
@extends('layouts.app')
@section('page_title', ($page->title ?? 'Article') . ' | CLSU Collegian')
@section('page_description', $page->summary ?? 'Campus stories from the official student publication of Central Luzon State University.')
@section('canonical_url', $page->url ?? url('/'))
@section('og_type', 'article')
@section('og_title', $page->title ?? 'CLSU Collegian Article')
@section('og_description', $page->summary ?? 'Campus stories from the official student publication of Central Luzon State University.')
@section('og_image', !empty($page->image) ? asset($page->image) : (!empty($page->featured_image) ? asset($page->featured_image) : asset('PHOTOS/NEWS/news3.jpg')))
@section('twitter_title', $page->title ?? 'CLSU Collegian Article')
@section('twitter_description', $page->summary ?? 'Campus stories from the official student publication of Central Luzon State University.')
@section('twitter_image', !empty($page->image) ? asset($page->image) : (!empty($page->featured_image) ? asset($page->featured_image) : asset('PHOTOS/NEWS/news3.jpg')))
@section('body_class', 'article-page')

@section('content')
    <main class="article-main">
        <article class="article-content">
            <nav class="article-breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ url('/' . strtolower($page->category ?? 'news')) }}">{{ $articleCategory }}</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Article</span>
            </nav>
            <header class="article-header">
                <span class="article-category feature-category">
                    {{ $articleCategory }}
                </span>
                <h1>{{ $page->title ?? 'Untitled Article' }}</h1>
                @if ($articleSummary !== '')
                    <p class="article-summary">{{ $articleSummary }}</p>
                @endif
                <div class="article-meta">
                    <span class="date">{{ $articleDate }}</span>
                    <span class="read-time">{{ $page->readTime ?? $page->read_time ?? '2 min read' }}</span>
                </div>
                @if (!empty($page->authorLine) || !empty($page->byline) || !empty($page->author))
                    <div class="article-credits">
                        {{ $page->authorLine ?? $page->byline ?? $page->author }}
                    </div>
                @endif
            </header>

            <div class="share-section article-share-section">
                <span class="share-label">Share</span>
                <div class="share-buttons">
                    <button class="share-btn" data-platform="copy" type="button" aria-label="Copy share link">Copy link</button>
                    <button class="share-btn" data-platform="facebook" type="button" aria-label="Share on Facebook">Facebook</button>
                    <button class="share-btn" data-platform="twitter" type="button" aria-label="Share on X">X</button>
                </div>
                <p class="share-feedback" id="shareFeedback" aria-live="polite"></p>
            </div>

            @if (count($articleImages) > 0)
                <figure class="featured-image article-featured-figure">
                    <div class="article-image-carousel" data-carousel-total="{{ count($articleImages) }}" tabindex="0" aria-label="Article images">
                        <div class="article-image-carousel-stage">
                            @foreach ($articleImages as $index => $image)
                                <div class="article-image-slide{{ $index === 0 ? ' active' : '' }}" data-slide-index="{{ $index }}" aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                                    <img src="{{ asset($image['src']) }}" alt="{{ $image['alt'] ?: ($page->title ?? 'Article image') }}" loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                                    @if ($image['caption'])
                                        <div class="article-image-slide-caption">{{ $image['caption'] }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        @if (count($articleImages) > 1)
                            <button type="button" class="article-carousel-arrow article-carousel-arrow-left" data-carousel-prev aria-label="Previous image">
                                <span aria-hidden="true">&#8592;</span>
                            </button>
                            <button type="button" class="article-carousel-arrow article-carousel-arrow-right" data-carousel-next aria-label="Next image">
                                <span aria-hidden="true">&#8594;</span>
                            </button>
                            <div class="article-carousel-counter"><span id="articleCarouselCurrent">1</span><span>/</span><span id="articleCarouselTotal">{{ count($articleImages) }}</span></div>
                            <div class="article-carousel-dots" aria-label="Choose article image">
                                @foreach ($articleImages as $index => $image)
                                    <button type="button" class="article-carousel-dot{{ $index === 0 ? ' active' : '' }}" data-slide-index="{{ $index }}" aria-label="View image {{ $index + 1 }} of {{ count($articleImages) }}" aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    @php($caption = (string) ($page->imageCaption ?? $page->caption ?? ''))
                    <figcaption{{ $caption === '' ? ' hidden' : '' }}>{{ $caption }}</figcaption>
                </figure>
            @endif

            <div class="article-body">
                {!! $page->content !!}
            </div>
        </article>

        <aside class="article-sidebar">
            <section class="related-articles" aria-labelledby="relatedArticlesHeading">
                <div class="sidebar-heading-row">
                    <div>
                        <p class="sidebar-kicker">From the newsroom</p>
                        <h2 id="relatedArticlesHeading">Related Articles</h2>
                    </div>
                    <a class="sidebar-view-all" href="{{ url('/news') }}">View all <span aria-hidden="true">&#8594;</span></a>
                </div>
                <div class="related-list">
                    @forelse ($relatedArticles as $related)
                        <a class="related-card" href="{{ url('/article/' . $related['slug']) }}">
                            @if ($related['image'])
                                <img src="{{ asset($related['image']) }}" alt="{{ $related['imageAlt'] ?: $related['title'] }}" loading="lazy">
                            @else
                                <span class="related-thumb-placeholder" aria-hidden="true">NEWS</span>
                            @endif
                            <span class="related-content">
                                <span class="related-category">NEWS</span>
                                <span class="related-title">{{ $related['title'] }}</span>
                                <time datetime="{{ $related['date'] }}">{{ $related['date'] }}</time>
                            </span>
                        </a>
                    @empty
                        <p class="related-empty">No other news articles are available.</p>
                    @endforelse
                </div>
            </section>
        </aside>
    </main>
@endsection
