<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionCompany extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'country',
        'specialty',
        'founded_at',
    ];

    protected $casts = [
        'founded_at' => 'date',
    ];

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class);
    }

    public function songs(): HasMany
    {
        return $this->hasMany(Song::class);
    }
}
