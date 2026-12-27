<?php

namespace App\Models;

use Database\Factories\StandFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['label', 'size', 'description'])]
class Stand extends Model
{
    /** @use HasFactory<StandFactory> */
    use HasFactory;

    /**
     * Summary of event
     *
     * @return BelongsTo<Event, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Summary of stands
     *
     * @return HasMany<Application, $this>
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function isTaken(): bool
    {
        return $this->applications()->where('status', 'approved')->exists();
    }
}
