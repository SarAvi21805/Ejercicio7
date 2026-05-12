<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tour extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'name',
        'started_at',
        'ended_at',
        'estimated_attendance',
    ];

    protected $casts = [
        'started_at' => 'date',
        'ended_at' => 'date',
        'estimated_attendance' => 'integer',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(KpopGroup::class, 'group_id');
    }

    public function concerts(): HasMany
    {
        return $this->hasMany(Concert::class);
    }
}
