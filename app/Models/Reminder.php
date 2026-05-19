<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reminder extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'type',
        'scheduled_at',
        'day_of_week',
        'time',
        'next_run_at',
        'is_active',
    ];

    protected $casts = [
        'scheduled_at' => 'date',
        'next_run_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ReminderLog::class);
    }
}
