<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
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
        return $this->hasPasswordCredentials()
            || filled(config('services.vexere_tms.refresh_token'))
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

    public function hasPasswordCredentials(): bool
    {
        return filled(config('services.vexere_tms.username'))
            && filled(config('services.vexere_tms.password'));
    }

    public function canRenew(): bool
    {
        return $this->hasPasswordCredentials() || $this->hasRefreshToken();
    }

    public function usingWebsiteOAuth(): bool
    {
        return !$this->canRenew() && blank(config('services.vexere_tms.token'));
    }

    public function token(): string
    {
        if ($this->hasPasswordCredentials()) {
            $encrypted = Cache::get(self::ACCESS_CACHE_KEY);
            if (is_string($encrypted)) {
                try {
                    return Crypt::decryptString($encrypted);
                } catch (Throwable) {
                    Cache::forget(self::ACCESS_CACHE_KEY);
                }
            }

            return $this->authenticatePassword();
        }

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
        if ($this->hasPasswordCredentials()) {
            $this->invalidate();
            return $this->authenticatePassword();
        }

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

    private function authenticatePassword(): string
    {
        $username = config('services.vexere_tms.username');
        $password = config('services.vexere_tms.password');
        $deviceId = config('services.vexere_tms.device_id');
        if (!is_string($deviceId) || !preg_match('/^[a-f0-9]{32}$/i', $deviceId)) {
            throw new RuntimeException('TMS device ID is not configured.');
        }

        // Same BMS password grant and device fields as sms-api-server/Services/VeXeReAuthService.cs.
        $response = Http::acceptJson()
            ->asJson()
            ->withHeaders([
                'Accept-Language' => 'vi-VN',
                'Origin' => 'https://nhaxe.vexere.com',
                'Referer' => 'https://nhaxe.vexere.com/',
                'Origin-Request-Product' => 'bms',
                'Origin-Request-Id' => 'undefined-undefined-'.str_replace('-', '', (string) Str::uuid()).'-805',
                'ProductName' => 'bms',
                'X-Data-Mode' => 'RAW',
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36',
            ])
            ->connectTimeout(5)
            ->timeout(15)
            ->post(config('services.vexere_tms.oauth_url'), [
                'grant_type' => 'password',
                'username' => $username,
                'password' => $password,
                'device' => [
                    'screen' => '1920 x 1080',
                    'browser' => 'Chrome',
                    'browser_version' => '143.0.0.0',
                    'browser_major_version' => '143',
                    'os' => 'Windows',
                    'os_version' => '10',
                    'finger_id' => $deviceId,
                    'new_finger_id' => $deviceId,
                    'ip' => '127.0.0.1',
                ],
            ]);

        $accessToken = $response->json('access_token');
        if (!$response->successful() || !is_string($accessToken) || $accessToken === '') {
            throw new RuntimeException('Unable to authenticate TMS account.');
        }

        $expiresIn = max(1, (int) $response->json('expires_in', 3600) - 300);
        Cache::put(self::ACCESS_CACHE_KEY, Crypt::encryptString($accessToken), now()->addSeconds($expiresIn));

        return $accessToken;
    }
}
