<?php

namespace App\Support;

use League\Flysystem\UnableToReadFile;
use League\Flysystem\FileAttributes;
use Masbug\Flysystem\GoogleDriveAdapter as BaseGoogleDriveAdapter;
use Psr\Http\Message\ResponseInterface;
use Throwable;

/**
 * Uses Google's authenticated HTTP client for file downloads. This avoids the
 * adapter's raw TLS socket reader, which can return undecoded transfer data to
 * Statamic's image metadata and preview code.
 */
class GoogleDriveAdapter extends BaseGoogleDriveAdapter
{
    /**
     * Google Drive can return a missing or generic MIME type even when the
     * filename has a standard image extension. Statamic validates the MIME
     * type before it attempts to decode the downloaded image.
     */
    public function mimeType(string $path): FileAttributes
    {
        $attributes = parent::mimeType($path);
        $mimeType = self::canonicalImageMimeType($path) ?? $attributes->mimeType();

        return new FileAttributes(
            $attributes->path(),
            $attributes->fileSize(),
            $attributes->visibility(),
            $attributes->lastModified(),
            $mimeType,
            $attributes->extraMetadata(),
        );
    }

    public static function canonicalImageMimeType(string $path): ?string
    {
        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => null,
        };
    }

    public function readStream(string $location)
    {
        $path = $this->toVirtualPath($location, false, true);

        if (!$path) {
            throw UnableToReadFile::fromLocation($location, 'File was not found in Google Drive.');
        }

        $file = $this->getFileObject($path);

        if (!$file || $file->getMimeType() === self::DIRMIME) {
            throw UnableToReadFile::fromLocation($location, 'File was not found in Google Drive.');
        }

        try {
            $response = $this->service->files->get($file->getId(), [
                'alt' => 'media',
                'supportsAllDrives' => true,
            ]);
        } catch (Throwable $exception) {
            throw UnableToReadFile::fromLocation($location, 'Google Drive download failed.', $exception);
        }

        if (!$response instanceof ResponseInterface || $response->getStatusCode() >= 400) {
            throw UnableToReadFile::fromLocation($location, 'Google Drive returned an invalid file response.');
        }

        $body = $response->getBody();
        $stream = $body->detach();

        if (is_resource($stream)) {
            return $this->normalizeAssetMetadataStream($location, $stream);
        }

        $stream = fopen('php://temp', 'w+b');

        while (!$body->eof()) {
            fwrite($stream, $body->read(8192));
        }

        rewind($stream);

        return $this->normalizeAssetMetadataStream($location, $stream);
    }

    private function normalizeAssetMetadataStream(string $location, $stream)
    {
        $contents = stream_get_contents($stream);
        fclose($stream);

        $contents = self::normalizeMetadataContents($location, $contents === false ? '' : $contents);
        $normalizedStream = fopen('php://temp', 'w+b');
        fwrite($normalizedStream, $contents);
        rewind($normalizedStream);

        return $normalizedStream;
    }

    public static function normalizeMetadataContents(string $path, string $contents): string
    {
        $path = str_replace('\\', '/', trim($path, '/'));

        if (!preg_match('#(?:^|/)\.meta/[^/]+\.(jpg|jpeg|png|webp)\.yaml$#i', $path, $matches)) {
            return $contents;
        }

        $mimeType = self::canonicalImageMimeType('asset.'.$matches[1]);

        if (!$mimeType) {
            return $contents;
        }

        if (preg_match('/^mime_type\s*:/m', $contents)) {
            return preg_replace('/^mime_type\s*:\s*.*$/m', 'mime_type: '.$mimeType, $contents, 1) ?? $contents;
        }

        return rtrim($contents)."\nmime_type: {$mimeType}\n";
    }
}
