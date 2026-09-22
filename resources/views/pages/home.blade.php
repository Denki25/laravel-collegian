@php($activePage = 'home')
@extends('layouts.app')
@section('page_title', 'CLSU Collegian | The Official Student Publication of CLSU')
@section('page_description', 'Official student publication of Central Luzon State University featuring news, features, opinion, sports, literary, multimedia, and archives.')
@section('canonical_url', url('/?v=2'))
@section('og_title', 'CLSU Collegian | The Official Student Publication of CLSU')
@section('og_description', 'Official student publication of Central Luzon State University featuring news, features, opinion, sports, literary, multimedia, and archives.')
@section('body_class', 'home-page')
@section('preheader')
    @include('partials.breaking-ticker')
@endsection

@section('content')
    <main>
        <section class="hero">
            <div class="container">
                <div class="home-editorial-layout">
                    <div class="home-feature-column">
                        <nav class="home-breadcrumbs" aria-label="Homepage breadcrumb">
                            <a href="{{ url('/') }}">Home</a>
                            <span aria-hidden="true">/</span>
                            <span>Latest news</span>
                        </nav>
                        <div class="featured-carousel" id="heroImageWrapper" tabindex="0" role="region" aria-roledescription="carousel" aria-label="Featured articles">
                            <div class="featured-carousel-overlay">
                                <div class="featured-carousel-copy">
                                    <div class="featured-carousel-eyebrow-row">
                                        <span class="hero-category" id="heroCategory">NEWS</span>
                                        <span class="hero-date" id="heroDate"></span>
                                    </div>
                                    <h2><a href="{{ url('/article') }}" id="heroLink"><span id="heroTitle">CLSU Collegian</span></a></h2>
                                </div>

                                <div class="featured-carousel-meta-area" aria-label="Featured story details">
                                    <div class="featured-carousel-author" id="heroAuthorBlock">
                                        <div class="featured-carousel-byline-wrap">
                                            <p class="featured-carousel-byline" id="heroByline"></p>
                                            <p class="featured-carousel-meta-line">
                                                <span id="heroReadTime"></span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="carousel-share-buttons" id="heroShareButtons"></div>
                                </div>
                            </div>

                            <div class="featured-carousel-viewport">
                                <div class="featured-carousel-track" id="heroSlideMedia" aria-live="polite">
                                    <div class="featured-carousel-slide featured-carousel-slide--fallback" aria-hidden="true">
                                        <div class="hero-placeholder"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="featured-carousel-tagline" aria-hidden="true">
                                <span>PEOPLE.</span>
                                <span>PROGRESS.</span>
                                <span>A GREATER TOMORROW.</span>
                            </div>

                            <button type="button" class="hero-carousel-arrow hero-carousel-arrow-left" id="heroPrevButton" aria-label="Show previous featured article">&#10094;</button>
                            <button type="button" class="hero-carousel-arrow hero-carousel-arrow-right" id="heroNextButton" aria-label="Show next featured article">&#10095;</button>
                            <div class="hero-carousel-dots" id="heroCarouselDots" aria-label="Featured article carousel"></div>
                        </div>
                    </div>

                    <aside class="home-editorial-sidebar">
                        <section class="home-sidebar-section" aria-labelledby="homeRelatedHeading">
                            <div class="home-sidebar-heading">
                                <h2 id="homeRelatedHeading">Related Articles</h2>
                                <a href="{{ url('/news') }}">View all <span aria-hidden="true">&#8594;</span></a>
                            </div>
                            <div class="home-related-list" id="homeRelatedList"></div>
                        </section>
                        <section class="home-sidebar-section home-trending-section" aria-labelledby="homeTrendingHeading">
                            <h2 id="homeTrendingHeading">Trending Now</h2>
                            <div class="home-trending-list" id="homeTrendingList"></div>
                        </section>
                    </aside>
                </div>
            </div>
        </section>

        <section class="latest-articles" id="news">
            <div class="container">
                <h2>Latest Articles</h2>
                <div class="articles-grid" id="articlesGrid"></div>
            </div>
        </section>

        <section class="multimedia" id="multimedia">
            <div class="container">
                <div class="section-heading">
                    <h2>Latest Videos</h2>
                    <a href="{{ url('/multimedia') }}" class="section-link">View all videos</a>
                </div>
                <div class="videos-grid" id="homeMultimediaGrid"></div>
            </div>
        </section>

        <section class="issues-section" id="issues">
            <div class="container">
                <div class="section-heading">
                    <h2>Latest Archive</h2>
                    <a href="{{ url('/issues') }}" class="section-link">Browse archives</a>
                </div>
                <div class="issues-grid" id="homeIssuesGrid"></div>
            </div>
        </section>
    </main>
@endsection
