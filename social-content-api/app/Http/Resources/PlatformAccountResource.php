<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\PlatformAccount
 */
class PlatformAccountResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'userId' => (string) $this->user_id,
            'platform' => $this->platform,
            'accountName' => $this->account_name,
            'accountId' => $this->account_id,
            'avatarUrl' => $this->avatar_url,
            'status' => $this->status,
            'tokenExpiresAt' => $this->token_expires_at?->toIso8601String(),
            'timezone' => $this->timezone,
        ];
    }
}
