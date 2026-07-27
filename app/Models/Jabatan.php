<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    protected $fillable = [
        'name',
        'created_by',
        'updated_by',
    ];

    public function pengurus(): HasMany
    {
        return $this->hasMany(Pengurus::class);
    }
}