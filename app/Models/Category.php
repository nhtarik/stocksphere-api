<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'level',
        'position',
    ];

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')
            ->orderBy('position');
    }

    /**
     * Products where this is the PRIMARY category
     */
    public function primaryProducts(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    /**
     * Products where this is a SECONDARY category
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }
}
