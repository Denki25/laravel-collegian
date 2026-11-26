<?php

namespace Tests\Unit;

use App\Support\ArticleImage;
use Tests\TestCase;

class ArticleImageTest extends TestCase
{
    public function test_legacy_photo_paths_still_use_the_public_asset_url(): void
    {
        $this->assertSame(asset('PHOTOS/NEWS/news16.jpg'), ArticleImage::url('PHOTOS/NEWS/news16.jpg'));
    }

    public function test_statamic_asset_references_use_the_local_media_route(): void
    {
        $this->assertSame(url('/media/feature%20photo.jpg'), ArticleImage::url('article_photos::feature photo.jpg'));
    }

    public function test_empty_values_return_an_empty_url(): void
    {
        $this->assertSame('', ArticleImage::url(null));
    }
}
