<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Song extends Model
{
    use HasFactory;

    protected $fillable = [
        'album_id',
        'group_id',
        'production_company_id',
        'title',
        'track_number',
        'duration_seconds',
        'is_title_track',
        'language',
    ];

    protected $casts = [
        'track_number' => 'integer',
        'duration_seconds' => 'integer',
        'is_title_track' => 'boolean',
    ];

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(KpopGroup::class, 'group_id');
    }

    public function productionCompany(): BelongsTo
    {
        return $this->belongsTo(ProductionCompany::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'song_member', 'song_id', 'member_id')
            ->using(SongMember::class)
            ->withPivot(['credit_type', 'is_featured'])
            ->withTimestamps();
    }

    public function concerts(): BelongsToMany
    {
        return $this->belongsToMany(Concert::class, 'concert_song', 'song_id', 'concert_id')
            ->using(ConcertSong::class)
            ->withPivot(['set_order', 'is_encore'])
            ->withTimestamps();
    }
}
