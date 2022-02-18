<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\CategoryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{

    public function index(Request $request)
    {
        $categories = Category::searchCategories($request->get('searchCategory'))->paginate(15);

        $categories->appends(['searchCategory' => $request->get('searchCategory')]);

        return $categories->isEmpty() ? view('category.empty') : view('category.index', compact('categories')); 
    }

    public function show(Category $category)
    {
        return view('category.show', compact('category'));
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')->withStatus('The category was deleted.');
    }
}
