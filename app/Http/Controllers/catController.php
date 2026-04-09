<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class catController extends Controller
{
    public function getCategory(){
        $query = DB::table('categories')->paginate(10);
        return view('category.category-list', ['category'=>$query]);

    }
    public function addCategory(Request $rq)
    {
        $name = $rq->input('name');
        $des = $rq->input('description');
        DB::table('categories')->insert([
            'name'=>$name,
            'description'=>$des,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        // session()->flash('status', 'Record has been added successfully!');
        // return redirect('/categories');
        return redirect('/categories')->with('status', 'Record has been added successfully!');//can use flash also // redirect mean when click it direct to which page and then show messages that already provide

    }
    public function editCategory($id)
    {
        $category = Category::findOrFail($id);
        return view('category.category-edit', ['category' => $category]);
    }
    public function updateCategory(Request $request, $id)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ]);

        // Update the category using DB facade
        $updated = DB::table('categories')
            ->where('id', $id)
            ->update([
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'updated_at' => now(),
            ]);

        if ($updated) {
            return redirect('/categories')->with('status', 'Category updated successfully!');
        } else {
            return redirect()->back()->with('status', 'No changes were made.');
        }
    }
    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        if (Category::count() == 0) {
            DB::statement('ALTER TABLE categories AUTO_INCREMENT = 1');
        }

        return redirect()->back()->with('status', 'Category deleted successfully!');
    }
}
