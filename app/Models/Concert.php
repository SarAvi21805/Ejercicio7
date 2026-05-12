<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Concert extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_id',
        'venue',
        'city',
        'country',
        'performed_at',
        'attendance',
        'sold_out',
    ];

    protected $casts = [
        'performed_at' => 'datetime',
        'attendance' => 'integer',
        'sold_out' => 'boolean',
    ];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function songs(): BelongsToMany
    {
        return $this->belongsToMany(Song::class, 'concert_song', 'concert_id', 'song_id')
            ->using(ConcertSong::class)
            ->withPivot(['set_order', 'is_encore'])
            ->withTimestamps();
    }
}
