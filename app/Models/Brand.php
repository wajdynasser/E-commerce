<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'logo_path',
        'description',
        'is_active'
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true); // or 1 if stored as int
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
