<?php

namespace App\Events;

use App\Models\Notification;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $notification;

    public function __construct(Notification $notification)
    {
        $this->notification = $notification;

        // Log pour debug
        \Log::info('NotificationSent Event Created', [
            'notification_id' => $this->notification->id,
            'user_id' => $this->notification->user_id,
            'type' => $this->notification->type,
            'titre' => $this->notification->titre
        ]);
    }

    /**
     * ✅ CORRECTION: Retourner un PrivateChannel au lieu de Channel
     */
    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('user.' . $this->notification->user_id);
    }

    /**
     * Nom de l'événement diffusé
     */
    public function broadcastAs(): string
    {
        return 'notification.sent';
    }

    /**
     * Données diffusées
     */
    public function broadcastWith(): array
    {
        $data = [
            'id' => $this->notification->id,
            'type' => $this->notification->type,
            'titre' => $this->notification->titre,
            'message' => $this->notification->message,
            'data' => $this->notification->data,
            'lu' => $this->notification->lu,
            'temps_ecoule' => $this->notification->temps_ecoule,
            'created_at' => $this->notification->created_at->toISOString(),
        ];

        // Log pour debug
        \Log::info('Broadcasting notification', [
            'channel' => 'private-user.' . $this->notification->user_id,
            'event' => 'notification.sent',
            'data' => $data
        ]);

        return $data;
    }
}
