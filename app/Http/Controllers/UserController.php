<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Rating;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function userHome()
    {
        $recipe         = Product::select('id');
        $recentSpecials = Product::latest()->take(3)->get();
        return view('user.dashboard.home', compact('recipe', 'recentSpecials'));
    }

    public function userMenu()
    {
        $products = Product::with('category')
            ->when(request('categoryId'), function ($query) {
                $query->whereHas('category', function ($categoryQuery) {
                    $categoryQuery->where('id', request('categoryId'));
                });
            })
            ->when(request('searchKey'), function ($query) {
                $query->where('name', 'like', '%' . request('searchKey') . '%');
            })
            ->paginate(8);

        $categories = Category::all();

        return view('user.dashboard.menu', compact('products', 'categories'));
    }

    public function productDetail(Product $product)
    {
        $product->load(['category', 'ingredients']);

        $category    = $product->category;
        $ingredients = $product->ingredients;
        $rating      = Rating::where('user_id', Auth::user()->id)->value('count');
        $avgRating = ceil(Rating::avg('count'));

        return view('user.dashboard.detail', compact('product', 'category', 'ingredients', 'rating','avgRating'));
    }
}
