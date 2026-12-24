<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    public function list() {
        $categories = Category::select('id','name')->get();
        $ingredients = Ingredient::when(request("searchKey"),function($query){
                                    $query->where("name","like" ,"%".request("searchKey")."%");
                                })
                                ->orderBy('created_at','desc')
                                ->paginate(5);;

        return view('admin.ingredient.list',compact('categories','ingredients'));
    }

    public function create(Request $request) {
        $this->validationCheck($request);
        $data = [
            'name' => $request->name,
            'price' => $request->price,
        ];

        $ingredient = Ingredient::create($data);
        $ingredient->categories()->sync($request->categories);

        return back();
    }

    public function delete($id) {
        Ingredient::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Ingredient Deleted sucessfully',
        ]);
    }

    public function edit($id) {
        $ingredient = Ingredient::with('categories')->findorFail($id);
        $categories = Category::orderBy('name')->get();
        return view('admin.ingredient.edit',compact('categories','ingredient'));
    }

    public function update(Request $request,$id) {
        $request['id'] = $id;
        $this->validationCheck($request);

        $ingredient = Ingredient::findOrFail($id);
        $ingredient->update([
            'name' => $request->name,
            'price' => $request->price,
        ]);

        $ingredient->categories()->sync($request->categories);

        return to_route('admin#ingredientList');

    }

    private function validationCheck(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'categories' => 'required|array|min:1',
            'categories.*' => 'integer|distinct|exists:categories,id'
        ]);
    }
}
