<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Album extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'production_company_id',
        'title',
        'type',
        'release_date',
        'physical_sales',
    ];

    protected $casts = [
        'release_date' => 'date',
        'physical_sales' => 'integer',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(KpopGroup::class, 'group_id');
    }

    public function productionCompany(): BelongsTo
    {
        return $this->belongsTo(ProductionCompany::class);
    }

    public function songs(): HasMany
    {
        return $this->hasMany(Song::class);
    }
}
