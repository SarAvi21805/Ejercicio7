<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class GroupAward extends Pivot
{
    protected $table = 'group_award';

    public $incrementing = true;

    protected $fillable = [
        'group_id',
        'award_id',
        'nominated_work',
        'won',
        'awarded_at',
    ];

    protected $casts = [
        'won' => 'boolean',
        'awarded_at' => 'date',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(KpopGroup::class, 'group_id');
    }

    public function award(): BelongsTo
    {
        return $this->belongsTo(Award::class);
    }
}
