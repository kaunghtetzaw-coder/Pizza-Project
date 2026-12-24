<?php
namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function list()
    {
        $categoryData = Category::when(request("searchKey"), function ($query) {
            $query->where("name", "like", "%" . request("searchKey") . "%");
        })
            ->orderBy('created_at', 'desc')
            ->paginate(3);

        return view('admin.categroy.list', compact('categoryData'));
    }

    public function create(Request $request)
    {

        $this->validationCheck($request);

        Category::create([
            "name" => $request->categoryName,
        ]);

        return redirect('/admin/category/list');
    }

    public function delete($id)
    {
        Category::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category Deleted sucessfully',
        ]);
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.categroy.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request['id'] = $id;

        $this->validationCheck($request);

        Category::where('id', $id)
            ->update([
                "name" => $request->categoryName,
            ]);
        return to_route('admin#categoryList');
    }

    private function validationCheck(Request $request)
    {
        $request->validate([
            'categoryName' =>
            'required|min:3|max:30|unique:categories,name,' . $request->id,
        ]);
    }
}
