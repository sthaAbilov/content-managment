<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id', 'platform', 'account_id', 'account_name', 'avatar_url',
    'access_token', 'refresh_token', 'token_expires_at',
    'refresh_token_expires_at', 'scopes', 'timezone',
    'revoked_at', 'last_refresh_failed_at', 'expiry_notified_at',
])]
#[Hidden(['access_token', 'refresh_token'])]
class PlatformAccount extends Model
{
    use HasUlids;

    protected function casts(): array
    {
        return [
            'access_token' => 'encrypted',
            'refresh_token' => 'encrypted',
            'scopes' => 'array',
            'token_expires_at' => 'datetime',
            'refresh_token_expires_at' => 'datetime',
            'revoked_at' => 'datetime',
            'last_refresh_failed_at' => 'datetime',
            'expiry_notified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Derived, never stored — avoids drift between stored state and reality.
     * connected | expiring_soon | expired | revoked
     */
    protected function status(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->revoked_at !== null) {
                return 'revoked';
            }

            $expiresAt = $this->token_expires_at;

            // A usable refresh token means we can renew silently; only the
            // refresh token's own horizon matters for user-facing health.
            if ($this->refresh_token !== null) {
                $horizon = $this->refresh_token_expires_at;
                if ($horizon === null) {
                    return 'connected';
                }
                $expiresAt = $horizon;
            }

            if ($expiresAt === null) {
                return 'connected';
            }
            if ($expiresAt->isPast()) {
                return 'expired';
            }
            if ($expiresAt->lte(now()->addDays((int) config('platforms.token_expiry_warning_days', 7)))) {
                return 'expiring_soon';
            }

            return 'connected';
        });
    }

    public function scopeOwnedBy($query, User $user)
    {
        return $query->where('user_id', $user->id);
    }
}
