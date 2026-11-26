<?php

namespace App\Support;

use League\Flysystem\Config;
use League\Flysystem\FileAttributes;
use League\Flysystem\FilesystemAdapter;
use League\Flysystem\UnableToReadFile;
use League\Flysystem\UnableToWriteFile;
use RuntimeException;

class UnavailableGoogleDriveAdapter implements FilesystemAdapter
{
    public function fileExists(string $path): bool { return false; }
    public function directoryExists(string $path): bool { return false; }
    public function listContents(string $path, bool $deep): iterable { return []; }
    public function read(string $path): string { throw UnableToReadFile::fromLocation($path, 'Google Drive credentials are not configured.'); }
    public function readStream(string $path) { throw UnableToReadFile::fromLocation($path, 'Google Drive credentials are not configured.'); }
    public function write(string $path, string $contents, Config $config): void { throw UnableToWriteFile::atLocation($path, 'Google Drive credentials are not configured.'); }
    public function writeStream(string $path, $contents, Config $config): void { throw UnableToWriteFile::atLocation($path, 'Google Drive credentials are not configured.'); }
    public function delete(string $path): void { throw new RuntimeException('Google Drive credentials are not configured.'); }
    public function deleteDirectory(string $path): void { throw new RuntimeException('Google Drive credentials are not configured.'); }
    public function createDirectory(string $path, Config $config): void { throw new RuntimeException('Google Drive credentials are not configured.'); }
    public function setVisibility(string $path, string $visibility): void { throw new RuntimeException('Google Drive credentials are not configured.'); }
    public function visibility(string $path): FileAttributes { throw new RuntimeException('Google Drive credentials are not configured.'); }
    public function mimeType(string $path): FileAttributes { throw new RuntimeException('Google Drive credentials are not configured.'); }
    public function lastModified(string $path): FileAttributes { throw new RuntimeException('Google Drive credentials are not configured.'); }
    public function fileSize(string $path): FileAttributes { throw new RuntimeException('Google Drive credentials are not configured.'); }
    public function move(string $source, string $destination, Config $config): void { throw new RuntimeException('Google Drive credentials are not configured.'); }
    public function copy(string $source, string $destination, Config $config): void { throw new RuntimeException('Google Drive credentials are not configured.'); }
}
