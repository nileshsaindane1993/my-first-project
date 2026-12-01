<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use InertiaUI\Notifications\Concerns\InteractsWithInbox;
use InertiaUI\Notifications\InboxMessage;
use InertiaUI\Notifications\ToastAction;

class UserCreated extends Notification
{
    use InteractsWithInbox, Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public readonly string $userName,
        public readonly int $userId,
    )
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['inbox'];
    }

    /**
     * Get the inbox representation of the notification.
     */
    public function toInbox(object $notifiable): InboxMessage
    {
        return InboxMessage::make("User created: {$this->userName}")
            ->body('A new user has been created.')
            ->url(route('users.index'))
            ->action(ToastAction::make('User Edit')->url(route('users.edit', $this->userId)));
    }
}
