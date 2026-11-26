<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class MediaController extends Controller
{
    public function show(string $path): Response
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');

        abort_if($path === '' || str_contains($path, '../'), 404);

        $cachePath = storage_path('app/media-cache/'.hash('sha256', $path));

        if (!is_file($cachePath)) {
            try {
                $disk = Storage::disk('google');
                abort_unless($disk->exists($path), 404);

                $stream = $disk->readStream($path);
                abort_unless(is_resource($stream), 404);

                if (!is_dir(dirname($cachePath))) {
                    mkdir(dirname($cachePath), 0755, true);
                }

                $destination = fopen($cachePath, 'wb');
                stream_copy_to_stream($stream, $destination);
                fclose($destination);
                fclose($stream);
            } catch (\Throwable) {
                abort(404);
            }
        }

        $etag = '"'.md5_file($cachePath).'"';
        $mime = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => mime_content_type($cachePath) ?: 'application/octet-stream',
        };
        $response = response()->file($cachePath, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'ETag' => $etag,
        ]);

        $response->isNotModified(request());

        return $response;
    }
}
