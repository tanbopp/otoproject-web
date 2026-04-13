<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class CarCategory extends Model
{
    protected $fillable = ['name', 'slug', 'image'];

    protected static function booted(): void
    {
        static::creating(function ($carCategory) {
            if (empty($carCategory->slug)) {
                $carCategory->slug = Str::slug($carCategory->name);
            }
        });
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
