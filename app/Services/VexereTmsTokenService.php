<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class VexereTmsTokenService
{
    private const ACCESS_CACHE_KEY = 'vexere_tms.access_token';
    private const REFRESH_CACHE_KEY = 'vexere_tms.refresh_token';

    public function __construct(private VexereTripService $trips)
    {
    }

    public function configured(): bool
    {
        return filled(config('services.vexere_tms.refresh_token'))
            || filled(config('services.vexere_tms.token'))
            || (
                filled(config('services.vexere.client_id'))
                && filled(config('services.vexere.client_secret'))
            );
    }

    public function hasRefreshToken(): bool
    {
        return filled(config('services.vexere_tms.refresh_token'));
    }

    public function usingWebsiteOAuth(): bool
    {
        return !$this->hasRefreshToken() && blank(config('services.vexere_tms.token'));
    }

    public function token(): string
    {
        if ($this->hasRefreshToken()) {
            $encrypted = Cache::get(self::ACCESS_CACHE_KEY);
            if (is_string($encrypted)) {
                try {
                    return Crypt::decryptString($encrypted);
                } catch (Throwable) {
                    Cache::forget(self::ACCESS_CACHE_KEY);
                }
            }

            return $this->refresh();
        }

        $token = config('services.vexere_tms.token');
        if (is_string($token) && trim($token) !== '') {
            return trim($token);
        }

        // Reuse the existing website OAuth client_credentials flow when no TMS
        // session token is configured. VeXeRe may still deny this token on TMS.
        return $this->trips->accessToken();
    }

    public function refresh(): string
    {
        if (!$this->hasRefreshToken()) {
            throw new RuntimeException('TMS refresh token is not configured.');
        }

        $refreshToken = config('services.vexere_tms.refresh_token');
        $encrypted = Cache::get(self::REFRESH_CACHE_KEY);
        if (is_string($encrypted)) {
            try {
                $refreshToken = Crypt::decryptString($encrypted);
            } catch (Throwable) {
                Cache::forget(self::REFRESH_CACHE_KEY);
            }
        }

        $response = Http::acceptJson()
            ->asJson()
            ->withHeaders([
                'productname' => 'bms',
                'origin-request-product' => 'bms',
            ])
            ->connectTimeout(5)
            ->timeout(15)
            ->post(config('services.vexere_tms.oauth_url'), [
                'grant_type' => 'refresh_token',
                'refresh_token' => $refreshToken,
            ]);

        $accessToken = $response->json('access_token');
        if (!$response->successful() || !is_string($accessToken) || $accessToken === '') {
            throw new RuntimeException('Unable to refresh TMS token.');
        }

        $expiresIn = max(1, (int) $response->json('expires_in', 3600) - 300);
        Cache::put(self::ACCESS_CACHE_KEY, Crypt::encryptString($accessToken), now()->addSeconds($expiresIn));

        $nextRefreshToken = $response->json('refresh_token');
        if (is_string($nextRefreshToken) && $nextRefreshToken !== '') {
            // Refresh tokens may rotate. Cache the new one encrypted; never expose it to the browser.
            Cache::put(self::REFRESH_CACHE_KEY, Crypt::encryptString($nextRefreshToken), now()->addDays(30));
        }

        return $accessToken;
    }

    public function invalidate(): void
    {
        Cache::forget(self::ACCESS_CACHE_KEY);
    }
}
