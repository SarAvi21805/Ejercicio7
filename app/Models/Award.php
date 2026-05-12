<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Award extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'organization',
        'category',
        'year',
    ];

    protected $casts = [
        'year' => 'integer',
    ];

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(KpopGroup::class, 'group_award', 'award_id', 'group_id')
            ->using(GroupAward::class)
            ->withPivot(['nominated_work', 'won', 'awarded_at'])
            ->withTimestamps();
    }
}
