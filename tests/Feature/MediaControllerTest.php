<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaControllerTest extends TestCase
{
    public function test_it_serves_a_drive_image_from_the_local_cache(): void
    {
        Storage::fake('local');
        $disk = Storage::disk('local');
        $disk->put('sample.jpg', 'image-bytes');
        Storage::shouldReceive('disk')->with('google')->andReturn($disk);

        $response = $this->get('/media/sample.jpg');

        $response->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('Cache-Control', 'immutable, max-age=31536000, public')
            ->assertHeader('ETag');

        $cachedFile = storage_path('app/media-cache/'.hash('sha256', 'sample.jpg'));
        $this->assertFileExists($cachedFile);
        $this->assertSame('image-bytes', file_get_contents($cachedFile));
    }

    public function test_it_returns_404_when_the_drive_image_does_not_exist(): void
    {
        Storage::fake('local');
        $disk = Storage::disk('local');
        Storage::shouldReceive('disk')->with('google')->andReturn($disk);

        $this->get('/media/missing.jpg')->assertNotFound();
    }
}
