<?php

namespace App\Support;

use Google\Client as GoogleClient;
use Google\Service\Drive;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class GoogleDriveOAuthClientFactory
{
    public function make(array $config, ?GoogleClient $client = null): GoogleClient
    {
        $clientId = (string) ($config['client_id'] ?? '');
        $clientSecret = (string) ($config['client_secret'] ?? '');
        $refreshToken = (string) ($config['refresh_token'] ?? '');

        if ($clientId === '' || $clientSecret === '' || $refreshToken === '') {
            throw new RuntimeException('Google Drive OAuth requires a client ID, client secret, and refresh token.');
        }

        $client ??= new GoogleClient();
        $client->setApplicationName(config('app.name'));
        $client->setClientId($clientId);
        $client->setClientSecret($clientSecret);
        $client->setScopes([Drive::DRIVE]);

        $cacheKey = 'google-drive:oauth:'.hash('sha256', $clientId.'|'.$refreshToken);
        $token = Cache::get($cacheKey);

        if (!is_array($token) || empty($token['access_token'])) {
            $token = $client->fetchAccessTokenWithRefreshToken($refreshToken);

            if (isset($token['error'])) {
                $description = (string) ($token['error_description'] ?? '');
                $description = str_replace([$clientId, $clientSecret, $refreshToken], '[redacted]', $description);
                $message = 'Google Drive OAuth token request failed: '.$token['error'];

                if ($description !== '') {
                    $message .= ': '.$description;
                }

                throw new RuntimeException($message);
            }

            if (empty($token['access_token'])) {
                throw new RuntimeException('Google Drive OAuth token request returned no access token.');
            }

            $token['refresh_token'] = $refreshToken;
            $ttl = max(1, (int) ($token['expires_in'] ?? 3600) - 60);
            Cache::put($cacheKey, $token, now()->addSeconds($ttl));
        }

        $client->setAccessToken($token);

        return $client;
    }
}
