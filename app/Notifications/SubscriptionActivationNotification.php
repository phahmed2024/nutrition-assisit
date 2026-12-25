<?php

namespace App\Notifications;

use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SubscriptionActivationNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Subscription $subscription
    ) {}

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'subscription_activation',
            'subscription_id' => $this->subscription->id,
            'user_id' => $this->subscription->user_id,
            'sender_role' => 'user',
            'message' => "{$this->subscription->user->name} has requested subscription activation and payment is pending.",
        ];
    }
}