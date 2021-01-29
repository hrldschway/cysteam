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
        $categories = Category::paginate(15);
        $categories->appends(['searchQuery' => $request->searchQuery]);

        return view('category.index', compact('categories'));
    }

    public function create()
    {
        dd(Str::slug('Item Name'));
        return view('category.create');
    }

    public function store(CategoryRequest $request)
    {
        $category = new Category($request->validated());
        $category->save();

        if($request->from) {
            return redirect($request->from)->with(['categoryId' => $category->id, 'status' => 'Category was added!']);
        }

        return redirect()->route('categories.show', $category->id)->withStatus('Category was added!');
    }

    public function show(Category $category)
    {
        return view('category.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('category.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->fill($request->validated());
        $category->save();

        return redirect()->route('categories.show', compact('category'))->withStatus('The category was updated.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')->withStatus('The category was deleted.');
    }
}
