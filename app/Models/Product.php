<?php
namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'image',
        'price',
        'description',
        'category_id',

    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Product has multiple optional ingredients
    public function ingredients()
    {
        return $this->belongsToMany(
            Ingredient::class,
            'ingredient_product'
        );
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

}
