<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpopGroup extends Model
{
    use HasFactory;

    protected $table = 'groups';

    protected $fillable = [
        'agency_id',
        'name',
        'fandom_name',
        'debut_date',
        'status',
        'concept',
    ];

    protected $casts = [
        'debut_date' => 'date',
    ];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'group_member', 'group_id', 'member_id')
            ->using(GroupMember::class)
            ->withPivot(['position', 'is_leader', 'joined_at', 'left_at'])
            ->withTimestamps();
    }

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class, 'group_id');
    }

    public function songs(): HasMany
    {
        return $this->hasMany(Song::class, 'group_id');
    }

    public function awards(): BelongsToMany
    {
        return $this->belongsToMany(Award::class, 'group_award', 'group_id', 'award_id')
            ->using(GroupAward::class)
            ->withPivot(['nominated_work', 'won', 'awarded_at'])
            ->withTimestamps();
    }

    public function tours(): HasMany
    {
        return $this->hasMany(Tour::class, 'group_id');
    }
}
