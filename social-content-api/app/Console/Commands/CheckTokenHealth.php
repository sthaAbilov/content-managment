<?php

namespace App\Console\Commands;

use App\Jobs\RefreshTokenJob;
use App\Models\PlatformAccount;
use App\Notifications\ReconnectNeededNotification;
use Illuminate\Console\Command;

class CheckTokenHealth extends Command
{
    protected $signature = 'tokens:check-health';

    protected $description = 'Proactively refresh expiring access tokens and notify when reconnection is needed';

    public function handle(): int
    {
        $refreshWindow = now()->addHours((int) config('platforms.token_refresh_window_hours', 24));

        // 1. Silently refreshable: has a refresh token, access token expiring soon
        PlatformAccount::query()
            ->whereNull('revoked_at')
            ->whereNotNull('refresh_token')
            ->whereNotNull('token_expires_at')
            ->where('token_expires_at', '<=', $refreshWindow)
            ->each(function (PlatformAccount $account) {
                RefreshTokenJob::dispatch($account);
                $this->line("Queued refresh: {$account->platform} / {$account->account_name}");
            });

        // 2. Needs the user: revoked, or the (refresh) token horizon is closing
        //    and we can't renew it ourselves — nag once per horizon
        PlatformAccount::query()
            ->whereNull('expiry_notified_at')
            ->with('user')
            ->get()
            ->filter(fn (PlatformAccount $account) => in_array($account->status, ['expiring_soon', 'expired', 'revoked'], true))
            ->each(function (PlatformAccount $account) {
                $account->user->notify(new ReconnectNeededNotification($account, $account->status));
                $account->update(['expiry_notified_at' => now()]);
                $this->line("Notified reconnect needed: {$account->platform} / {$account->account_name} ({$account->status})");
            });

        return self::SUCCESS;
    }
}
