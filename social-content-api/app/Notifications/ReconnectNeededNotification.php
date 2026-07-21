<?php

namespace App\Notifications;

use App\Models\PlatformAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReconnectNeededNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param  'expiring_soon'|'expired'|'revoked'|'refresh_failed'  $reason
     */
    public function __construct(
        public PlatformAccount $account,
        public string $reason,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $platform = ucfirst($this->account->platform);
        $headline = match ($this->reason) {
            'expiring_soon' => "Your $platform connection expires soon",
            'expired' => "Your $platform connection has expired",
            'revoked' => "Your $platform connection was revoked",
            default => "We couldn't refresh your $platform connection",
        };

        return (new MailMessage)
            ->subject($headline)
            ->line("Account: {$this->account->account_name}")
            ->line('Scheduled posts to this account will fail until it is reconnected.')
            ->action('Reconnect now', rtrim(config('app.frontend_url'), '/').'/accounts');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'reconnect_needed',
            'reason' => $this->reason,
            'platform' => $this->account->platform,
            'platformAccountId' => $this->account->id,
            'accountName' => $this->account->account_name,
        ];
    }
}
