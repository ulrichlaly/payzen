<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'titre',
        'message',
        'data',
        'lu',
        'lu_at'
    ];

    protected $casts = [
        'data' => 'array',
        'lu' => 'boolean',
        'lu_at' => 'datetime:Y-m-d H:i',
        'created_at' => 'datetime:Y-m-d H:i',
        'updated_at' => 'datetime:Y-m-d H:i',
    ];

    protected $appends = ['temps_ecoule'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function marquerCommeLu(): void
    {
        $this->update([
            'lu' => true,
            'lu_at' => now()
        ]);
    }

    public function getTempsEcouleAttribute(): string
    {
        $minutes = (int) $this->created_at->diffInMinutes(now());

        if ($minutes < 1) return "À l'instant";
        if ($minutes < 60) return "{$minutes} min";

        $heures = (int) $this->created_at->diffInHours(now());
        if ($heures < 24) return "{$heures} h";

        $jours = (int) $this->created_at->diffInDays(now());
        if ($jours < 7) return "{$jours} j";

        return $this->created_at->format('d/m/Y');
    }
}
