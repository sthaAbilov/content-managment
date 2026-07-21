<?php

namespace App\Jobs;

use App\Models\PlatformAccount;
use App\Notifications\ReconnectNeededNotification;
use App\Services\TokenVault;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class RefreshTokenJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @var array<int, int> seconds */
    public array $backoff = [60, 300];

    public function __construct(public PlatformAccount $account)
    {
    }

    public function handle(TokenVault $vault): void
    {
        $vault->refresh($this->account);
    }

    public function failed(?Throwable $exception): void
    {
        $account = $this->account->fresh();

        if ($account && $account->expiry_notified_at === null) {
            $account->user->notify(new ReconnectNeededNotification($account, 'refresh_failed'));
            $account->update(['expiry_notified_at' => now()]);
        }
    }
}
