<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class GroupMember extends Pivot
{
    protected $table = 'group_member';

    public $incrementing = true;

    protected $fillable = [
        'group_id',
        'member_id',
        'position',
        'is_leader',
        'joined_at',
        'left_at',
    ];

    protected $casts = [
        'is_leader' => 'boolean',
        'joined_at' => 'date',
        'left_at' => 'date',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(KpopGroup::class, 'group_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
