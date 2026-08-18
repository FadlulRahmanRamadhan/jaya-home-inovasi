<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'specification',
        'image',
        'images',
        'price',
        'stock',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'specification' => 'array',
        'images' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getFormattedPriceAttribute()
    {
        if ($this->price <= 0) {
            return 'Hubungi Kami';
        }

        return 'Rp ' . number_format(
            $this->price,
            0,
            ',',
            '.'
        );
    }
}