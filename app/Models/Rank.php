<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rank extends Model
{
    protected $fillable = ['name', 'color'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function badgeClass(): string
    {
        return 'belt belt-' . $this->color;
    }
}