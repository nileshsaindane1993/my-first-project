<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use InertiaUI\Notifications\Concerns\InteractsWithInbox;
use InertiaUI\Notifications\InboxMessage;
use InertiaUI\Notifications\ToastAction;

class CategoryCreated extends Notification
{
    use InteractsWithInbox, Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public readonly string $categoryName, public readonly int $categoryId)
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
        return InboxMessage::make("Category created: {$this->categoryName}")
            ->body('A new category has been created.')
            ->url(route('categories.index'))
            ->action(ToastAction::make('Category Edit')->url(route('categories.edit', $this->categoryId)));
    }
}
