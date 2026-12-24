<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Category has many optional ingredients
    public function ingredients()
    {
        return $this->belongsToMany(
            Ingredient::class,
            'category_ingredient'
        );
    }
}
