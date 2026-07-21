<?php

namespace App\Services;

use App\Models\PlatformAccount;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use RuntimeException;

/**
 * Encrypted token storage + refresh orchestration.
 * Tokens never leave this layer except to platform API clients.
 */
class TokenVault
{
    /**
     * Upsert a platform account from a completed OAuth flow.
     */
    public function storeFromSocialite(User $user, string $platform, SocialiteUser $socialiteUser): PlatformAccount
    {
        $expiresIn = $socialiteUser->expiresIn ?? null;

        // SocialiteProviders exposes the raw token response; TikTok reports
        // its rotating refresh token's own expiry there.
        $raw = property_exists($socialiteUser, 'accessTokenResponseBody')
            ? (array) $socialiteUser->accessTokenResponseBody
            : [];
        $refreshExpiresIn = $raw['refresh_expires_in'] ?? null;

        $account = PlatformAccount::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'platform' => $platform,
                'account_id' => (string) $socialiteUser->getId(),
            ],
            [
                'account_name' => $socialiteUser->getName()
                    ?: $socialiteUser->getNickname()
                    ?: 'Unnamed account',
                'avatar_url' => $socialiteUser->getAvatar(),
                'access_token' => $socialiteUser->token,
                // Google omits the refresh token on re-consent unless prompt=consent;
                // never overwrite a stored refresh token with null.
                'refresh_token' => $socialiteUser->refreshToken ?? null,
                'token_expires_at' => $expiresIn ? now()->addSeconds((int) $expiresIn) : null,
                'refresh_token_expires_at' => $refreshExpiresIn ? now()->addSeconds((int) $refreshExpiresIn) : null,
                'scopes' => config("platforms.$platform.scopes"),
                'revoked_at' => null,
                'last_refresh_failed_at' => null,
                'expiry_notified_at' => null,
            ],
        );

        if ($socialiteUser->refreshToken === null && $account->wasChanged('refresh_token')) {
            // Restore the previous refresh token if the provider omitted it
            $account->forceFill(['refresh_token' => $account->getOriginal('refresh_token')])->save();
        }

        return $account->refresh();
    }

    /**
     * Return a currently-valid access token, refreshing first if needed.
     * Publishers (Phase 3) call this instead of touching the model.
     */
    public function usableAccessToken(PlatformAccount $account): string
    {
        if ($account->token_expires_at?->lte(now()->addMinutes(5))) {
            $this->refresh($account);
        }

        return $account->access_token;
    }

    /**
     * Refresh the access token. Throws on failure; marks the account revoked
     * when the platform says the grant itself is dead.
     */
    public function refresh(PlatformAccount $account): PlatformAccount
    {
        if ($account->refresh_token === null) {
            throw new RuntimeException("No refresh token for {$account->platform} account {$account->id}");
        }

        return match ($account->platform) {
            'youtube' => $this->refreshGoogle($account),
            'tiktok' => $this->refreshTikTok($account),
            default => throw new RuntimeException("Refresh not implemented for {$account->platform}"),
        };
    }

    private function refreshGoogle(PlatformAccount $account): PlatformAccount
    {
        $response = Http::asForm()->post(config('platforms.youtube.token_endpoint'), [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'refresh_token' => $account->refresh_token,
            'grant_type' => 'refresh_token',
        ]);

        if ($response->failed()) {
            // invalid_grant = user revoked access or refresh token expired
            if ($response->json('error') === 'invalid_grant') {
                $account->update(['revoked_at' => now(), 'last_refresh_failed_at' => now()]);
            } else {
                $account->update(['last_refresh_failed_at' => now()]);
            }
            throw new RuntimeException("Google token refresh failed: {$response->body()}");
        }

        $account->update([
            'access_token' => $response->json('access_token'),
            'token_expires_at' => now()->addSeconds((int) $response->json('expires_in', 3600)),
            'last_refresh_failed_at' => null,
            'expiry_notified_at' => null,
        ]);

        return $account;
    }

    private function refreshTikTok(PlatformAccount $account): PlatformAccount
    {
        $response = Http::asForm()->post(config('platforms.tiktok.token_endpoint'), [
            'client_key' => config('services.tiktok.client_id'),
            'client_secret' => config('services.tiktok.client_secret'),
            'refresh_token' => $account->refresh_token,
            'grant_type' => 'refresh_token',
        ]);

        $accessToken = $response->json('access_token');

        if ($response->failed() || ! $accessToken) {
            $error = $response->json('error') ?? $response->json('error_description') ?? $response->body();
            if (in_array($response->json('error'), ['invalid_grant', 'invalid_request'], true)) {
                $account->update(['revoked_at' => now(), 'last_refresh_failed_at' => now()]);
            } else {
                $account->update(['last_refresh_failed_at' => now()]);
            }
            throw new RuntimeException("TikTok token refresh failed: {$error}");
        }

        $account->update([
            'access_token' => $accessToken,
            'token_expires_at' => now()->addSeconds((int) $response->json('expires_in', 86400)),
            // TikTok rotates refresh tokens — always store the new one
            'refresh_token' => $response->json('refresh_token', $account->refresh_token),
            'refresh_token_expires_at' => $response->json('refresh_expires_in')
                ? now()->addSeconds((int) $response->json('refresh_expires_in'))
                : $account->refresh_token_expires_at,
            'last_refresh_failed_at' => null,
            'expiry_notified_at' => null,
        ]);

        return $account;
    }
}
