<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'name',
        'industry',
    ];

    public function offices(): HasMany
    {
        return $this->hasMany(Office::class);
    }
}
