<?php

namespace Tests\Unit;

use App\Support\GoogleDriveOAuthClientFactory;
use Google\Client as GoogleClient;
use Google\Service\Drive;
use Illuminate\Support\Facades\Cache;
use RuntimeException;
use Tests\TestCase;

class GoogleDriveOAuthClientFactoryTest extends TestCase
{
    public function test_it_fetches_and_caches_an_oauth_access_token_with_drive_scope(): void
    {
        $config = $this->oauthConfig();
        $client = \Mockery::mock(GoogleClient::class);
        $client->shouldReceive('setApplicationName')->once();
        $client->shouldReceive('setClientId')->once()->with($config['client_id']);
        $client->shouldReceive('setClientSecret')->once()->with($config['client_secret']);
        $client->shouldReceive('setScopes')->once()->with([Drive::DRIVE]);
        $client->shouldReceive('fetchAccessTokenWithRefreshToken')->once()->with($config['refresh_token'])
            ->andReturn(['access_token' => 'access-token', 'expires_in' => 3600]);
        $client->shouldReceive('setAccessToken')->once()->with([
            'access_token' => 'access-token',
            'expires_in' => 3600,
            'refresh_token' => $config['refresh_token'],
        ]);

        Cache::shouldReceive('get')->once()->andReturn(null);
        Cache::shouldReceive('put')->once()->withArgs(fn ($key, $token, $expires) =>
            str_starts_with($key, 'google-drive:oauth:')
            && $token['access_token'] === 'access-token'
            && $token['refresh_token'] === $config['refresh_token']
            && $expires->greaterThan(now())
        );

        $result = (new GoogleDriveOAuthClientFactory())->make($config, $client);

        $this->assertSame($client, $result);
    }

    public function test_it_uses_the_cached_access_token_without_refreshing(): void
    {
        $config = $this->oauthConfig();
        $cached = ['access_token' => 'cached-access-token', 'refresh_token' => $config['refresh_token']];
        $client = \Mockery::mock(GoogleClient::class);
        $client->shouldReceive('setApplicationName')->once();
        $client->shouldReceive('setClientId')->once();
        $client->shouldReceive('setClientSecret')->once();
        $client->shouldReceive('setScopes')->once();
        $client->shouldNotReceive('fetchAccessTokenWithRefreshToken');
        $client->shouldReceive('setAccessToken')->once()->with($cached);
        Cache::shouldReceive('get')->once()->andReturn($cached);
        Cache::shouldNotReceive('put');

        (new GoogleDriveOAuthClientFactory())->make($config, $client);
    }

    public function test_it_reports_oauth_errors_without_exposing_credentials(): void
    {
        $config = $this->oauthConfig();
        $client = \Mockery::mock(GoogleClient::class);
        $client->shouldReceive('setApplicationName')->once();
        $client->shouldReceive('setClientId')->once();
        $client->shouldReceive('setClientSecret')->once();
        $client->shouldReceive('setScopes')->once();
        $client->shouldReceive('fetchAccessTokenWithRefreshToken')->once()->andReturn([
            'error' => 'invalid_grant',
            'error_description' => 'Expired token for '.$config['refresh_token'],
        ]);
        Cache::shouldReceive('get')->once()->andReturn(null);
        Cache::shouldNotReceive('put');

        try {
            (new GoogleDriveOAuthClientFactory())->make($config, $client);
            $this->fail('Expected the OAuth error to be raised.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('invalid_grant', $exception->getMessage());
            $this->assertStringContainsString('Expired token', $exception->getMessage());
            $this->assertStringNotContainsString($config['client_secret'], $exception->getMessage());
            $this->assertStringNotContainsString($config['refresh_token'], $exception->getMessage());
        }
    }

    private function oauthConfig(): array
    {
        return [
            'client_id' => 'client-id-secret.apps.googleusercontent.com',
            'client_secret' => 'private-client-secret',
            'refresh_token' => 'private-refresh-token',
        ];
    }
}
