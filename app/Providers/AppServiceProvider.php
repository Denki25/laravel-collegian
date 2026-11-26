<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\Filesystem;
use Google\Client as GoogleClient;
use Google\Auth\HttpHandler\HttpClientCache;
use Google\Service\Drive;
use GuzzleHttp\Client as HttpClient;
use Illuminate\Filesystem\FilesystemAdapter;
use App\Support\UnavailableGoogleDriveAdapter;
use App\Support\GoogleDriveAdapter;
use App\Support\GoogleDriveOAuthClientFactory;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Statamic\Facades\CP\Nav::extend(function ($nav): void {
            $nav->remove('Content', 'Navigation')
                ->remove('Content', 'Taxonomies')
                ->remove('Content', 'Globals')
                ->remove('Fields', 'Fieldsets')
                ->remove('Tools', 'Forms');
        });

        Storage::extend('google', function ($app, array $config) {
            $credentials = $config['service_account'] ?? null;
            $oauth = [
                'client_id' => $config['client_id'] ?? '',
                'client_secret' => $config['client_secret'] ?? '',
                'refresh_token' => $config['refresh_token'] ?? '',
            ];
            $configuredOAuthValues = array_filter($oauth, fn ($value) => is_string($value) && $value !== '');

            if (count($configuredOAuthValues) > 0 && count($configuredOAuthValues) < 3) {
                throw new \RuntimeException('Google Drive OAuth is partially configured. Set GOOGLE_DRIVE_CLIENT_ID, GOOGLE_DRIVE_CLIENT_SECRET, and GOOGLE_DRIVE_REFRESH_TOKEN.');
            }

            if ((!$credentials && count($configuredOAuthValues) === 0) || empty($config['folder_id'])) {
                $adapter = new UnavailableGoogleDriveAdapter();

                return new FilesystemAdapter(new Filesystem($adapter), $adapter, $config);
            }

            $client = new GoogleClient();
            $client->setApplicationName(config('app.name'));

            $caBundle = $config['ca_bundle'] ?? null;
            if (is_string($caBundle) && is_file($caBundle)) {
                $httpClient = new HttpClient([
                    'verify' => $caBundle,
                    'http_errors' => false,
                ]);

                $client->setHttpClient($httpClient);
                HttpClientCache::setHttpClient($httpClient);
            }

            if (count($configuredOAuthValues) === 3) {
                $client = $app->make(GoogleDriveOAuthClientFactory::class)->make($oauth, $client);
            } else {
                $client->setAuthConfig($credentials);
                $client->setScopes([Drive::DRIVE]);
            }

            $adapter = new GoogleDriveAdapter(new Drive($client), '/', ['sharedFolderId' => $config['folder_id']]);
            $filesystem = new Filesystem($adapter);

            return new FilesystemAdapter($filesystem, $adapter, $config);
        });

        if (app()->environment('production')) {
            URL::useOrigin(config('app.url'));
            URL::forceHttps();
        }
    }
}
