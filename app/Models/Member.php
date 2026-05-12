<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'stage_name',
        'real_name',
        'birth_date',
        'nationality',
        'debut_date',
        'is_active',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'debut_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(KpopGroup::class, 'group_member', 'member_id', 'group_id')
            ->using(GroupMember::class)
            ->withPivot(['position', 'is_leader', 'joined_at', 'left_at'])
            ->withTimestamps();
    }

    public function songs(): BelongsToMany
    {
        return $this->belongsToMany(Song::class, 'song_member', 'member_id', 'song_id')
            ->using(SongMember::class)
            ->withPivot(['credit_type', 'is_featured'])
            ->withTimestamps();
    }
}
