<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agency extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'country',
        'city',
        'founded_at',
        'website',
    ];

    protected $casts = [
        'founded_at' => 'date',
    ];

    public function groups(): HasMany
    {
        return $this->hasMany(KpopGroup::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }
}
