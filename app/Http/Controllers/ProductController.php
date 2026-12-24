<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function list()
    {
        $products = Product::select('id','name','image','created_at')
                            ->when(request('searchKey'),function($query){
                                $query->where("name","like" ,"%".request("searchKey")."%");
                            })
                            ->paginate(5);

        return view('admin.product.list', compact('products'));
    }
    public function createPage()
    {
        $categories  = Category::select('id', 'name')->get();
        $ingredients = collect();
        return view('admin.product.create', compact('categories', 'ingredients'));
    }

    public function getIngredients(Request $request)
    {
        $request->validate([
            'categoryId' => 'required|exists:categories,id',
        ]);

        // $category = Category::findOrFail($request->categoryId);

        // $ingredients = $category->ingredients()
        //     ->select('ingredients.id', 'ingredients.name')
        //     ->orderBy('ingredients.name')
        //     ->get();

        $ingredients = Ingredient::with('categories')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return response()->json([
            'ingredients' => $ingredients,
        ]);
    }

    public function create(Request $request)
    {
        $this->validationCheck($request, "create");

        $data = $this->getProductData($request);

        $imageName = uniqid() . "_" . $request->file('image')->getClientOriginalName();
        $request->image->move(public_path('product_img/'), $imageName);

        $data['image'] = $imageName;

        $product = Product::create($data);

        $product->ingredients()->sync($request->ingredients);

        return to_route('admin#productList');
    }

    public function delete($id)
    {
        $deleteImg = Product::findOrFail($id);
        $deleteImg = $deleteImg['image'];

        if (file_exists(public_path('product_img/' . $deleteImg))) {
            unlink(public_path('product_img/' . $deleteImg));
        }

        Product::destroy($id);

        return response()->json([
            'success' => true,
            'message' => 'Product Deleted sucessfully',
        ]);
    }

    public function edit($id)
    {
        $categories = Category::select('id', 'name')->get();
        $product    = Product::find($id);
        // $ingredients = $product->category
        //     ? $product->category->ingredients()->get()
        //     : collect();
        $ingredients = Ingredient::with('categories')
            ->orderBy('name')
            ->get();

        return view('admin.product.edit', compact('product', 'categories', 'ingredients'));
    }

    public function update(Request $request, $id)
    {

        $request['id'] = $id;
        $this->validationCheck($request, "update");
        $updateData = $this->getProductData($request);

        if ($request->hasFile('image')) {
            $oldImage = $request->oldImage;

            if (file_exists(public_path('product_img/' . $oldImage))) {
                unlink(public_path('product_img/' . $oldImage));
            }

            $newImage = uniqid() . "_" . $request->file('image')->getClientOriginalName();
            $request->image->move(public_path('product_img/'), $newImage);

            $updateData['image'] = $newImage;
        }
        $product = Product::findOrFail($id);

        $product->update($updateData);

        $ingredientIds = $request->input('ingredients', []);

        $product->ingredients()->sync($ingredientIds);

        return to_route('admin#productList');
    }

    private function getProductData(Request $request)
    {
        return [
            'name'        => $request->name,
            'price'       => $request->price,
            'description' => $request->description,
            'category_id' => $request->categoryId,
        ];
    }

    public function validationCheck(Request $request, $action)
    {
        $rules = [

            'name'          => ['required', 'min:3', 'max:100'],
            'price'         => ['required', 'integer'],
            'description'   => ['required', 'min:10'],
            'categoryId'    => ['required', 'exists:categories,id'],
            'ingredients'   => ['required', 'array', 'min:1'],
            'ingredients.*' => ['required', 'integer', 'distinct', 'exists:ingredients,id'],

        ];

        $rules['image'] = $action == "create" ? 'required' : '';

        $request->validate($rules);
    }
}
