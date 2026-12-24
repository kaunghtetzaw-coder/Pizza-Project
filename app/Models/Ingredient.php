<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    protected $fillable = [
        'name',
        'price',
    ];

     public function categories()
    {
        return $this->belongsToMany(
            Category::class,
            'category_ingredient'
        );
    }

    // Ingredient is available for multiple products
    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'ingredient_product'
        );
    }
}
