<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ConcertSong extends Pivot
{
    protected $table = 'concert_song';

    public $incrementing = true;

    protected $fillable = [
        'concert_id',
        'song_id',
        'set_order',
        'is_encore',
    ];

    protected $casts = [
        'set_order' => 'integer',
        'is_encore' => 'boolean',
    ];

    public function concert(): BelongsTo
    {
        return $this->belongsTo(Concert::class);
    }

    public function song(): BelongsTo
    {
        return $this->belongsTo(Song::class);
    }
}
