<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('user.{userId}', function ($user, $userId) {
    \Log::info('🔐 Tentative auth canal', [
        'user_id' => $user->id,
        'userId_param' => $userId,
        'match' => (int) $user->id === (int) $userId
    ]);

    return (int) $user->id === (int) $userId;
});
