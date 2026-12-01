<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use InertiaUI\Notifications\Concerns\InteractsWithInbox;
use InertiaUI\Notifications\InboxMessage;
use InertiaUI\Notifications\ToastAction;

class ProductCreated extends Notification
{
    use InteractsWithInbox, Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public readonly string $productName, public readonly int $productId)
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
        return InboxMessage::make("Product created: {$this->productName}")
            ->body('A new product has been created.')
            ->url(route('products.index'))
            ->action(ToastAction::make('Product Details')->url(route('products.show', $this->productId)));
    }
}
