<?php

namespace Tests\Unit;

use App\Support\GoogleDriveAdapter;
use Google\Service\Drive\DriveFile;
use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

class GoogleDriveAdapterTest extends TestCase
{
    public function test_mime_type_for_supported_image_extensions_is_normalized_for_statamic(): void
    {
        $this->assertSame('image/jpeg', GoogleDriveAdapter::canonicalImageMimeType('infographics1.jpg'));
        $this->assertSame('image/jpeg', GoogleDriveAdapter::canonicalImageMimeType('photo.JPEG'));
        $this->assertSame('image/png', GoogleDriveAdapter::canonicalImageMimeType('photo.png'));
        $this->assertSame('image/webp', GoogleDriveAdapter::canonicalImageMimeType('photo.webp'));
        $this->assertNull(GoogleDriveAdapter::canonicalImageMimeType('notes.txt'));
    }

    public function test_it_corrects_stored_metadata_for_legacy_drive_images(): void
    {
        $metadata = "mime_type: application/octet-stream\nwidth: 1200\nheight: 800\n";

        $corrected = GoogleDriveAdapter::normalizeMetadataContents('.meta/infographics1.jpg.yaml', $metadata);

        $this->assertStringContainsString("mime_type: image/jpeg\n", $corrected);
        $this->assertStringContainsString("width: 1200\n", $corrected);
        $this->assertStringContainsString("height: 800\n", $corrected);
    }

    public function test_read_stream_uses_the_authenticated_drive_response_body(): void
    {
        $response = new Response(200, [], 'image-content');
        $service = new class($response)
        {
            public $files;

            public function __construct($response)
            {
                $this->files = new class($response)
                {
                    public function __construct(private $response) {}

                    public function get(string $id, array $options)
                    {
                        return $this->response;
                    }
                };
            }
        };

        $file = new DriveFile();
        $file->setId('test-file-id');
        $file->setMimeType('image/jpeg');

        $adapter = new class($service, $file) extends GoogleDriveAdapter
        {
            public function __construct($service, private DriveFile $file)
            {
                $this->service = $service;
            }

            protected function toVirtualPath($displayPath, $makeFullVirtualPath = true, $returnFirstItem = false)
            {
                return $displayPath;
            }

            public function getFileObject($path, $checkDir = false)
            {
                return $this->file;
            }
        };

        $stream = $adapter->readStream('news1.jpg');

        $this->assertSame('image-content', stream_get_contents($stream));
        fclose($stream);
    }
}
